<?php
/**
 * VerificationController
 * Menangani verifikasi keabsahan dokumen tanda tangan elektronik (QR Code) publik (Fase 6)
 * Dapat diakses publik tanpa login melalui query parameter: ?page=verifikasi&hash=...
 * 
 * Sistem Informasi Persuratan dan TTE FUAD UINSI Samarinda
 */

defined('APP_INIT') or die('Akses langsung ditolak');

class VerificationController
{
    private PDO $db;

    public function __construct()
    {
        $this->db = getDB();
    }

    /**
     * Halaman Publik Verifikasi Dokumen & QR Code Hash
     */
    public function index(): void
    {
        $hash = trim((string)($_GET['hash'] ?? $_POST['hash'] ?? ''));
        // Sanitasi hash (karakter alphanumeric hex saja)
        $cleanHash = preg_replace('/[^a-zA-Z0-9]/', '', $hash);

        $document = null;
        $isValid = false;
        $hasSearched = !empty($cleanHash);

        if ($hasSearched) {
            $stmt = $this->db->prepare("
                SELECT s.*, 
                       r.reference_number, 
                       r.status as request_status, 
                       r.keperluan, 
                       r.form_data, 
                       r.created_at as request_date,
                       t.name as letter_type_name, 
                       t.code as letter_type_code,
                       t.description as letter_type_desc,
                       u.nama_lengkap as pemohon_nama, 
                       u.nim_nip as pemohon_nim, 
                       u.prodi as pemohon_prodi,
                       o.nama_lengkap as signer_name, 
                       o.nim_nip as signer_nip
                FROM letter_signatures s
                JOIN letter_requests r ON s.request_id = r.id
                JOIN letter_types t ON r.letter_type_id = t.id
                JOIN users u ON r.user_id = u.id
                JOIN users o ON s.official_id = o.id
                WHERE s.qr_code_hash = :hash
                LIMIT 1
            ");
            $stmt->execute([':hash' => $cleanHash]);
            $document = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($document) {
                $isValid = true;
                // Catat log pengecekan verifikasi publik ke activity_logs
                logActivity(
                    isLoggedIn() ? currentUser()['id'] : null,
                    'public_verification',
                    "Verifikasi publik dokumen surat #REQ-{$document['request_id']} ({$document['reference_number']}) - Status: VALID"
                );
            } else {
                logActivity(
                    isLoggedIn() ? currentUser()['id'] : null,
                    'public_verification_failed',
                    "Percobaan verifikasi publik dengan hash invalid: {$cleanHash}"
                );
            }
        }

        $pageTitle = 'Verifikasi Keabsahan Tanda Tangan Elektronik';

        require_once BASE_PATH . '/views/public/verifikasi.php';
    }
}
