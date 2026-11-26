-- ==============================================================================
-- DATABASE SCHEMA & DUMMY DATA
-- Sistem Informasi Persuratan dan Tanda Tangan Elektronik
-- Fakultas Ushuluddin, Adab dan Dakwah (FUAD) UIN Sultan Aji Muhammad Idris Samarinda
-- ==============================================================================

CREATE DATABASE IF NOT EXISTS `persuratan_fuad` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `persuratan_fuad`;

-- ------------------------------------------------------------------------------
-- 1. TABEL ROLES
-- ------------------------------------------------------------------------------
DROP TABLE IF EXISTS `activity_logs`;
DROP TABLE IF EXISTS `letter_archives`;
DROP TABLE IF EXISTS `letter_signatures`;
DROP TABLE IF EXISTS `letter_approvals`;
DROP TABLE IF EXISTS `letter_documents`;
DROP TABLE IF EXISTS `letter_requests`;
DROP TABLE IF EXISTS `letter_types`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `roles`;

CREATE TABLE `roles` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(50) NOT NULL UNIQUE COMMENT 'Nama teknis role (pemohon, staf, pejabat, admin)',
    `display_name` VARCHAR(100) NOT NULL COMMENT 'Label role yang ditampilkan di UI',
    `description` VARCHAR(255) NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- 2. TABEL USERS
-- ------------------------------------------------------------------------------
CREATE TABLE `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL COMMENT 'Bcrypt hashed password',
    `role_id` INT NOT NULL,
    `nama_lengkap` VARCHAR(150) NOT NULL,
    `nim_nip` VARCHAR(50) NOT NULL UNIQUE,
    `email` VARCHAR(100) NOT NULL,
    `prodi` VARCHAR(100) NULL,
    `no_hp` VARCHAR(20) NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT `fk_users_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- 3. TABEL LETTER_TYPES (Jenis Layanan Surat)
-- ------------------------------------------------------------------------------
CREATE TABLE `letter_types` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `code` VARCHAR(20) NOT NULL UNIQUE,
    `name` VARCHAR(150) NOT NULL,
    `description` TEXT NULL,
    `requirements` TEXT NULL COMMENT 'Daftar syarat berkas dalam JSON',
    `is_active` TINYINT(1) DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- 4. TABEL LETTER_REQUESTS (Pengajuan Surat)
