<?php
/**
 * StaffController
 * Menangani alur kerja Staf Akademik (Fase 4):
 * 1. Daftar tabel seluruh permohonan surat masuk dengan filter status (pemeriksaan)
 * 2. Pemeriksaan detail berkas permohonan mahasiswa (detailPemeriksaan)
 * 3. Pemrosesan tindakan staf (Minta Revisi, Tolak, Setujui & Teruskan) (prosesTindakan)
 * 
 * Sistem Informasi Persuratan dan TTE FUAD UINSI Samarinda
 */

defined('APP_INIT') or die('Akses langsung ditolak');

class StaffController
{
    private PDO $db;

    public function __construct()
    {
        $this->db = getDB();
    }

    /**
     * Memastikan hanya staf atau admin yang dapat mengakses
     */
    private function checkAccess(): array
    {
        if (!isLoggedIn()) {
            header('Location: index.php?page=login');
            exit;
        }

        if (!hasRole('staf', 'admin')) {
            renderAccessDenied();
            exit;
        }

        return currentUser();
    }

    /**
     * Halaman Daftar Seluruh Pengajuan Surat (Dengan Filter Status & Pencarian)
     */
    public function pemeriksaan(): void
    {
        $user = $this->checkAccess();

        $pageTitle = 'Pemeriksaan Berkas Surat Masuk';
        $breadcrumb = [
            'Dashboard Staf' => 'index.php?page=dashboard',
            'Pemeriksaan Berkas' => ''
        ];

        // Filter status & pencarian
        $statusFilter = trim((string)($_GET['status'] ?? ''));
        $search = trim((string)($_GET['q'] ?? ''));

        // Query statistik pengajuan untuk badge filter
        $statsStmt = $this->db->query("
            SELECT status, COUNT(*) as count 
            FROM letter_requests 
            GROUP BY status
        ");
        $countsByStatus = [];
        $totalAll = 0;
        while ($row = $statsStmt->fetch(PDO::FETCH_ASSOC)) {
            $countsByStatus[$row['status']] = (int)$row['count'];
            $totalAll += (int)$row['count'];
        }

        // Query data pengajuan
        $sql = "
            SELECT r.*, 
                   t.name as letter_type_name, 
                   t.code as letter_type_code,
                   u.nama_lengkap, 
                   u.nim_nip, 
                   u.prodi
            FROM letter_requests r
            JOIN letter_types t ON r.letter_type_id = t.id
            JOIN users u ON r.user_id = u.id
            WHERE 1=1
        ";
        $params = [];

        if (!empty($statusFilter)) {
            $sql .= " AND r.status = :status";
            $params[':status'] = $statusFilter;
        }

        if (!empty($search)) {
            $sql .= " AND (u.nama_lengkap LIKE :q OR u.nim_nip LIKE :q OR r.keperluan LIKE :q OR t.name LIKE :q OR r.reference_number LIKE :q)";
            $params[':q'] = '%' . $search . '%';
        }

        // Urutkan: 'Menunggu Pemeriksaan' di prioritas atas, lalu created_at terbaru
        $sql .= " ORDER BY (CASE WHEN r.status = 'Menunggu Pemeriksaan' THEN 0 ELSE 1 END) ASC, r.created_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $requests = $stmt->fetchAll(PDO::FETCH_ASSOC);

        require_once BASE_PATH . '/views/staff/pemeriksaan.php';
    }

    /**
     * Halaman Pemeriksaan Detail Surat & Berkas (Layout 2 Kolom)
     */
    public function detailPemeriksaan(): void
    {
        $user = $this->checkAccess();
        $requestId = (int)($_GET['id'] ?? 0);

        if ($requestId <= 0) {
            setFlash('danger', 'ID pengajuan surat tidak valid.');
            header('Location: index.php?page=pemeriksaan');
            exit;
        }

        // Ambil detail surat, jenis surat, dan mahasiswa
        $stmt = $this->db->prepare("
            SELECT r.*, 
                   t.name as letter_type_name, 
                   t.code as letter_type_code, 
                   t.description as letter_type_desc, 
                   t.requirements,
                   u.nama_lengkap, 
                   u.nim_nip, 
                   u.prodi,
                   u.email
            FROM letter_requests r
            JOIN letter_types t ON r.letter_type_id = t.id
            JOIN users u ON r.user_id = u.id
            WHERE r.id = :id
            LIMIT 1
        ");
        $stmt->execute([':id' => $requestId]);
        $request = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$request) {
            setFlash('danger', 'Data pengajuan surat tidak ditemukan.');
            header('Location: index.php?page=pemeriksaan');
            exit;
        }

        $pageTitle = 'Pemeriksaan Berkas #REQ-' . str_pad((string)$request['id'], 4, '0', STR_PAD_LEFT);
        $breadcrumb = [
            'Dashboard Staf' => 'index.php?page=dashboard',
            'Pemeriksaan Berkas' => 'index.php?page=pemeriksaan',
            'Detail #' . str_pad((string)$request['id'], 4, '0', STR_PAD_LEFT) => ''
        ];

        // Ambil berkas-berkas persyaratan yang diunggah
        $docStmt = $this->db->prepare("SELECT * FROM letter_documents WHERE request_id = ? ORDER BY id ASC");
        $docStmt->execute([$requestId]);
        $documents = $docStmt->fetchAll(PDO::FETCH_ASSOC);

        // Ambil riwayat tindakan / approval sebelumnya
        $appStmt = $this->db->prepare("
            SELECT a.*, 
                   s.nama_lengkap as staff_name, 
                   o.nama_lengkap as official_name
            FROM letter_approvals a
            LEFT JOIN users s ON a.staff_id = s.id
            LEFT JOIN users o ON a.official_id = o.id
            WHERE a.request_id = ?
            ORDER BY a.created_at DESC
        ");
        $appStmt->execute([$requestId]);
        $approvals = $appStmt->fetchAll(PDO::FETCH_ASSOC);

        // Generate CSRF Token
        $csrfToken = generateCsrfToken();

        require_once BASE_PATH . '/views/staff/detail_pemeriksaan.php';
    }

    /**
     * Memproses Formulir Tindakan Staf (Minta Revisi, Tolak, Setujui & Teruskan)
     */
    public function prosesTindakan(): void
    {
        $user = $this->checkAccess();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=pemeriksaan');
            exit;
        }

        // 1. Validasi CSRF Token
        $token = $_POST['csrf_token'] ?? '';
        if (!verifyCsrfToken($token)) {
            setFlash('danger', 'Validasi keamanan CSRF gagal. Silakan ulangi kembali.');
            header('Location: index.php?page=pemeriksaan');
            exit;
        }

        $requestId = (int)($_POST['request_id'] ?? 0);
        $tindakan = trim((string)($_POST['tindakan'] ?? ''));
        $catatan = trim((string)($_POST['catatan'] ?? ''));

        if ($requestId <= 0) {
            setFlash('danger', 'ID pengajuan tidak valid.');
            header('Location: index.php?page=pemeriksaan');
            exit;
        }

        // Ambil data pengajuan terkini
        $stmt = $this->db->prepare("
            SELECT r.*, t.name as letter_type_name, u.nama_lengkap 
            FROM letter_requests r
            JOIN letter_types t ON r.letter_type_id = t.id
            JOIN users u ON r.user_id = u.id
            WHERE r.id = ? 
            LIMIT 1
        ");
        $stmt->execute([$requestId]);
        $request = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$request) {
            setFlash('danger', 'Data pengajuan surat tidak ditemukan.');
            header('Location: index.php?page=pemeriksaan');
            exit;
        }

        // 2. Tentukan status baru, action approval, dan log aktivitas
        $reqNo = '#REQ-' . str_pad((string)$requestId, 4, '0', STR_PAD_LEFT);
        $newStatus = '';
        $approvalAction = '';
        $logAction = '';
        $logDesc = '';
        $flashMsg = '';
        $flashType = 'success';
        $rejectionNotesToSave = null;

        switch ($tindakan) {
            case 'minta_revisi':
                if (empty($catatan)) {
                    setFlash('danger', 'Catatan revisi wajib diisi agar mahasiswa mengetahui bagian berkas yang perlu diperbaiki.');
                    header('Location: index.php?page=detail-pemeriksaan&id=' . $requestId);
                    exit;
                }
                $newStatus = 'Perlu Revisi';
                $approvalAction = 'revision_requested';
                $rejectionNotesToSave = $catatan;
                $logAction = 'revision_requested';
                $logDesc = "Staf {$user['nama_lengkap']} mengembalikan permohonan {$reqNo} untuk revisi: {$catatan}";
                $flashMsg = "Permohonan <strong>{$reqNo}</strong> berhasil dikembalikan ke mahasiswa dengan status <strong>Perlu Revisi</strong>.";
                $flashType = 'warning';
                break;

            case 'tolak':
                if (empty($catatan)) {
                    setFlash('danger', 'Alasan penolakan wajib diisi untuk mendokumentasikan alasan ditolaknya berkas.');
                    header('Location: index.php?page=detail-pemeriksaan&id=' . $requestId);
                    exit;
                }
                $newStatus = 'Ditolak';
                $approvalAction = 'rejected';
                $rejectionNotesToSave = $catatan;
                $logAction = 'reject_request';
                $logDesc = "Staf {$user['nama_lengkap']} menolak permohonan {$reqNo}: {$catatan}";
                $flashMsg = "Permohonan <strong>{$reqNo}</strong> telah <strong>Ditolak</strong>.";
                $flashType = 'danger';
                break;

            case 'setujui_teruskan':
                if (empty($catatan)) {
                    $catatan = 'Seluruh berkas persyaratan telah diverifikasi lengkap, absah, dan memenuhi standar akademik. Diteruskan ke Dekanat untuk persetujuan & TTE.';
                }
                $newStatus = 'Menunggu Persetujuan';
                $approvalAction = 'forwarded_to_official';
                $rejectionNotesToSave = null; // bersihkan catatan revisi jika sebelumnya ada
                $logAction = 'forward_to_official';
                $logDesc = "Staf {$user['nama_lengkap']} menyetujui dan meneruskan permohonan {$reqNo} ke Dekanat";
                $flashMsg = "Permohonan <strong>{$reqNo}</strong> berhasil diverifikasi dan <strong>Diteruskan ke antrean Pejabat Dekanat</strong>.";
                $flashType = 'success';
                break;

            default:
                setFlash('danger', 'Tindakan yang dipilih tidak valid.');
                header('Location: index.php?page=detail-pemeriksaan&id=' . $requestId);
                exit;
        }

        // 3. Eksekusi Database Transaction
        try {
            $this->db->beginTransaction();

            // Update tabel letter_requests
            $updateStmt = $this->db->prepare("
                UPDATE letter_requests 
                SET status = :status, 
                    rejection_notes = :rejection_notes, 
                    updated_at = NOW() 
                WHERE id = :id
            ");
            $updateStmt->execute([
                ':status'          => $newStatus,
                ':rejection_notes' => $rejectionNotesToSave,
                ':id'              => $requestId,
            ]);

            // Insert ke tabel letter_approvals
            $appInsertStmt = $this->db->prepare("
                INSERT INTO letter_approvals (
                    request_id, staff_id, official_id, action, notes, created_at
                ) VALUES (
                    :request_id, :staff_id, NULL, :action, :notes, NOW()
                )
            ");
            $appInsertStmt->execute([
                ':request_id' => $requestId,
                ':staff_id'   => $user['id'],
                ':action'     => $approvalAction,
                ':notes'      => $catatan,
            ]);

            // Catat audit trail ke activity_logs
            logActivity($user['id'], $logAction, $logDesc);

            $this->db->commit();

            setFlash($flashType, $flashMsg);
            header('Location: index.php?page=detail-pemeriksaan&id=' . $requestId);
            exit;

        } catch (Exception $e) {
            $this->db->rollBack();
            error_log('[STAFF ACTION ERROR] ' . $e->getMessage());
            setFlash('danger', 'Terjadi kesalahan sistem saat memproses tindakan: ' . htmlspecialchars($e->getMessage()));
            header('Location: index.php?page=detail-pemeriksaan&id=' . $requestId);
            exit;
        }
    }
}
