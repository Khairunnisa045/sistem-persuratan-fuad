<?php
/**
 * Entry Point & Router Utama
 * Sistem Informasi Persuratan dan Tanda Tangan Elektronik
 * Fakultas Ushuluddin, Adab dan Dakwah (FUAD) UINSI Samarinda
 */

declare(strict_types=1);

// Konstanta dasar aplikasi
define('APP_INIT', true);
define('BASE_PATH', __DIR__);

// ------------------------------------------------------------------------------
// Keamanan Session & Konfigurasi Cookie (Memenuhi Code Review Checklist)
// ------------------------------------------------------------------------------
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.cookie_httponly', '1');
    ini_set('session.cookie_samesite', 'Lax');
    if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
        ini_set('session.cookie_secure', '1');
    }
    session_start();
}

// ------------------------------------------------------------------------------
// Security Headers
// ------------------------------------------------------------------------------
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('X-XSS-Protection: 1; mode=block');
header('Referrer-Policy: strict-origin-when-cross-origin');

// ------------------------------------------------------------------------------
// Load Konfigurasi Database & Helper
// ------------------------------------------------------------------------------
require_once BASE_PATH . '/config/database.php';

// ------------------------------------------------------------------------------
// Helper Autentikasi, Sesi & RBAC
// ------------------------------------------------------------------------------
function isLoggedIn(): bool
{
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

function currentUser(): ?array
{
    if (!isLoggedIn()) {
        return null;
    }
    return [
        'id'           => (int)$_SESSION['user_id'],
        'username'     => $_SESSION['username'] ?? '',
        'nama_lengkap' => $_SESSION['nama_lengkap'] ?? '',
        'role_id'      => (int)($_SESSION['role_id'] ?? 0),
        'role_name'    => $_SESSION['role_name'] ?? '',
        'role_display' => $_SESSION['role_display'] ?? '',
        'nim_nip'      => $_SESSION['nim_nip'] ?? '',
        'prodi'        => $_SESSION['prodi'] ?? '',
    ];
}

function hasRole(string ...$roles): bool
{
    if (!isLoggedIn()) {
        return false;
    }
    $currentRole = strtolower($_SESSION['role_name'] ?? '');
    foreach ($roles as $role) {
        if ($currentRole === strtolower($role)) {
            return true;
        }
    }
    return false;
}

function logActivity(?int $userId, string $action, string $description): void
{
    try {
        $db = getDB();
        $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
        $ua = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';

        $stmt = $db->prepare("INSERT INTO activity_logs (user_id, action, description, ip_address, user_agent) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$userId, $action, $description, $ip, $ua]);
    } catch (Exception $e) {
        error_log('[LOG ERROR] ' . $e->getMessage());
    }
}

// ------------------------------------------------------------------------------
// Helper Keamanan CSRF & Notifikasi Flash
// ------------------------------------------------------------------------------
function generateCsrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrfToken(?string $token): bool
{
    if (empty($token) || empty($_SESSION['csrf_token'])) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

function setFlash(string $type, string $message): void
{
    $_SESSION['flash_' . $type] = $message;
}

function getFlash(string $type): ?string
{
    if (isset($_SESSION['flash_' . $type])) {
        $msg = $_SESSION['flash_' . $type];
        unset($_SESSION['flash_' . $type]);
        return $msg;
    }
    return null;
}

// ------------------------------------------------------------------------------
// Session Expiration Check (Inactivity Timeout 2 Jam)
// ------------------------------------------------------------------------------
$sessionTimeout = 7200; // 2 jam
if (isLoggedIn() && isset($_SESSION['logged_at'])) {
    if (time() - $_SESSION['logged_at'] > $sessionTimeout) {
        $_SESSION = [];
        session_destroy();
        header('Location: index.php?page=login&msg=session_expired');
        exit;
    }
    // Perbarui timestamp interaksi
    $_SESSION['logged_at'] = time();
}

// ------------------------------------------------------------------------------
// Routing Dasar (Query Parameter: ?page=...)
// ------------------------------------------------------------------------------
$page = filter_input(INPUT_GET, 'page', FILTER_DEFAULT) ?: 'dashboard';
$action = filter_input(INPUT_GET, 'action', FILTER_DEFAULT) ?: 'index';

// Sanitasi nama halaman
$page = preg_replace('/[^a-zA-Z0-9_-]/', '', $page);

// Rute Publik (bisa diakses tanpa login)
$publicPages = ['login', 'verifikasi'];

if (!in_array($page, $publicPages, true)) {
    if (!isLoggedIn()) {
        header('Location: index.php?page=login&msg=auth_required');
        exit;
    }
}

// Jika sudah login dan mencoba ke halaman login, redirect langsung ke dashboard
if ($page === 'login' && isLoggedIn()) {
    header('Location: index.php?page=dashboard');
    exit;
}

// ------------------------------------------------------------------------------
// Load Controllers
// ------------------------------------------------------------------------------
require_once BASE_PATH . '/controllers/AuthController.php';
require_once BASE_PATH . '/controllers/DashboardController.php';
require_once BASE_PATH . '/controllers/LetterController.php';
require_once BASE_PATH . '/controllers/StaffController.php';
require_once BASE_PATH . '/controllers/OfficialController.php';
require_once BASE_PATH . '/controllers/VerificationController.php';
require_once BASE_PATH . '/controllers/AdminController.php';

// ------------------------------------------------------------------------------
// Dispatcher Rute
// ------------------------------------------------------------------------------
switch ($page) {
    case 'login':
        $authController = new AuthController();
        $authController->login();
        break;

    case 'logout':
        $authController = new AuthController();
        $authController->logout();
        break;

    case 'dashboard':
        $dashboardController = new DashboardController();
        $dashboardController->index();
        break;

    case 'verifikasi':
        // Halaman publik verifikasi keabsahan dokumen QR (Fase 6)
        $verificationController = new VerificationController();
        $verificationController->index();
        break;

    // Rute Pemohon (Mahasiswa) - Fase 3
    case 'jenis-surat':
    case 'jenis_surat':
        if (!hasRole('pemohon', 'admin')) {
            renderAccessDenied();
            break;
        }
        $letterController = new LetterController();
        $letterController->jenisSurat();
        break;

    case 'form-pengajuan':
    case 'form_pengajuan':
    case 'pengajuan':
        if (!hasRole('pemohon', 'admin')) {
            renderAccessDenied();
            break;
        }
        $letterController = new LetterController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $letterController->submitPengajuan();
        } else {
            $letterController->formPengajuan();
        }
        break;

    case 'riwayat':
        if (!hasRole('pemohon', 'admin')) {
            renderAccessDenied();
            break;
        }
        $letterController = new LetterController();
        if (isset($_GET['id']) && (int)$_GET['id'] > 0) {
            $letterController->tracking();
        } else {
            $letterController->riwayat();
        }
        break;

    case 'tracking':
        if (!hasRole('pemohon', 'admin', 'staf', 'pejabat')) {
            renderAccessDenied();
            break;
        }
        $letterController = new LetterController();
        $letterController->tracking();
        break;

    case 'profil':
        if (!hasRole('pemohon', 'admin')) {
            renderAccessDenied();
            break;
        }
        renderPhasePlaceholder(
            'Profil Mahasiswa',
            'Halaman pengelolaan data profil dan informasi akademik mahasiswa.',
            'bi-person-lines-fill'
        );
        break;

    // Rute Staf Akademik - Fase 4
    case 'pemeriksaan':
        if (!hasRole('staf', 'admin')) {
            renderAccessDenied();
            break;
        }
        $staffController = new StaffController();
        if (isset($_GET['id']) && (int)$_GET['id'] > 0) {
            $staffController->detailPemeriksaan();
        } else {
            $staffController->pemeriksaan();
        }
        break;

    case 'detail-pemeriksaan':
    case 'detail_pemeriksaan':
        if (!hasRole('staf', 'admin')) {
            renderAccessDenied();
            break;
        }
        $staffController = new StaffController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $staffController->prosesTindakan();
        } else {
            $staffController->detailPemeriksaan();
        }
        break;

    case 'proses_surat':
    case 'arsip':
    case 'log_aktivitas':
        if (!hasRole('staf', 'admin')) {
            renderAccessDenied();
            break;
        }
        $titles = [
            'proses_surat'  => 'Kelola Proses & Draf Surat',
            'arsip'         => 'Pengarsipan Surat Selesai',
            'log_aktivitas' => 'Riwayat Aktivitas Staf'
        ];
        renderPhasePlaceholder(
            $titles[$page] ?? 'Layanan Staf',
            "Modul {$page} untuk Staf Akademik sedang disiapkan.",
            'bi-inbox'
        );
        break;

    // Rute Pejabat Penyetuju (Dekanat) - Fase 5
    case 'persetujuan':
        if (!hasRole('pejabat', 'admin')) {
            renderAccessDenied();
            break;
        }
        $officialController = new OfficialController();
        if (isset($_GET['id']) && (int)$_GET['id'] > 0) {
            $officialController->previewDokumen();
        } else {
            $officialController->persetujuan();
        }
        break;

    case 'preview-dokumen':
    case 'preview_dokumen':
        if (!hasRole('pejabat', 'admin', 'staf')) {
            renderAccessDenied();
            break;
        }
        $officialController = new OfficialController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $officialController->signDocument();
        } else {
            $officialController->previewDokumen();
        }
        break;

    case 'riwayat_persetujuan':
    case 'riwayat-persetujuan':
        if (!hasRole('pejabat', 'admin')) {
            renderAccessDenied();
            break;
        }
        $officialController = new OfficialController();
        $officialController->riwayatPersetujuan();
        break;

    // Rute Administrator - Fase 6
    case 'users':
        if (!hasRole('admin')) {
            renderAccessDenied();
            break;
        }
        $adminController = new AdminController();
        $action = $_GET['action'] ?? '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if ($action === 'add') {
                $adminController->addUser();
            } elseif ($action === 'reset_password') {
                $adminController->resetPassword();
            } else {
                $adminController->users();
            }
        } else {
            $adminController->users();
        }
        break;

    case 'audit_log':
    case 'audit-log':
        if (!hasRole('admin')) {
            renderAccessDenied();
            break;
        }
        $adminController = new AdminController();
        $adminController->auditLog();
        break;

    case 'pengaturan':
        if (!hasRole('admin')) {
            renderAccessDenied();
            break;
        }
        renderPhasePlaceholder(
            'Pengaturan Konfigurasi Sistem',
            'Konfigurasi umum sistem informasi persuratan, waktu timeout sesi, dan parameter validasi TTE.',
            'bi-gear'
        );
        break;

    default:
        http_response_code(404);
        renderPhasePlaceholder(
            '404 - Halaman Tidak Ditemukan',
            'Halaman yang Anda tuju tidak terdaftar pada sistem informasi persuratan.',
            'bi-exclamation-triangle'
        );
        break;
}

