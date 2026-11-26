<?php
/**
 * Konfigurasi Database & Helper Koneksi PDO
 * Sistem Informasi Persuratan dan Tanda Tangan Elektronik
 * FUAD UINSI Samarinda
 */

// Cegah akses langsung jika diperlukan
defined('APP_INIT') or define('APP_INIT', true);

// Konfigurasi Database
define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
define('DB_PORT', getenv('DB_PORT') ?: '3306');
define('DB_NAME', getenv('DB_NAME') ?: 'persuratan_fuad');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
define('DB_CHARSET', 'utf8mb4');

class Database
{
    private static ?PDO $instance = null;

    /**
     * Mendapatkan instance koneksi PDO tunggal (Singleton pattern)
     * Menggunakan Prepared Statements default & strict error handling
     *
     * @return PDO
     * @throws PDOException
     */
    public static function getConnection(): PDO
    {
        if (self::$instance === null) {
            $dsn = sprintf(
                'mysql:host=%s;port=%s;dbname=%s;charset=%s',
                DB_HOST,
                DB_PORT,
                DB_NAME,
                DB_CHARSET
            );

            $options = [
                // Melempar PDOException jika terjadi error query
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                // Hasil query otomatis berbentuk associative array
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                // Wajib FALSE: Gunakan native prepared statement (mencegah SQL Injection)
                PDO::ATTR_EMULATE_PREPARES   => false,
                // Batas timeout koneksi
                PDO::ATTR_TIMEOUT            => 5,
            ];

            try {
                self::$instance = new PDO($dsn, DB_USER, DB_PASS, $options);
            } catch (PDOException $e) {
                // Log pesan error teknis ke error_log server (jangan bocorkan password ke user)
                error_log('[DB CONNECTION ERROR] ' . $e->getMessage());

                // Tampilkan pesan ramah pengguna jika gagal terhubung
                die(self::renderErrorPage($e->getMessage()));
            }
        }

        return self::$instance;
    }

    /**
     * Render pesan error koneksi yang informatif namun aman
     */
    private static function renderErrorPage(string $technicalDetail): string
    {
        return <<<HTML
        <!DOCTYPE html>
        <html lang="id">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Koneksi Database Gagal - SI Persuratan FUAD</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
            <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
            <style>
                body { font-family: 'Inter', sans-serif; background-color: #F7F8F6; color: #173B35; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
                .error-card { background: #FFFFFF; border: 1px solid #E7F0EC; border-radius: 12px; box-shadow: 0 10px 25px rgba(23, 59, 53, 0.08); max-width: 580px; width: 90%; padding: 2rem; }
                .brand-title { color: #173B35; font-weight: 700; font-size: 1.25rem; }
                .accent-bar { width: 50px; height: 4px; background: #2E7465; border-radius: 2px; margin-bottom: 1.5rem; }
                .code-box { background: #F8F9FA; border-left: 4px solid #D6B875; padding: 12px; font-family: monospace; font-size: 0.85rem; border-radius: 4px; word-break: break-all; }
            </style>
        </head>
        <body>
            <div class="error-card">
                <div class="brand-title">Sistem Informasi Persuratan & TTE</div>
                <div class="text-muted small mb-2">FUAD UINSI Samarinda</div>
                <div class="accent-bar"></div>
                <h5 class="text-danger fw-semibold mb-3">Gagal Terhubung ke Database MySQL</h5>
                <p class="text-secondary small">
                    Aplikasi tidak dapat membuat koneksi ke database <strong>persuratan_fuad</strong>. Pastikan:
                </p>
                <ol class="text-secondary small ps-3">
                    <li>Server MySQL di XAMPP / Laragon sudah aktif (Status: Running).</li>
                    <li>Database <code>persuratan_fuad</code> sudah dibuat dan diimpor melalui <code>database.sql</code>.</li>
                    <li>Konfigurasi username & password di <code>config/database.php</code> sudah sesuai.</li>
                </ol>
                <div class="mt-3">
                    <span class="text-muted small d-block mb-1">Pesan Sistem:</span>
                    <div class="code-box text-dark">{$technicalDetail}</div>
                </div>
            </div>
        </body>
        </html>
HTML;
    }
}

/**
 * Helper function ringkas untuk mendapatkan koneksi PDO
 */
function getDB(): PDO
{
    return Database::getConnection();
}
