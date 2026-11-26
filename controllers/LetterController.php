<?php
/**
 * LetterController
 * Menangani alur bisnis persuratan mahasiswa (Fase 3):
 * 1. Menampilkan katalog jenis surat (jenis_surat)
 * 2. Form pengajuan multi-step (form_pengajuan)
 * 3. Pemrosesan & validasi berkas upload (submit_pengajuan)
 * 4. Riwayat pengajuan (riwayat)
 * 5. Pelacakan posisi surat dengan timeline vertikal (tracking)
 * 
 * Sistem Informasi Persuratan dan TTE FUAD UINSI Samarinda
 */

defined('APP_INIT') or die('Akses langsung ditolak');

class LetterController
{
    private PDO $db;

    public function __construct()
    {
        $this->db = getDB();
    }

    /**
     * Halaman Katalog Jenis Surat
     */
    public function jenisSurat(): void
    {
        if (!isLoggedIn()) {
            header('Location: index.php?page=login');
            exit;
        }

        $user = currentUser();
        $pageTitle = 'Katalog Jenis Surat Akademik';
        $breadcrumb = [
            'Dashboard' => 'index.php?page=dashboard',
            'Daftar Jenis Surat' => ''
        ];

        // Ambil seluruh jenis surat aktif
        $stmt = $this->db->prepare("SELECT * FROM letter_types WHERE is_active = 1 ORDER BY id ASC");
        $stmt->execute();
        $letterTypes = $stmt->fetchAll(PDO::FETCH_ASSOC);

        require_once BASE_PATH . '/views/letters/jenis_surat.php';
    }

    /**
     * Halaman Formulir Pengajuan Surat Bertahap (Multi-Step Wizard)
     */
    public function formPengajuan(): void
    {
        if (!isLoggedIn()) {
            header('Location: index.php?page=login');
            exit;
        }

        if (!hasRole('pemohon', 'admin')) {
            renderAccessDenied();
            return;
        }

        $user = currentUser();
        $pageTitle = 'Formulir Pengajuan Surat';
        $breadcrumb = [
            'Dashboard' => 'index.php?page=dashboard',
            'Jenis Surat' => 'index.php?page=jenis-surat',
            'Pengajuan Baru' => ''
        ];

        // Ambil semua jenis surat aktif untuk pilihan dropdown
        $stmt = $this->db->prepare("SELECT * FROM letter_types WHERE is_active = 1 ORDER BY id ASC");
        $stmt->execute();
        $letterTypes = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Cek apakah ada jenis surat yang dipilih melalui query string (?type_id=... atau ?code=...)
        $selectedTypeId = (int)($_GET['type_id'] ?? 0);
        $selectedCode = trim((string)($_GET['code'] ?? ''));

        $selectedType = null;
        foreach ($letterTypes as $lt) {
            if ($selectedTypeId > 0 && (int)$lt['id'] === $selectedTypeId) {
                $selectedType = $lt;
                break;
            }
            if (!empty($selectedCode) && strtolower($lt['code']) === strtolower($selectedCode)) {
                $selectedType = $lt;
                break;
            }
        }

        // Generate CSRF Token
        $csrfToken = generateCsrfToken();

        require_once BASE_PATH . '/views/letters/form_pengajuan.php';
    }

    /**
     * Pemrosesan Pengajuan Surat & Upload Dokumen Berkas Persyaratan (POST)
     */
    public function submitPengajuan(): void
    {
        if (!isLoggedIn()) {
            header('Location: index.php?page=login');
            exit;
        }

        if (!hasRole('pemohon', 'admin')) {
            renderAccessDenied();
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=form-pengajuan');
            exit;
        }

        // 1. Verifikasi CSRF Token
        $token = $_POST['csrf_token'] ?? '';
        if (!verifyCsrfToken($token)) {
            setFlash('danger', 'Validasi keamanan form (CSRF) gagal. Silakan coba kembali.');
            header('Location: index.php?page=form-pengajuan');
            exit;
        }

        $user = currentUser();
        $typeId = (int)($_POST['letter_type_id'] ?? 0);
        $keperluan = trim((string)($_POST['keperluan'] ?? ''));

        // Validasi Dasar
        if ($typeId <= 0 || empty($keperluan)) {
            setFlash('danger', 'Jenis surat dan keperluan pengajuan wajib diisi.');
            header('Location: index.php?page=form-pengajuan' . ($typeId > 0 ? '&type_id=' . $typeId : ''));
            exit;
        }

        // Ambil data master jenis surat
        $stmt = $this->db->prepare("SELECT * FROM letter_types WHERE id = ? AND is_active = 1 LIMIT 1");
        $stmt->execute([$typeId]);
        $letterType = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$letterType) {
            setFlash('danger', 'Jenis surat yang dipilih tidak valid atau tidak aktif.');
            header('Location: index.php?page=form-pengajuan');
            exit;
        }

