<?php
/**
 * OfficialController
 * Menangani alur kerja Pejabat / Dekanat (Fase 5):
 * 1. Antrean surat menunggu persetujuan (persetujuan)
 * 2. Preview dokumen gaya lembar A4 (previewDokumen)
 * 3. Simulasi Tanda Tangan Elektronik Internal & Generate Hash QR Code (signDocument)
 * 4. Riwayat dokumen yang telah disetujui (riwayatPersetujuan)
 * 
 * Sistem Informasi Persuratan dan TTE FUAD UINSI Samarinda
 */

defined('APP_INIT') or die('Akses langsung ditolak');

class OfficialController
{
    private PDO $db;

    public function __construct()
    {
        $this->db = getDB();
    }

    /**
     * Memastikan akses hanya untuk pejabat atau administrator
     */
    private function checkAccess(): array
    {
        if (!isLoggedIn()) {
            header('Location: index.php?page=login');
            exit;
        }

        if (!hasRole('pejabat', 'admin')) {
            renderAccessDenied();
            exit;
        }

        return currentUser();
    }

    /**
     * Halaman Dashboard / Antrean Surat Menunggu Persetujuan
     */
    public function persetujuan(): void
    {
        $user = $this->checkAccess();

        $pageTitle = 'Antrean Persetujuan Surat Dekanat';
        $breadcrumb = [
            'Dashboard Dekanat' => 'index.php?page=dashboard',
            'Persetujuan Surat' => ''
        ];

        // Ambil data antrean berstatus 'Menunggu Persetujuan'
        $stmt = $this->db->prepare("
            SELECT r.*, 
                   t.name as letter_type_name, 
                   t.code as letter_type_code,
                   u.nama_lengkap, 
                   u.nim_nip, 
                   u.prodi
            FROM letter_requests r
            JOIN letter_types t ON r.letter_type_id = t.id
            JOIN users u ON r.user_id = u.id
            WHERE r.status = 'Menunggu Persetujuan'
            ORDER BY r.created_at ASC
        ");
        $stmt->execute();
        $pendingRequests = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Ambil hitungan total yang sudah ditandatangani
        $signedCountStmt = $this->db->query("
            SELECT COUNT(*) FROM letter_signatures
        ");
        $signedCount = (int)$signedCountStmt->fetchColumn();

        require_once BASE_PATH . '/views/official/persetujuan.php';
    }

    /**
     * Halaman Riwayat Surat Yang Telah Disetujui / Ditandatangani
     */
    public function riwayatPersetujuan(): void
    {
        $user = $this->checkAccess();

        $pageTitle = 'Riwayat Surat Yang Telah Ditandatangani';
        $breadcrumb = [
            'Dashboard Dekanat' => 'index.php?page=dashboard',
            'Persetujuan Surat' => 'index.php?page=persetujuan',
            'Riwayat Disetujui' => ''
        ];

        $stmt = $this->db->prepare("
            SELECT r.*, 
                   t.name as letter_type_name, 
                   t.code as letter_type_code,
                   u.nama_lengkap, 
                   u.nim_nip, 
                   u.prodi,
                   s.signed_at,
                   s.qr_code_hash,
                   s.signer_title
            FROM letter_requests r
            JOIN letter_types t ON r.letter_type_id = t.id
            JOIN users u ON r.user_id = u.id
            JOIN letter_signatures s ON s.request_id = r.id
            ORDER BY s.signed_at DESC
        ");
        $stmt->execute();
        $signedRequests = $stmt->fetchAll(PDO::FETCH_ASSOC);

        require_once BASE_PATH . '/views/official/riwayat_persetujuan.php';
    }

    /**
     * Halaman Preview Dokumen (Layout Lembar A4)
     */
    public function previewDokumen(): void
    {
        // Pejabat, staf dan admin boleh membuka preview
        if (!isLoggedIn()) {
            header('Location: index.php?page=login');
            exit;
        }

        if (!hasRole('pejabat', 'staf', 'admin')) {
            renderAccessDenied();
            exit;
        }

        $user = currentUser();
        $requestId = (int)($_GET['id'] ?? 0);

        if ($requestId <= 0) {
            setFlash('danger', 'ID pengajuan surat tidak valid.');
            header('Location: index.php?page=persetujuan');
            exit;
        }

        // Ambil data pengajuan lengkap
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
            header('Location: index.php?page=persetujuan');
            exit;
        }

        $pageTitle = 'Preview Dokumen A4 #' . str_pad((string)$request['id'], 4, '0', STR_PAD_LEFT);
        $breadcrumb = [
            'Dashboard' => 'index.php?page=dashboard',
            'Persetujuan Surat' => 'index.php?page=persetujuan',
            'Preview Lembar A4' => ''
        ];

        // Ambil tanda tangan digital jika surat sudah berstatus disetujui/selesai
        $sigStmt = $this->db->prepare("
            SELECT s.*, u.nama_lengkap as signer_name, u.nim_nip as signer_nip
            FROM letter_signatures s
            JOIN users u ON s.official_id = u.id
            WHERE s.request_id = ?
            LIMIT 1
        ");
        $sigStmt->execute([$requestId]);
        $signature = $sigStmt->fetch(PDO::FETCH_ASSOC);

        // Ambil lampiran berkas pemohon untuk tab info samping
        $docStmt = $this->db->prepare("SELECT * FROM letter_documents WHERE request_id = ? ORDER BY id ASC");
        $docStmt->execute([$requestId]);
        $documents = $docStmt->fetchAll(PDO::FETCH_ASSOC);

        // Ambil arsip final jika ada
        $arcStmt = $this->db->prepare("SELECT * FROM letter_archives WHERE request_id = ? LIMIT 1");
        $arcStmt->execute([$requestId]);
        $archive = $arcStmt->fetch(PDO::FETCH_ASSOC);

        // Generate CSRF Token
        $csrfToken = generateCsrfToken();

        require_once BASE_PATH . '/views/official/preview_dokumen.php';
    }

    /**
     * Memproses Simulasi Tanda Tangan Elektronik Internal (TTE) & Generate QR Hash (POST)
     */
    public function signDocument(): void
    {
        $user = $this->checkAccess();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=persetujuan');
            exit;
        }

        // 1. Validasi CSRF Token
        $token = $_POST['csrf_token'] ?? '';
        if (!verifyCsrfToken($token)) {
            setFlash('danger', 'Validasi keamanan CSRF gagal. Silakan ulangi kembali.');
            header('Location: index.php?page=persetujuan');
            exit;
        }

        $requestId = (int)($_POST['request_id'] ?? 0);
        if ($requestId <= 0) {
            setFlash('danger', 'ID pengajuan surat tidak valid.');
            header('Location: index.php?page=persetujuan');
            exit;
        }

        // Ambil data pengajuan
        $stmt = $this->db->prepare("
            SELECT r.*, 
                   t.code as letter_type_code, 
                   t.name as letter_type_name, 
                   u.nama_lengkap as pemohon_nama
            FROM letter_requests r
            JOIN letter_types t ON r.letter_type_id = t.id
            JOIN users u ON r.user_id = u.id
            WHERE r.id = ?
            LIMIT 1
        ");
        $stmt->execute([$requestId]);
        $request = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$request) {
            setFlash('danger', 'Data surat tidak ditemukan.');
            header('Location: index.php?page=persetujuan');
            exit;
        }

        // Periksa apakah surat sudah pernah ditandatangani
        $checkSig = $this->db->prepare("SELECT id FROM letter_signatures WHERE request_id = ?");
        $checkSig->execute([$requestId]);
        if ($checkSig->fetch()) {
            setFlash('info', 'Surat ini sudah ditandatangani secara elektronik sebelumnya.');
            header('Location: index.php?page=preview-dokumen&id=' . $requestId);
            exit;
        }

        // 2. Susun Nomor Surat Resmi jika belum ada
        $referenceNumber = $request['reference_number'];
        if (empty($referenceNumber)) {
            $monthRoman = $this->getRomanMonth((int)date('n'));
            $year = date('Y');
            $nomorUrut = str_pad((string)($requestId + 410), 3, '0', STR_PAD_LEFT);
            $referenceNumber = "B-{$nomorUrut}/Un.21/F.UAD/PP.00.9/{$monthRoman}/{$year}";
        }

        // 3. Generate SHA-256 Unique Hash untuk QR Code publik
        $rawStringToHash = "UINSI-SAMARINDA|FUAD|TTE|" . $requestId . "|" . $referenceNumber . "|" . $user['id'] . "|" . microtime(true) . "|" . bin2hex(random_bytes(16));
        $qrCodeHash = hash('sha256', $rawStringToHash);

        // 4. Susun Kode Arsip Digital
        $monthRoman = $this->getRomanMonth((int)date('n'));
        $archiveCode = "ARSIP/FUAD/" . date('Y') . "/{$monthRoman}/" . str_pad((string)$requestId, 4, '0', STR_PAD_LEFT);
        $cleanStudentName = preg_replace('/[^a-zA-Z0-9_]/', '_', $request['pemohon_nama']);
        $archiveFilePath = "uploads/archives/{$request['letter_type_code']}_REQ_{$requestId}_{$cleanStudentName}.pdf";

        // 5. Eksekusi Database Transaction
        try {
            $this->db->beginTransaction();

            // A. Update status letter_requests menjadi 'Selesai'
            $updateReq = $this->db->prepare("
                UPDATE letter_requests 
                SET status = 'Selesai', 
                    reference_number = :reference_number, 
                    updated_at = NOW() 
                WHERE id = :id
            ");
            $updateReq->execute([
                ':reference_number' => $referenceNumber,
                ':id'               => $requestId,
            ]);

            // B. Simpan data tanda tangan elektronik ke letter_signatures
            $insertSig = $this->db->prepare("
                INSERT INTO letter_signatures (
                    request_id, official_id, signed_at, qr_code_hash, sign_location, signer_title
                ) VALUES (
                    :request_id, :official_id, NOW(), :qr_code_hash, 'Samarinda', 'Dekan Fakultas Ushuluddin, Adab dan Dakwah'
                )
            ");
            $insertSig->execute([
                ':request_id'   => $requestId,
                ':official_id'  => $user['id'],
                ':qr_code_hash' => $qrCodeHash,
            ]);

            // C. Simpan ke letter_archives
            $insertArc = $this->db->prepare("
                INSERT INTO letter_archives (
                    request_id, archive_code, file_path, archived_by, archived_at
                ) VALUES (
                    :request_id, :archive_code, :file_path, :archived_by, NOW()
                )
            ");
            $insertArc->execute([
                ':request_id'   => $requestId,
                ':archive_code' => $archiveCode,
                ':file_path'    => $archiveFilePath,
                ':archived_by'  => $user['id'],
            ]);

            // D. Catat riwayat persetujuan ke letter_approvals
            $insertApp = $this->db->prepare("
                INSERT INTO letter_approvals (
                    request_id, staff_id, official_id, action, notes, created_at
                ) VALUES (
                    :request_id, NULL, :official_id, 'approved_by_official', 'Disetujui dan dibubuhi simulasi Tanda Tangan Elektronik Internal (TTE) & QR Code oleh Dekan.', NOW()
                )
            ");
            $insertApp->execute([
                ':request_id'  => $requestId,
                ':official_id' => $user['id'],
            ]);

            // E. Catat ke activity_logs
            logActivity(
                $user['id'],
                'official_sign',
                "Dekan {$user['nama_lengkap']} menyetujui dan menandatangani permohonan surat #REQ-{$requestId} ({$request['letter_type_name']}) secara elektronik. Hash: {$qrCodeHash}"
            );

            $this->db->commit();

            setFlash('success', "Surat permohonan <strong>#REQ-" . str_pad((string)$requestId, 4, '0', STR_PAD_LEFT) . "</strong> berhasil disetujui dan dibubuhi TTE elektronik dengan nomor surat <strong>{$referenceNumber}</strong>.");
            header('Location: index.php?page=preview-dokumen&id=' . $requestId);
            exit;

        } catch (Exception $e) {
            $this->db->rollBack();
            error_log('[OFFICIAL SIGN ERROR] ' . $e->getMessage());
            setFlash('danger', 'Terjadi kesalahan sistem saat membubuhkan tanda tangan: ' . htmlspecialchars($e->getMessage()));
            header('Location: index.php?page=preview-dokumen&id=' . $requestId);
            exit;
        }
    }

    /**
     * Helper konversi bulan numerik ke romawi untuk penomoran surat
     */
    private function getRomanMonth(int $month): string
    {
        $romans = [
            1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI',
            7 => 'VII', 8 => 'VIII', 9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII'
        ];
        return $romans[$month] ?? 'I';
    }
}
