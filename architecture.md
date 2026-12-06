# Architecture - Sistem Informasi Persuratan (FUAD UINSI Samarinda)

## 1. Tujuan
Dokumen ini menjelaskan rancangan teknis arsitektur aplikasi Sistem Informasi Persuratan dan Tanda Tangan Elektronik berbasis web (PHP Native) dengan pola MVC.

## 2. Teknologi
- Bahasa: PHP 8.x
- Database: MySQL (PDO)
- Frontend: HTML5, CSS3, JavaScript, Bootstrap 5
- Web Server: Apache (XAMPP/Laragon)
- Format UI: Modern Academic Dashboard

## 3. Gaya Arsitektur (MVC)
Alur: Request -> index.php (Router) -> Controller -> Model (Database) -> View (UI).
- **Controllers**: Mengatur logika request, memanggil model, dan me-render view.
- **Models**: Mengurus query database (SELECT, INSERT, UPDATE, DELETE) menggunakan PDO Prepared Statements.
- **Views**: Mengatur tampilan HTML/PHP yang dilihat pengguna. Menggunakan layouting (sidebar & navbar).

## 4. Struktur Direktori yang Disarankan
sistem-persuratan/
├── config/
│   └── database.php       # Koneksi PDO ke MySQL
├── controllers/
│   ├── AuthController.php
│   ├── DashboardController.php
│   ├── LetterController.php
│   └── UserController.php
├── models/
│   ├── User.php
│   ├── Letter.php
│   └── Log.php
├── views/
│   ├── layouts/           # header.php, sidebar.php, footer.php
│   ├── auth/              # login.php
│   ├── dashboard/         # index_pemohon.php, index_staf.php, dll.
│   ├── letters/           # form_pengajuan.php, tracking.php, preview.php
│   └── users/             # manajemen_user.php
├── assets/
│   ├── css/               # style.css (Custom UI/UX)
│   ├── js/                # script.js (Modal, Toast, Chart)
│   └── img/               # Logo, QR Code placeholder
├── database.sql           # Skema DB & Data Dummy
├── index.php              # Entry point & Router utama
└── .htaccess              # URL Rewrite

## 5. Skema Database (Relasi Utama)
- `users` (id, username, password, role_id, nama_lengkap, nim_nip)
- `roles` (id, name: pemohon, staf, pejabat, admin)
- `letter_types` (id, name)
- `letter_requests` (id, user_id, letter_type_id, status, form_data, created_at)
- `letter_approvals` (id, request_id, staff_id, official_id, notes, status)
- `letter_signatures` (id, request_id, official_id, signed_at, qr_code_hash)