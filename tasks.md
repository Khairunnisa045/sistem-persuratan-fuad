# Development Tasks - Sistem Persuratan

Petunjuk: Eksekusi berurutan. Jangan lanjut jika tahap sebelumnya belum berjalan.

## Fase 1: Setup & Database
- [x] Buat file `database.sql` (Tabel users, roles, letter_types, letter_requests, letter_approvals, letter_signatures).
- [x] Isi `database.sql` dengan data dummy (4 role, 4 akun dummy, 6 jenis surat).
- [x] Buat `config/database.php` menggunakan PDO.
- [x] Buat `index.php` sebagai router utama.

## Fase 2: Autentikasi & Layout
- [x] Buat `AuthController.php` (Login, logout, session).
- [x] Buat UI Login (Modern Academic style).
- [x] Buat `views/layouts/` (Sidebar dark green, Navbar atas) yang menyesuaikan role.
- [x] Buat halaman Dashboard dasar untuk 4 role.

## Fase 3: Fitur Pemohon (Mahasiswa)
- [x] Buat halaman daftar jenis surat.
- [x] Buat form pengajuan surat (multi-step).
- [x] Buat fitur upload dokumen persyaratan.
- [x] Buat halaman Riwayat & Tracking Surat (timeline vertikal).

## Fase 4: Fitur Staf Akademik
- [x] Buat tabel daftar pengajuan (dengan filter status).
- [x] Buat fitur Pemeriksaan Surat (setuju revisi / tolak).
- [x] Buat fitur "Proses Surat" (generate draft dokumen).

## Fase 5: Fitur Pejabat (Dosen)
- [x] Buat dashboard persetujuan surat.
- [x] Buat halaman Preview Dokumen (tampilan menyerupai lembar A4).
- [x] Buat fitur "Tanda Tangan Elektronik Internal" (simulasi) + generate QR Code.

## Fase 6: Fitur Admin & Verifikasi
- [x] Buat halaman verifikasi QR (publik).
- [x] Buat Manajemen Pengguna & Pengaturan Sistem.
- [x] Buat fitur Audit Log (mencatat setiap aksi user).