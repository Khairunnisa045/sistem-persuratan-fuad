# SRS - Sistem Informasi Persuratan dan Tanda Tangan Elektronik (FUAD UIN Samarinda)

## 1. Overview
Sistem informasi berbasis web untuk mengelola pengajuan surat akademik, persetujuan, tanda tangan elektronik internal, dan pengarsipan.

## 2. Tech Stack
- Backend: PHP 8 (Native / MVC Pattern)
- Database: MySQL (via PDO dengan Prepared Statements)
- Frontend: HTML5, CSS3 (Custom + Bootstrap 5), JavaScript
- Font: Inter
- Web Server: Apache (XAMPP/Laragon)

## 3. Palet Warna & Desain UI/UX
- Dark Green: #173B35
- Teal: #2E7465
- Light Green: #E7F0EC
- Background: #F7F8F6
- Gold Accent: #D6B875
- White: #FFFFFF
- Layout: Sidebar kiri (dark green), Navbar atas, Breadcrumb, Card statistik dengan ikon.
- Desain: Modern Academic Dashboard, bersih, responsif.

## 4. Hak Akses (Role)
1. Pemohon (Mahasiswa): Ajukan surat, upload dokumen, tracking, unduh hasil.
2. Staf Akademik: Periksa berkas, revisi, proses, teruskan ke pejabat, arsip.
3. Pejabat (Dosen): Setujui/tolak, preview dokumen, tanda tangan elektronik internal.
4. Administrator: Kelola user, role, jenis surat, audit log.

## 5. Skema Database (Minimal)
- users (id, username, password_hash, role_id, nama, nim_nip)
- roles (id, name)
- letter_types (id, name, description)
- letter_requests (id, user_id, letter_type_id, status, form_data JSON, created_at)
- letter_documents (id, request_id, file_path)
- letter_approvals (id, request_id, staff_id, official_id, notes, status)
- letter_signatures (id, request_id, official_id, signed_at, qr_code_hash)
- activity_logs (id, user_id, action, description, created_at)

## 6. Status Surat
Menunggu Pemeriksaan, Perlu Revisi, Sedang Diproses, Menunggu Persetujuan, Disetujui, Selesai, Ditolak.