        // 2. Olah & Susun data dinamis formulir (form_data)
        $formDataInput = $_POST['form_data'] ?? [];
        $formData = [];
        if (is_array($formDataInput)) {
            foreach ($formDataInput as $key => $val) {
                $cleanKey = preg_replace('/[^a-zA-Z0-9_]/', '', (string)$key);
                if (is_string($val)) {
                    $formData[$cleanKey] = trim(strip_tags($val));
                }
            }
        }

        // 3. Validasi Dokumen Upload
        $requirements = json_decode($letterType['requirements'] ?? '[]', true) ?: [];
        $uploadedFiles = [];
        $allowedExtensions = ['pdf', 'jpg', 'jpeg', 'png'];
        $allowedMimes = ['application/pdf', 'image/jpeg', 'image/png'];
        $maxFileSize = 2 * 1024 * 1024; // 2 MB

        // Pastikan folder uploads/documents/ siap
        $uploadDir = BASE_PATH . '/uploads/documents';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $errors = [];

        // Periksa setiap berkas sesuai requirement
        foreach ($requirements as $index => $reqName) {
            $inputName = "doc_" . $index;
            $file = $_FILES[$inputName] ?? null;

            if (!$file || empty($file['tmp_name']) || $file['error'] !== UPLOAD_ERR_OK) {
                $errors[] = "Berkas '{$reqName}' wajib diunggah.";
                continue;
            }

            // Validasi Ukuran File
            if ($file['size'] > $maxFileSize) {
                $errors[] = "Berkas '{$reqName}' melebihi batas maksimal 2MB.";
                continue;
            }

            // Validasi Ekstensi
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, $allowedExtensions, true)) {
                $errors[] = "Berkas '{$reqName}' harus berformat PDF, JPG, atau PNG.";
                continue;
            }

            // Validasi Real MIME Type (Server-Side)
            $mime = finfo_file($finfo, $file['tmp_name']);
            if (!in_array($mime, $allowedMimes, true)) {
                $errors[] = "Format riil berkas '{$reqName}' ({$mime}) tidak diizinkan.";
                continue;
            }

            // Buat nama file fisik yang aman & unik
            $safeRandom = bin2hex(random_bytes(8));
            $safeFileName = "doc_{$typeId}_{$user['id']}_{$safeRandom}." . $ext;
            $targetPath = $uploadDir . '/' . $safeFileName;
            $relativeDbPath = "uploads/documents/" . $safeFileName;

            $uploadedFiles[] = [
                'name'      => $reqName,
                'tmp_name'  => $file['tmp_name'],
                'target'    => $targetPath,
                'db_path'   => $relativeDbPath,
                'size'      => (int)$file['size'],
                'mime'      => $mime,
            ];
        }
        finfo_close($finfo);

        // Jika terdapat error validasi berkas
        if (!empty($errors)) {
            setFlash('danger', implode('<br>', $errors));
            header('Location: index.php?page=form-pengajuan&type_id=' . $typeId);
            exit;
        }

        // 4. Simpan ke Database Menggunakan Transaksi PDO
        try {
            $this->db->beginTransaction();

            // Insert ke tabel letter_requests
            $stmt = $this->db->prepare("
                INSERT INTO letter_requests (
                    user_id, letter_type_id, status, keperluan, form_data
                ) VALUES (
                    :user_id, :type_id, 'Menunggu Pemeriksaan', :keperluan, :form_data
                )
            ");
            $stmt->execute([
                ':user_id'   => $user['id'],
                ':type_id'   => $typeId,
                ':keperluan' => $keperluan,
                ':form_data' => json_encode($formData, JSON_UNESCAPED_UNICODE),
            ]);
            $requestId = (int)$this->db->lastInsertId();

            // Pindahkan file fisik dan catat ke tabel letter_documents
            $docStmt = $this->db->prepare("
                INSERT INTO letter_documents (
                    request_id, document_name, file_path, file_size, file_type
                ) VALUES (
                    :request_id, :document_name, :file_path, :file_size, :file_type
                )
            ");

            foreach ($uploadedFiles as $doc) {
                if (!move_uploaded_file($doc['tmp_name'], $doc['target'])) {
                    throw new RuntimeException("Gagal memindahkan file upload: " . $doc['name']);
                }

                $docStmt->execute([
                    ':request_id'    => $requestId,
                    ':document_name' => $doc['name'],
                    ':file_path'     => $doc['db_path'],
                    ':file_size'     => $doc['size'],
                    ':file_type'     => $doc['mime'],
                ]);
            }

            // Catat ke activity_logs
            logActivity(
                $user['id'],
                'create_request',
                "Mengajukan permohonan surat {$letterType['name']} (#REQ-" . str_pad((string)$requestId, 4, '0', STR_PAD_LEFT) . ")"
            );

            $this->db->commit();

            setFlash('success', "Permohonan surat <strong>{$letterType['name']}</strong> berhasil dikirim dengan nomor berkas <strong>#REQ-" . str_pad((string)$requestId, 4, '0', STR_PAD_LEFT) . "</strong>.");
            header('Location: index.php?page=tracking&id=' . $requestId);
            exit;

        } catch (Exception $e) {
            $this->db->rollBack();
            // Bersihkan file yang sempat terpindah jika database gagal
            foreach ($uploadedFiles as $doc) {
                if (file_exists($doc['target'])) {
                    @unlink($doc['target']);
                }
            }
            error_log("[LETTER SUBMIT ERROR] " . $e->getMessage());
            setFlash('danger', 'Terjadi kesalahan sistem saat menyimpan pengajuan: ' . htmlspecialchars($e->getMessage()));
            header('Location: index.php?page=form-pengajuan&type_id=' . $typeId);
            exit;
        }
    }

    /**
     * Halaman Riwayat Pengajuan Surat Mahasiswa
     */
    public function riwayat(): void
    {
        if (!isLoggedIn()) {
            header('Location: index.php?page=login');
            exit;
        }

        $user = currentUser();
        $pageTitle = 'Riwayat Pengajuan Surat';
        $breadcrumb = [
            'Dashboard' => 'index.php?page=dashboard',
            'Riwayat Surat' => ''
        ];

        // Filter status opsional
        $statusFilter = trim((string)($_GET['status'] ?? ''));

        // Query daftar pengajuan
        $sql = "
            SELECT r.*, t.name as letter_type_name, t.code as letter_type_code
            FROM letter_requests r
            JOIN letter_types t ON r.letter_type_id = t.id
            WHERE 1=1
        ";
        $params = [];

        // Jika bukan admin, hanya bisa melihat milik sendiri
        if (strtolower($user['role_name']) !== 'admin') {
            $sql .= " AND r.user_id = :user_id";
            $params[':user_id'] = $user['id'];
        }

        if (!empty($statusFilter)) {
            $sql .= " AND r.status = :status";
            $params[':status'] = $statusFilter;
        }

        $sql .= " ORDER BY r.created_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $requests = $stmt->fetchAll(PDO::FETCH_ASSOC);

        require_once BASE_PATH . '/views/letters/riwayat.php';
    }

    /**
     * Halaman Tracking / Pelacakan Surat dengan Timeline Vertikal (Sesuai PRD & Tasks)
     */
    public function tracking(): void
    {
        if (!isLoggedIn()) {
            header('Location: index.php?page=login');
            exit;
        }

        $user = currentUser();
        $requestId = (int)($_GET['id'] ?? 0);

        if ($requestId <= 0) {
            setFlash('warning', 'ID pengajuan surat tidak valid.');
            header('Location: index.php?page=riwayat');
            exit;
        }

        // Ambil detail surat beserta data pemohon dan jenis surat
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
            header('Location: index.php?page=riwayat');
            exit;
        }

        // Validasi Hak Akses Kepemilikan (Pemohon hanya boleh melihat suratnya sendiri)
        $roleName = strtolower($user['role_name'] ?? '');
        if ($roleName === 'pemohon' && (int)$request['user_id'] !== $user['id']) {
            renderAccessDenied();
            return;
        }

        $pageTitle = 'Pelacakan Status Surat #REQ-' . str_pad((string)$request['id'], 4, '0', STR_PAD_LEFT);
        $breadcrumb = [
            'Dashboard' => 'index.php?page=dashboard',
            'Riwayat Surat' => 'index.php?page=riwayat',
            'Tracking' => ''
        ];

        // Ambil dokumen persyaratan yang diunggah
        $docStmt = $this->db->prepare("SELECT * FROM letter_documents WHERE request_id = ? ORDER BY id ASC");
        $docStmt->execute([$requestId]);
        $documents = $docStmt->fetchAll(PDO::FETCH_ASSOC);

        // Ambil riwayat persetujuan/verifikasi untuk timeline vertikal
        $appStmt = $this->db->prepare("
            SELECT a.*, 
                   s.nama_lengkap as staff_name, 
                   o.nama_lengkap as official_name
            FROM letter_approvals a
            LEFT JOIN users s ON a.staff_id = s.id
            LEFT JOIN users o ON a.official_id = o.id
            WHERE a.request_id = ?
            ORDER BY a.created_at ASC
        ");
        $appStmt->execute([$requestId]);
        $approvals = $appStmt->fetchAll(PDO::FETCH_ASSOC);

        // Ambil data tanda tangan digital (jika sudah ada)
        $sigStmt = $this->db->prepare("
            SELECT s.*, u.nama_lengkap as signer_name
            FROM letter_signatures s
            JOIN users u ON s.official_id = u.id
            WHERE s.request_id = ?
            LIMIT 1
        ");
        $sigStmt->execute([$requestId]);
        $signature = $sigStmt->fetch(PDO::FETCH_ASSOC);

        // Ambil data arsip final (jika sudah selesai)
        $arcStmt = $this->db->prepare("SELECT * FROM letter_archives WHERE request_id = ? LIMIT 1");
        $arcStmt->execute([$requestId]);
        $archive = $arcStmt->fetch(PDO::FETCH_ASSOC);

        require_once BASE_PATH . '/views/letters/tracking.php';
    }
}
