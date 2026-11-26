<?php
/**
 * AdminController
 * Menangani fitur Administrator (Fase 6):
 * 1. Manajemen Pengguna (daftar, tambah user baru, reset password)
 * 2. Audit Log Aktivitas Sistem (activity_logs)
 * 
 * Sistem Informasi Persuratan dan TTE FUAD UINSI Samarinda
 */

defined('APP_INIT') or die('Akses langsung ditolak');

class AdminController
{
    private PDO $db;

    public function __construct()
    {
        $this->db = getDB();
    }

    /**
     * Memastikan hanya user dengan role 'admin' yang dapat mengakses
     */
    private function checkAdmin(): array
    {
        if (!isLoggedIn()) {
            header('Location: index.php?page=login');
            exit;
        }

        if (!hasRole('admin')) {
            renderAccessDenied();
            exit;
        }

        return currentUser();
    }

    /**
     * Halaman Manajemen Pengguna
     */
    public function users(): void
    {
        $currentUser = $this->checkAdmin();

        $pageTitle = 'Manajemen Pengguna & Hak Akses';
        $breadcrumb = [
            'Dashboard Admin' => 'index.php?page=dashboard',
            'Manajemen Pengguna' => ''
        ];

        // Ambil daftar pengguna beserta role
        $stmt = $this->db->query("
            SELECT u.*, r.name as role_name, r.display_name as role_display 
            FROM users u 
            JOIN roles r ON u.role_id = r.id 
            ORDER BY u.id ASC
        ");
        $usersList = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Ambil master roles untuk opsi form
        $roleStmt = $this->db->query("SELECT * FROM roles ORDER BY id ASC");
        $roles = $roleStmt->fetchAll(PDO::FETCH_ASSOC);

        // Generate CSRF Token
        $csrfToken = generateCsrfToken();

        require_once BASE_PATH . '/views/admin/manajemen_user.php';
    }

    /**
     * Menambahkan Pengguna Baru ke Sistem (POST)
     */
    public function addUser(): void
    {
        $admin = $this->checkAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=users');
            exit;
        }

        // Verifikasi CSRF Token
        $token = $_POST['csrf_token'] ?? '';
        if (!verifyCsrfToken($token)) {
            setFlash('danger', 'Validasi keamanan form (CSRF) gagal.');
            header('Location: index.php?page=users');
            exit;
        }

        $username = trim((string)($_POST['username'] ?? ''));
        $password = (string)($_POST['password'] ?? '');
        $namaLengkap = trim((string)($_POST['nama_lengkap'] ?? ''));
        $nimNip = trim((string)($_POST['nim_nip'] ?? ''));
        $email = trim((string)($_POST['email'] ?? ''));
        $prodi = trim((string)($_POST['prodi'] ?? ''));
        $roleId = (int)($_POST['role_id'] ?? 0);

        // Validasi kelengkapan
        if (empty($username) || empty($password) || empty($namaLengkap) || $roleId <= 0) {
            setFlash('danger', 'Username, password, nama lengkap, dan peran (role) wajib diisi.');
            header('Location: index.php?page=users');
            exit;
        }

        // Cek keunikan username
        $checkStmt = $this->db->prepare("SELECT id FROM users WHERE username = ? LIMIT 1");
        $checkStmt->execute([$username]);
        if ($checkStmt->fetch()) {
            setFlash('danger', "Username '{$username}' sudah digunakan. Silakan gunakan username lain.");
            header('Location: index.php?page=users');
            exit;
        }

        // Hash password menggunakan BCRYPT (Mematuhi code_review.md)
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

        try {
            $stmt = $this->db->prepare("
                INSERT INTO users (role_id, username, password, nama_lengkap, nim_nip, email, prodi, created_at)
                VALUES (:role_id, :username, :password, :nama_lengkap, :nim_nip, :email, :prodi, NOW())
            ");
            $stmt->execute([
                ':role_id'      => $roleId,
                ':username'     => $username,
                ':password'     => $hashedPassword,
                ':nama_lengkap' => $namaLengkap,
                ':nim_nip'      => $nimNip ?: null,
                ':email'        => $email ?: null,
                ':prodi'        => $prodi ?: null,
            ]);
            $newUserId = (int)$this->db->lastInsertId();

            // Catat log audit
            logActivity(
                $admin['id'],
                'add_user',
                "Admin {$admin['nama_lengkap']} membuat pengguna baru '{$username}' (ID: {$newUserId})"
            );

            setFlash('success', "Pengguna baru <strong>{$namaLengkap}</strong> ({$username}) berhasil ditambahkan ke sistem.");
        } catch (Exception $e) {
            error_log('[ADD USER ERROR] ' . $e->getMessage());
            setFlash('danger', 'Gagal menambahkan user: ' . htmlspecialchars($e->getMessage()));
        }

        header('Location: index.php?page=users');
        exit;
    }

    /**
     * Reset Password Pengguna (POST)
     */
    public function resetPassword(): void
    {
        $admin = $this->checkAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=users');
            exit;
        }

        // Verifikasi CSRF Token
        $token = $_POST['csrf_token'] ?? '';
        if (!verifyCsrfToken($token)) {
            setFlash('danger', 'Validasi keamanan form (CSRF) gagal.');
            header('Location: index.php?page=users');
            exit;
        }

        $userId = (int)($_POST['user_id'] ?? 0);
        $newPassword = (string)($_POST['new_password'] ?? '');

        if ($userId <= 0 || empty($newPassword)) {
            setFlash('danger', 'ID pengguna dan password baru wajib diisi.');
            header('Location: index.php?page=users');
            exit;
        }

        if (strlen($newPassword) < 6) {
            setFlash('danger', 'Password baru minimal harus 6 karakter.');
            header('Location: index.php?page=users');
            exit;
        }

        // Ambil data user
        $userStmt = $this->db->prepare("SELECT id, username, nama_lengkap FROM users WHERE id = ? LIMIT 1");
        $userStmt->execute([$userId]);
        $targetUser = $userStmt->fetch(PDO::FETCH_ASSOC);

        if (!$targetUser) {
            setFlash('danger', 'Pengguna tidak ditemukan.');
            header('Location: index.php?page=users');
            exit;
        }

        // Hash password baru
        $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);

