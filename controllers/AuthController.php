<?php
/**
 * AuthController
 * Menangani alur autentikasi (Login, Logout, Verifikasi Kredensial, Manajemen Sesi)
 * Sistem Informasi Persuratan dan TTE FUAD UINSI Samarinda
 */

defined('APP_INIT') or die('Akses langsung ditolak');

class AuthController
{
    private PDO $db;

    public function __construct()
    {
        $this->db = getDB();
    }

    /**
     * Menampilkan form login & memproses submission login
     */
    public function login(): void
    {
        // Jika sudah login, redirect langsung ke dashboard
        if (isLoggedIn()) {
            header('Location: index.php?page=dashboard');
            exit;
        }

        $error = null;
        $success = null;

        // Cek flash message dari query parameter
        if (isset($_GET['msg'])) {
            if ($_GET['msg'] === 'logout_success') {
                $success = 'Anda telah berhasil logout dari sistem.';
            } elseif ($_GET['msg'] === 'session_expired') {
                $error = 'Sesi Anda telah berakhir, silakan login kembali.';
            } elseif ($_GET['msg'] === 'auth_required') {
                $error = 'Silakan login terlebih dahulu untuk mengakses halaman.';
            }
        }

        // Proses Form Submission (POST)
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim((string)($_POST['username'] ?? ''));
            $password = (string)($_POST['password'] ?? '');

            // Validasi Input
            if (empty($username) || empty($password)) {
                $error = 'Username dan password wajib diisi.';
            } else {
                try {
                    // Prepared statement untuk mencari user beserta nama rolenya
                    $stmt = $this->db->prepare("
                        SELECT u.*, r.name as role_name, r.display_name as role_display
                        FROM users u
                        JOIN roles r ON u.role_id = r.id
                        WHERE u.username = :username
                        LIMIT 1
                    ");
                    $stmt->execute(['username' => $username]);
                    $user = $stmt->fetch();

                    if ($user && password_verify($password, $user['password'])) {
                        // Prevent Session Fixation: Regenerasi Session ID
                        session_regenerate_id(true);

                        // Simpan informasi user ke dalam session
                        $_SESSION['user_id']      = (int)$user['id'];
                        $_SESSION['username']     = $user['username'];
                        $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
                        $_SESSION['role_id']      = (int)$user['role_id'];
                        $_SESSION['role_name']    = $user['role_name'];
                        $_SESSION['role_display'] = $user['role_display'];
                        $_SESSION['nim_nip']      = $user['nim_nip'];
                        $_SESSION['prodi']        = $user['prodi'] ?? '';
                        $_SESSION['logged_at']    = time();

                        // Catat aktivitas ke audit log
                        logActivity(
                            (int)$user['id'],
                            'LOGIN',
                            "User {$user['nama_lengkap']} ({$user['role_display']}) berhasil login."
                        );

                        // Redirect ke dashboard
                        header('Location: index.php?page=dashboard');
                        exit;
                    } else {
                        $error = 'Username atau password yang Anda masukkan salah.';
                        
                        // Catat percobaan login gagal untuk keamanan
                        logActivity(
                            null,
                            'LOGIN_FAILED',
                            "Percobaan login gagal untuk username: " . htmlspecialchars($username)
                        );
                    }
                } catch (PDOException $e) {
                    error_log('[AUTH ERROR] ' . $e->getMessage());
                    $error = 'Terjadi kesalahan sistem saat memproses login. Silakan coba beberapa saat lagi.';
                }
            }
        }

        // Render View Login
        require_once BASE_PATH . '/views/auth/login.php';
    }

    /**
     * Memproses logout pengguna
     */
    public function logout(): void
    {
        if (isLoggedIn()) {
            logActivity(
                (int)$_SESSION['user_id'],
                'LOGOUT',
                "User {$_SESSION['nama_lengkap']} keluar dari sistem."
            );
        }

        // Hapus semua data sesi
        $_SESSION = [];

        // Hapus cookie sesi
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params["path"],
                $params["domain"],
                $params["secure"],
                $params["httponly"]
            );
        }

        session_destroy();
        header('Location: index.php?page=login&msg=logout_success');
        exit;
    }
}