-- ------------------------------------------------------------------------------
CREATE TABLE `letter_requests` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `reference_number` VARCHAR(100) NULL COMMENT 'Nomor surat resmi yang diterbitkan setelah selesai',
    `user_id` INT NOT NULL COMMENT 'ID pemohon (mahasiswa)',
    `letter_type_id` INT NOT NULL,
    `status` ENUM(
        'Menunggu Pemeriksaan',
        'Perlu Revisi',
        'Sedang Diproses',
        'Menunggu Persetujuan',
        'Disetujui',
        'Selesai',
        'Ditolak'
    ) NOT NULL DEFAULT 'Menunggu Pemeriksaan',
    `keperluan` VARCHAR(255) NOT NULL,
    `form_data` JSON NOT NULL COMMENT 'Data spesifik formulir pengajuan (semester, tujuan, dll.)',
    `rejection_notes` TEXT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT `fk_requests_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT `fk_requests_type` FOREIGN KEY (`letter_type_id`) REFERENCES `letter_types` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- 5. TABEL LETTER_DOCUMENTS (Berkas Persyaratan Pengajuan)
-- ------------------------------------------------------------------------------
CREATE TABLE `letter_documents` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `request_id` INT NOT NULL,
    `document_name` VARCHAR(150) NOT NULL,
    `file_path` VARCHAR(255) NOT NULL,
    `file_size` INT NULL COMMENT 'Ukuran file dalam bytes',
    `file_type` VARCHAR(50) NULL,
    `uploaded_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_documents_request` FOREIGN KEY (`request_id`) REFERENCES `letter_requests` (`id`) ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- 6. TABEL LETTER_APPROVALS (Riwayat Verifikasi & Persetujuan)
-- ------------------------------------------------------------------------------
CREATE TABLE `letter_approvals` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `request_id` INT NOT NULL,
    `staff_id` INT NULL,
    `official_id` INT NULL,
    `action` VARCHAR(50) NOT NULL COMMENT 'verified_by_staff, revision_requested, forwarded_to_official, approved_by_official, rejected',
    `notes` TEXT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_approvals_request` FOREIGN KEY (`request_id`) REFERENCES `letter_requests` (`id`) ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT `fk_approvals_staff` FOREIGN KEY (`staff_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE SET NULL,
    CONSTRAINT `fk_approvals_official` FOREIGN KEY (`official_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- 7. TABEL LETTER_SIGNATURES (Tanda Tangan Elektronik Internal & Hash QR)
-- ------------------------------------------------------------------------------
CREATE TABLE `letter_signatures` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `request_id` INT NOT NULL UNIQUE,
    `official_id` INT NOT NULL,
    `signed_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `qr_code_hash` VARCHAR(64) NOT NULL UNIQUE COMMENT 'Hash SHA-256 dokumen untuk validasi QR Code publik',
    `sign_location` VARCHAR(100) NOT NULL DEFAULT 'Samarinda',
    `signer_title` VARCHAR(150) NOT NULL DEFAULT 'Dekan Fakultas Ushuluddin, Adab dan Dakwah',
    CONSTRAINT `fk_signatures_request` FOREIGN KEY (`request_id`) REFERENCES `letter_requests` (`id`) ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT `fk_signatures_official` FOREIGN KEY (`official_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- 8. TABEL LETTER_ARCHIVES (Arsip Dokumen Final)
-- ------------------------------------------------------------------------------
CREATE TABLE `letter_archives` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `request_id` INT NOT NULL UNIQUE,
    `archive_code` VARCHAR(100) NOT NULL UNIQUE,
    `file_path` VARCHAR(255) NOT NULL,
    `archived_by` INT NOT NULL,
    `archived_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_archives_request` FOREIGN KEY (`request_id`) REFERENCES `letter_requests` (`id`) ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT `fk_archives_user` FOREIGN KEY (`archived_by`) REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- 9. TABEL ACTIVITY_LOGS (Audit Trail Sistem)
-- ------------------------------------------------------------------------------
CREATE TABLE `activity_logs` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NULL,
    `action` VARCHAR(100) NOT NULL,
    `description` TEXT NOT NULL,
    `ip_address` VARCHAR(45) NULL,
    `user_agent` TEXT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_logs_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ==============================================================================
-- DATA DUMMY AWAL (INITIAL & SEED DATA)
-- ==============================================================================

-- 1. ROLES
INSERT INTO `roles` (`id`, `name`, `display_name`, `description`) VALUES
(1, 'admin', 'Administrator Sistem', 'Mengelola user, master data jenis surat, pengaturan sistem, dan audit log'),
(2, 'staf', 'Staf Akademik', 'Memeriksa berkas permohonan, memproses surat, dan meneruskan ke pejabat'),
(3, 'pejabat', 'Pejabat Penyetuju', 'Memeriksa draf final, menyetujui, dan melakukan tanda tangan elektronik internal'),
(4, 'pemohon', 'Pemohon / Mahasiswa', 'Mengajukan surat akademik, mengunggah persyaratan, dan mengunduh surat final');

-- 2. USERS
-- Password default untuk semua akun demo adalah: password123
-- Hash Bcrypt PHP: $2y$10$qbq.0uhviW4Ik07iJ.ac6eRqvBeqicFctzFmtyMzPia8pHMDxlGX2
INSERT INTO `users` (`id`, `username`, `password`, `role_id`, `nama_lengkap`, `nim_nip`, `email`, `prodi`, `no_hp`) VALUES
(1, 'admin', '$2y$10$qbq.0uhviW4Ik07iJ.ac6eRqvBeqicFctzFmtyMzPia8pHMDxlGX2', 1, 'Administrator Akademik', '198801152014031001', 'admin.fuad@uinsi.ac.id', 'Bagian Tata Usaha FUAD', '081255550001'),
(2, 'staf', '$2y$10$qbq.0uhviW4Ik07iJ.ac6eRqvBeqicFctzFmtyMzPia8pHMDxlGX2', 2, 'Siti Rahmah, S.Sos.', '199203102018012002', 'siti.rahmah@uinsi.ac.id', 'Subbag Akademik & Kemahasiswaan', '081255550002'),
(3, 'pejabat', '$2y$10$qbq.0uhviW4Ik07iJ.ac6eRqvBeqicFctzFmtyMzPia8pHMDxlGX2', 3, 'Dr. H. Muhammad Ilyas, M.Ag.', '197508152002121002', 'm.ilyas@uinsi.ac.id', 'Pimpinan Dekanat FUAD', '081255550003'),
(4, 'mahasiswa', '$2y$10$qbq.0uhviW4Ik07iJ.ac6eRqvBeqicFctzFmtyMzPia8pHMDxlGX2', 4, 'Ahmad Fauzi', '2111100123', 'ahmad.fauzi@mhs.uinsi.ac.id', 'Komunikasi dan Penyiaran Islam (KPI)', '082155551234');

-- 3. LETTER_TYPES (6 Jenis Surat Akademik)
INSERT INTO `letter_types` (`id`, `code`, `name`, `description`, `requirements`, `is_active`) VALUES
(1, 'SKAK', 'Surat Keterangan Aktif Kuliah', 'Surat keterangan resmi yang menyatakan bahwa mahasiswa berstatus aktif pada semester berjalan untuk keperluan tunjangan gaji orang tua, beasiswa, atau BPJS.', '["Kartu Tanda Mahasiswa (KTM)", "Bukti Pembayaran UKT Semester Terakhir", "Kartu Rencana Studi (KRS) Semester Berjalan"]', 1),
(2, 'SPP', 'Surat Pengantar Penelitian', 'Surat pengantar izin pelaksanaan penelitian skripsi/tugas akhir ke instansi, lembaga, atau instansi terkait.', '["KRS yang memprogramkan Skripsi", "Proposal Penelitian yang Disetujui Pembimbing", "KTM"]', 1),
(3, 'SKM', 'Surat Keterangan Mahasiswa', 'Surat keterangan umum keaktifan mahasiswa untuk keperluan instansi luar, pembuatan visa, atau perlombaan.', '["KTM Asli", "Bukti Pembayaran UKT Semester Berjalan"]', 1),
(4, 'SPCA', 'Surat Permohonan Cuti Akademik', 'Surat permohonan penghentian studi sementara dengan alasan yang sah dan disetujui pimpinan fakultas.', '["Surat Permohonan Tertulis Bermaterai", "Surat Persetujuan Orang Tua/Wali", "Bebas Pustaka Perpustakaan"]', 1),
(5, 'SKL', 'Surat Keterangan Lulus', 'Surat keterangan pengganti ijazah sementara bagi mahasiswa yang telah menyelesaikan ujian munaqasyah/yudisium.', '["Berita Acara Ujian Munaqasyah", "Surat Bebas Plagiasi", "Bukti Penyerahan Naskah Skripsi"]', 1),
(6, 'SPO', 'Surat Pengantar Observasi', 'Surat izin melakukan observasi mata kuliah ke instansi/masyarakat dalam rangka tugas akademik perkuliahan.', '["Surat Rekomendasi Dosen Pengampu", "KTM Anggota Kelompok", "Daftar Lokasi Observasi"]', 1);

-- 4. LETTER_REQUESTS (Sample Data Pengajuan Surat dengan Variasi Status)
INSERT INTO `letter_requests` (`id`, `reference_number`, `user_id`, `letter_type_id`, `status`, `keperluan`, `form_data`, `rejection_notes`, `created_at`, `updated_at`) VALUES
(1, NULL, 4, 1, 'Menunggu Pemeriksaan', 'Pengurusan Tunjangan Gaji PNS Orang Tua', JSON_OBJECT(
    'semester', '5',
    'tahun_akademik', '2026/2027 Ganjil',
    'nama_orang_tua', 'Drs. H. Sulaiman',
    'instansi_orang_tua', 'Dinas Pendidikan Kota Samarinda'
), NULL, '2026-11-20 09:15:00', '2026-11-20 09:15:00'),

(2, NULL, 4, 2, 'Sedang Diproses', 'Penelitian Skripsi Mengenai Manajemen Komunikasi Publik FUAD', JSON_OBJECT(
    'semester', '7',
    'tahun_akademik', '2026/2027 Ganjil',
    'judul_penelitian', 'Analisis Strategi Komunikasi Organisasi Pada Bagian Humas FUAD UINSI Samarinda',
    'instansi_tujuan', 'Bagian Humas UIN Sultan Aji Muhammad Idris Samarinda',
    'alamat_tujuan', 'Jl. H. A. M. Rifaddin, Harapan Baru, Loa Janan Ilir, Samarinda',
    'dosen_pembimbing', 'Dr. Hj. Siti Marwiyah, M.Pd.'
), NULL, '2026-11-21 10:30:00', '2026-11-21 14:00:00'),

(3, NULL, 4, 6, 'Menunggu Persetujuan', 'Tugas Mata Kuliah Komunikasi Penyiaran Radio & TV', JSON_OBJECT(
    'semester', '5',
    'mata_kuliah', 'Produksi Siaran Televisi',
    'instansi_tujuan', 'LPP TVRI Kalimantan Timur Stasiun Samarinda',
    'tanggal_mulai', '2026-12-01',
    'tanggal_selesai', '2026-12-14'
), NULL, '2026-11-22 08:00:00', '2026-11-22 11:20:00'),

(4, 'B-412/In.32/FUAD/PP.00.9/11/2026', 4, 1, 'Selesai', 'Kelengkapan Berkas Beasiswa Kaltim Tuntas 2026', JSON_OBJECT(
    'semester', '5',
    'tahun_akademik', '2026/2027 Ganjil',
    'nama_orang_tua', 'Drs. H. Sulaiman',
    'instansi_orang_tua', 'Masyarakat Umum'
), NULL, '2026-11-15 08:45:00', '2026-11-16 15:30:00'),

(5, NULL, 4, 4, 'Perlu Revisi', 'Permohonan Cuti Sakit Pemulihan Pasca Operasi', JSON_OBJECT(
    'semester', '6',
    'tahun_akademik', '2026/2027 Genap',
    'alasan_cuti', 'Menjalani fisioterapi intensif dan pemulihan pasca operasi tulang'
), 'Mohon lampirkan surat keterangan dokter spesialis dari RSUD A.W. Sjahranie dan surat persetujuan bermaterai dari orang tua.', '2026-11-18 11:10:00', '2026-11-19 13:45:00');

-- 5. LETTER_DOCUMENTS (Dummy Dokumen Lampiran Pengajuan)
INSERT INTO `letter_documents` (`id`, `request_id`, `document_name`, `file_path`, `file_size`, `file_type`, `uploaded_at`) VALUES
(1, 1, 'KTM_Ahmad_Fauzi.pdf', 'uploads/documents/ktm_2111100123.pdf', 312450, 'application/pdf', '2026-11-20 09:15:00'),
(2, 1, 'Bukti_UKT_Semester5.pdf', 'uploads/documents/ukt_2111100123.pdf', 245100, 'application/pdf', '2026-11-20 09:15:00'),
(3, 2, 'Proposal_Penelitian_Skripsi.pdf', 'uploads/documents/proposal_2111100123.pdf', 1048576, 'application/pdf', '2026-11-21 10:30:00'),
(4, 3, 'Surat_Rekomendasi_Dosen.pdf', 'uploads/documents/rekomendasi_dosen.pdf', 415200, 'application/pdf', '2026-11-22 08:00:00'),
(5, 4, 'KTM_dan_UKT_Final.pdf', 'uploads/documents/ktm_ukt_final.pdf', 524288, 'application/pdf', '2026-11-15 08:45:00'),
(6, 5, 'Surat_Keterangan_Dokter_Awal.pdf', 'uploads/documents/surat_dokter_awal.pdf', 612000, 'application/pdf', '2026-11-18 11:10:00');

-- 6. LETTER_APPROVALS (Dummy Riwayat Tindakan Alur Kerja)
INSERT INTO `letter_approvals` (`id`, `request_id`, `staff_id`, `official_id`, `action`, `notes`, `created_at`) VALUES
(1, 2, 2, NULL, 'verified_by_staff', 'Berkas proposal dan persetujuan pembimbing telah lengkap dan sesuai format.', '2026-11-21 14:00:00'),
(2, 3, 2, NULL, 'forwarded_to_official', 'Berkas observasi diverifikasi lengkap. Diteruskan ke Dekanat untuk persetujuan.', '2026-11-22 11:20:00'),
(3, 4, 2, NULL, 'forwarded_to_official', 'Berkas permohonan aktif kuliah diverifikasi sah oleh Staf Akademik.', '2026-11-15 13:00:00'),
(4, 4, NULL, 3, 'approved_by_official', 'Disetujui untuk diterbitkan Surat Keterangan Aktif Kuliah.', '2026-11-16 15:30:00'),
(5, 5, 2, NULL, 'revision_requested', 'Mohon lampirkan surat keterangan dokter spesialis dari RSUD A.W. Sjahranie dan surat persetujuan bermaterai dari orang tua.', '2026-11-19 13:45:00');

-- 7. LETTER_SIGNATURES (Simulasi TTE Internal & SHA-256 Hash untuk Surat #4 yang Selesai)
INSERT INTO `letter_signatures` (`id`, `request_id`, `official_id`, `signed_at`, `qr_code_hash`, `sign_location`, `signer_title`) VALUES
(1, 4, 3, '2026-11-16 15:30:00', 'e3b0c44298fc1c149afbf4c8996fb92427ae41e4649b934ca495991b7852b855', 'Samarinda', 'Dekan Fakultas Ushuluddin, Adab dan Dakwah');

-- 8. LETTER_ARCHIVES (Arsip Surat yang Selesai)
INSERT INTO `letter_archives` (`id`, `request_id`, `archive_code`, `file_path`, `archived_by`, `archived_at`) VALUES
(1, 4, 'ARSIP/FUAD/2026/XI/004', 'uploads/archives/SKAK_B-412_Ahmad_Fauzi.pdf', 2, '2026-11-16 15:45:00');

-- 9. ACTIVITY_LOGS (Audit Trail Dummy)
INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `description`, `ip_address`, `user_agent`, `created_at`) VALUES
(1, 4, 'LOGIN', 'Mahasiswa Ahmad Fauzi berhasil login ke sistem.', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)', '2026-11-20 09:00:00'),
(2, 4, 'CREATE_REQUEST', 'Mahasiswa Ahmad Fauzi membuat pengajuan Surat Keterangan Aktif Kuliah (ID #1).', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)', '2026-11-20 09:15:00'),
(3, 2, 'LOGIN', 'Staf Akademik Siti Rahmah berhasil login.', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)', '2026-11-21 13:45:00'),
(4, 2, 'PROCESS_REQUEST', 'Staf Akademik Siti Rahmah memproses pengajuan Surat Pengantar Penelitian (ID #2).', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)', '2026-11-21 14:00:00'),
(5, 3, 'SIGN_DOCUMENT', 'Dekan Dr. H. Muhammad Ilyas, M.Ag. menandatangani Surat Keterangan Aktif Kuliah (ID #4).', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)', '2026-11-16 15:30:00');