        try {
            $stmt = $this->db->prepare("UPDATE users SET password = :password WHERE id = :id");
            $stmt->execute([
                ':password' => $hashedPassword,
                ':id'       => $userId,
            ]);

            logActivity(
                $admin['id'],
                'reset_password',
                "Admin {$admin['nama_lengkap']} mereset password pengguna {$targetUser['username']} (ID: {$userId})"
            );

            setFlash('success', "Password untuk pengguna <strong>{$targetUser['nama_lengkap']}</strong> ({$targetUser['username']}) berhasil diperbarui.");
        } catch (Exception $e) {
            error_log('[RESET PASSWORD ERROR] ' . $e->getMessage());
            setFlash('danger', 'Gagal mereset password: ' . htmlspecialchars($e->getMessage()));
        }

        header('Location: index.php?page=users');
        exit;
    }

    /**
     * Halaman Audit Log Sistem (activity_logs)
     */
    public function auditLog(): void
    {
        $admin = $this->checkAdmin();

        $pageTitle = 'Audit Log Aktivitas Sistem';
        $breadcrumb = [
            'Dashboard Admin' => 'index.php?page=dashboard',
            'Audit Trail' => ''
        ];

        $actionFilter = trim((string)($_GET['action_filter'] ?? ''));
        $search = trim((string)($_GET['q'] ?? ''));

        // Query log aktivitas dengan relasi user & role
        $sql = "
            SELECT l.*, 
                   u.nama_lengkap, 
                   u.username, 
                   r.display_name as role_display,
                   r.name as role_name
            FROM activity_logs l
            LEFT JOIN users u ON l.user_id = u.id
            LEFT JOIN roles r ON u.role_id = r.id
            WHERE 1=1
        ";
        $params = [];

        if (!empty($actionFilter)) {
            $sql .= " AND l.action = :action";
            $params[':action'] = $actionFilter;
        }

        if (!empty($search)) {
            $sql .= " AND (l.description LIKE :q OR u.nama_lengkap LIKE :q OR u.username LIKE :q OR l.ip_address LIKE :q)";
            $params[':q'] = '%' . $search . '%';
        }

        $sql .= " ORDER BY l.created_at DESC LIMIT 250";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $logs = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Ambil daftar tipe action unik untuk opsi filter dropdown
        $actionListStmt = $this->db->query("SELECT DISTINCT action FROM activity_logs ORDER BY action ASC");
        $actionTypes = $actionListStmt->fetchAll(PDO::FETCH_COLUMN);

        require_once BASE_PATH . '/views/admin/audit_log.php';
    }
}
