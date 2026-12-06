# Sistem Informasi Persuratan dan Simulasi Tanda Tangan Elektronik (TTE)

Aplikasi web manajemen layanan persuratan akademik, verifikasi dokumen, simulasi Tanda Tangan Elektronik (TTE) internal berbasis QR Code, dan pengarsipan digital untuk **Fakultas Ushuluddin, Adab dan Dakwah (FUAD) UINSI Samarinda**.

---

## Fitur Utama

### 1. Pemohon (Mahasiswa)
- **Katalog Jenis Surat**: Daftar 6 layanan surat akademik (`SKAK`, `SPP`, `SKM`, `SPCA`, `SKL`, `SPO`) lengkap dengan syarat berkas.
- **Formulir Pengajuan Multi-Step (Wizard)**: Pengisian data dinamis sesuai jenis surat, unggah dokumen persyaratan (validasi PDF/JPG/PNG maksimal 2MB), serta ringkasan konfirmasi.
- **Riwayat & Pelacakan (Tracking)**: Pemantauan status berkas secara real-time menggunakan tampilan *timeline* vertikal 5 tahap.

### 2. Staf Akademik
- **Antrean Pemeriksaan Berkas**: Tabel seluruh pengajuan surat mahasiswa dilengkapi filter status dan pencarian cepat.
- **Verifikasi Detail**: Tinjau rincian formulir serta pratinjau/unduh lampiran dokumen mahasiswa.
- **Tindakan Pemeriksaan**: Minta Revisi, Tolak Pengajuan, atau Setujui & Teruskan ke Dekanat (dengan modal konfirmasi).

### 3. Pejabat (Dekanat)
- **Antrean Persetujuan**: Daftar berkas terverifikasi staf yang menunggu otorisasi pimpinan.
- **Preview Dokumen Lembar A4**: Tampilan surat resmi menyerupai kertas A4 lengkap dengan Kop Surat FUAD UINSI Samarinda, isi dinamis, dan dukungan cetak/PDF.
- **Simulasi TTE & QR Code**: Pembubuhan simulasi tanda tangan elektronik internal yang menghasilkan hash unik SHA-256 dan QR Code verifikasi publik.

### 4. Administrator & Verifikasi Publik
- **Verifikasi QR Publik**: Portal verifikasi dokumen tanpa login (`?page=verifikasi&hash=...`) untuk mengecek keabsahan nomor surat, pemohon, penandatangan, dan hash SHA-256.
- **Manajemen Pengguna**: Pengelolaan akun pengguna (RBAC 4 peran), penambahan user baru, dan reset password terenkripsi (`BCRYPT`).
- **Audit Log**: Pencatatan rekam jejak seluruh aktivitas pengguna pada tabel `activity_logs`.

---

## Teknologi yang Digunakan

- **Backend**: PHP 8.x (Native dengan pola MVC)
- **Database**: MySQL / MariaDB (PDO dengan *Prepared Statements* & Transaksi)
- **Frontend**: HTML5, CSS3, JavaScript, Bootstrap 5.3, Bootstrap Icons, Google Font (*Inter*)
- **Web Server**: Apache (XAMPP / Laragon)

---

## Struktur Direktori

```text
mpsi-ttd/
├── assets/
│   ├── css/                  # style.css (Palet Akademik, Wizard, Timeline, Lembar A4)
│   └── js/                   # script.js (Sidebar, Toast, Multi-Step Wizard)
├── config/
│   └── database.php          # Koneksi PDO ke MySQL
├── controllers/
│   ├── AdminController.php
│   ├── AuthController.php
│   ├── DashboardController.php
│   ├── LetterController.php
│   ├── OfficialController.php
│   ├── StaffController.php
│   └── VerificationController.php
├── uploads/
│   ├── archives/             # Direktori arsip surat final
│   └── documents/            # Direktori berkas persyaratan mahasiswa
├── views/
│   ├── admin/                # manajemen_user.php, audit_log.php
│   ├── auth/                 # login.php
│   ├── dashboard/            # Dashboard untuk 4 role
│   ├── layouts/              # header.php, sidebar.php, footer.php
│   ├── letters/              # jenis_surat.php, form_pengajuan.php, riwayat.php, tracking.php
│   ├── official/             # persetujuan.php, preview_dokumen.php, riwayat_persetujuan.php
│   ├── public/               # verifikasi.php
│   └── staff/                # pemeriksaan.php, detail_pemeriksaan.php
├── CONTRIBUTING.md           # Panduan kontribusi proyek
├── LICENSE                   # Lisensi MIT
├── database.sql              # Skema tabel & data awal
└── index.php                 # Entry point & router utama