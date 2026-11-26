<?php
/**
 * DashboardController
 * Mengatur data dan tampilan dashboard spesifik untuk masing-masing role
 * Sistem Informasi Persuratan dan TTE FUAD UINSI Samarinda
 */

defined('APP_INIT') or die('Akses langsung ditolak');

class DashboardController
{
    private PDO $db;

    public function __construct()
    {
        $this->db = getDB();
    }

    /**
     * Dispatcher utama dashboard berdasarkan role pengguna
     */
    public function index(): void
    {
        if (!isLoggedIn()) {
            header('Location: index.php?page=login');
            exit;
        }

        $user = currentUser();
        $role = strtolower($user['role_name'] ?? '');

        switch ($role) {
            case 'pemohon':
                $this->renderPemohonDashboard($user);
                break;
            case 'staf':
                $this->renderStafDashboard($user);
                break;
            case 'pejabat':
                $this->renderPejabatDashboard($user);
                break;
            case 'admin':
                $this->renderAdminDashboard($user);
                break;
            default:
                header('Location: index.php?page=login');
                exit;
        }
    }

    /**
     * Dashboard untuk Pemohon (Mahasiswa)
     */
    private function renderPemohonDashboard(array $user): void
    {
        $pageTitle = 'Dashboard Mahasiswa';
        $breadcrumb = ['Dashboard' => 'index.php?page=dashboard'];

        // Statistik Surat Pemohon
        $stats = [
            'total'     => 0,
            'menunggu'  => 0,
            'diproses'  => 0,
            'selesai'   => 0,
            'revisi'    => 0,
        ];
        $recentRequests = [];

        try {
            $stmt = $this->db->prepare("
                SELECT status, COUNT(*) as count 
                FROM letter_requests 
                WHERE user_id = :uid 
                GROUP BY status
            ");
            $stmt->execute(['uid' => $user['id']]);
            $rows = $stmt->fetchAll();

            foreach ($rows as $row) {
                $status = $row['status'];
                $count = (int)$row['count'];
                $stats['total'] += $count;
                if ($status === 'Menunggu Pemeriksaan') $stats['menunggu'] += $count;
                elseif ($status === 'Sedang Diproses' || $status === 'Menunggu Persetujuan') $stats['diproses'] += $count;
                elseif ($status === 'Selesai' || $status === 'Disetujui') $stats['selesai'] += $count;
                elseif ($status === 'Perlu Revisi') $stats['revisi'] += $count;
            }

            // Pengajuan Terbaru Mahasiswa
            $stmtRecent = $this->db->prepare("
                SELECT lr.*, lt.name as letter_type_name, lt.code as letter_type_code
                FROM letter_requests lr
                JOIN letter_types lt ON lr.letter_type_id = lt.id
                WHERE lr.user_id = :uid
                ORDER BY lr.created_at DESC
                LIMIT 5
            ");
            $stmtRecent->execute(['uid' => $user['id']]);
            $recentRequests = $stmtRecent->fetchAll();
        } catch (PDOException $e) {
            error_log('[DASHBOARD ERROR] ' . $e->getMessage());
        }

        require_once BASE_PATH . '/views/dashboard/pemohon.php';
    }

    /**
     * Dashboard untuk Staf Akademik
     */
    private function renderStafDashboard(array $user): void
    {
        $pageTitle = 'Dashboard Staf Akademik';
        $breadcrumb = ['Dashboard Staf' => 'index.php?page=dashboard'];

        $stats = [
            'total'        => 0,
            'menunggu'     => 0,
            'proses'       => 0,
            'persetujuan'  => 0,
            'selesai'      => 0,
            'revisi'       => 0,
        ];
        $recentRequests = [];

        try {
            $stmt = $this->db->query("
                SELECT status, COUNT(*) as count 
                FROM letter_requests 
                GROUP BY status
            ");
            $rows = $stmt->fetchAll();

            foreach ($rows as $row) {
                $status = $row['status'];
                $count = (int)$row['count'];
                $stats['total'] += $count;
                if ($status === 'Menunggu Pemeriksaan') $stats['menunggu'] = $count;
                elseif ($status === 'Sedang Diproses') $stats['proses'] = $count;
                elseif ($status === 'Menunggu Persetujuan') $stats['persetujuan'] = $count;
                elseif ($status === 'Selesai' || $status === 'Disetujui') $stats['selesai'] += $count;
                elseif ($status === 'Perlu Revisi') $stats['revisi'] = $count;
            }

            $stmtRecent = $this->db->query("
                SELECT lr.*, lt.name as letter_type_name, u.nama_lengkap as pemohon_nama, u.nim_nip
                FROM letter_requests lr
                JOIN letter_types lt ON lr.letter_type_id = lt.id
                JOIN users u ON lr.user_id = u.id
                ORDER BY lr.created_at DESC
                LIMIT 6
            ");
            $recentRequests = $stmtRecent->fetchAll();
        } catch (PDOException $e) {
            error_log('[DASHBOARD ERROR] ' . $e->getMessage());
        }

        require_once BASE_PATH . '/views/dashboard/staf.php';
    }

    /**
     * Dashboard untuk Pejabat / Dekanat
     */
    private function renderPejabatDashboard(array $user): void
    {
        $pageTitle = 'Dashboard Dekanat & Persetujuan';
        $breadcrumb = ['Dashboard Persetujuan' => 'index.php?page=dashboard'];

        $stats = [
            'menunggu_tte' => 0,
            'disetujui'    => 0,
            'total_surat'  => 0
        ];
        $pendingSignatures = [];

        try {
            // Surat yang menunggu persetujuan / TTE
            $stmt = $this->db->query("
                SELECT COUNT(*) FROM letter_requests WHERE status = 'Menunggu Persetujuan'
            ");
            $stats['menunggu_tte'] = (int)$stmt->fetchColumn();

            // Total yang sudah ditandatangani
            $stmtSign = $this->db->query("
                SELECT COUNT(*) FROM letter_signatures
            ");
            $stats['disetujui'] = (int)$stmtSign->fetchColumn();

            $stmtTotal = $this->db->query("SELECT COUNT(*) FROM letter_requests");
            $stats['total_surat'] = (int)$stmtTotal->fetchColumn();

            // Surat antrean tanda tangan
            $stmtList = $this->db->query("
                SELECT lr.*, lt.name as letter_type_name, u.nama_lengkap as pemohon_nama, u.nim_nip, u.prodi
                FROM letter_requests lr
                JOIN letter_types lt ON lr.letter_type_id = lt.id
                JOIN users u ON lr.user_id = u.id
                WHERE lr.status = 'Menunggu Persetujuan'
                ORDER BY lr.updated_at ASC
                LIMIT 5
            ");
            $pendingSignatures = $stmtList->fetchAll();
        } catch (PDOException $e) {
            error_log('[DASHBOARD ERROR] ' . $e->getMessage());
        }

        require_once BASE_PATH . '/views/dashboard/pejabat.php';
    }

    /**
     * Dashboard untuk Administrator
     */
    private function renderAdminDashboard(array $user): void
    {
        $pageTitle = 'Dashboard Administrator';
        $breadcrumb = ['Dashboard Admin' => 'index.php?page=dashboard'];

        $stats = [
            'users'        => 0,
            'letter_types' => 0,
            'requests'     => 0,
            'logs'         => 0,
        ];
        $recentLogs = [];

        try {
            $stats['users'] = (int)$this->db->query("SELECT COUNT(*) FROM users")->fetchColumn();
            $stats['letter_types'] = (int)$this->db->query("SELECT COUNT(*) FROM letter_types")->fetchColumn();
            $stats['requests'] = (int)$this->db->query("SELECT COUNT(*) FROM letter_requests")->fetchColumn();
            $stats['logs'] = (int)$this->db->query("SELECT COUNT(*) FROM activity_logs")->fetchColumn();

            $stmtLogs = $this->db->query("
                SELECT a.*, u.nama_lengkap, u.username
                FROM activity_logs a
                LEFT JOIN users u ON a.user_id = u.id
                ORDER BY a.created_at DESC
                LIMIT 7
            ");
            $recentLogs = $stmtLogs->fetchAll();
        } catch (PDOException $e) {
            error_log('[DASHBOARD ERROR] ' . $e->getMessage());
        }

        require_once BASE_PATH . '/views/dashboard/admin.php';
    }
}