/**
 * Render halaman placeholder yang dibungkus layout resmi untuk menu fase selanjutnya
 */
function renderPhasePlaceholder(string $title, string $description, string $icon = 'bi-info-circle'): void
{
    $user = currentUser();
    $pageTitle = $title;
    $breadcrumb = [
        'Dashboard' => 'index.php?page=dashboard',
        $title => ''
    ];

    require_once BASE_PATH . '/views/layouts/header.php';
    ?>
    <div class="card-academic p-5 text-center my-4">
        <div class="mx-auto mb-3" style="width: 72px; height: 72px; border-radius: 50%; background-color: #E7F0EC; color: #2E7465; display: flex; align-items: center; justify-content: center; font-size: 2rem;">
            <i class="bi <?= htmlspecialchars($icon) ?>"></i>
        </div>
        <h4 class="fw-bold text-dark-green mb-2"><?= htmlspecialchars($title) ?></h4>
        <p class="text-muted small mx-auto mb-4" style="max-width: 520px; line-height: 1.6;">
            <?= htmlspecialchars($description) ?>
        </p>
        <div class="d-flex justify-content-center gap-2">
            <a href="index.php?page=dashboard" class="btn btn-primary-custom btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard
            </a>
        </div>
    </div>
    <?php
    require_once BASE_PATH . '/views/layouts/footer.php';
}

/**
 * Render pesan 403 Forbidden jika role pengguna tidak memiliki izin akses
 */
function renderAccessDenied(): void
{
    http_response_code(403);
    $user = currentUser();
    $pageTitle = '403 Akses Ditolak';
    $breadcrumb = [
        'Dashboard' => 'index.php?page=dashboard',
        'Akses Ditolak' => ''
    ];

    require_once BASE_PATH . '/views/layouts/header.php';
    ?>
    <div class="card-academic p-5 text-center my-4">
        <div class="mx-auto mb-3 text-danger" style="font-size: 3.5rem;">
            <i class="bi bi-shield-x"></i>
        </div>
        <h4 class="fw-bold text-danger mb-2">403 - Akses Tidak Diizinkan</h4>
        <p class="text-muted small mx-auto mb-4" style="max-width: 480px;">
            Akun Anda dengan role <strong><?= htmlspecialchars($user['role_display'] ?? '') ?></strong> tidak memiliki hak akses untuk membuka modul ini.
        </p>
        <a href="index.php?page=dashboard" class="btn btn-primary-custom btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard Anda
        </a>
    </div>
    <?php
    require_once BASE_PATH . '/views/layouts/footer.php';
}
