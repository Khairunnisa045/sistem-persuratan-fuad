# Sistem Informasi Persuratan & Tanda Tangan Elektronik (TTE)
**Bagian Akademik FUAD UINSI Samarinda**

Prototype ini dibangun untuk memenuhi tugas UAS Mata Kuliah Manajemen Proyek Sistem Informasi. Sistem ini mengelola alur pengajuan surat akademik, verifikasi staf, persetujuan pejabat, hingga simulasi Tanda Tangan Elektronik (TTE) dengan QR Code verifikasi.

## 🚀 Teknologi yang Digunakan
- **Backend:** PHP 8 (Native MVC Pattern & PDO)
- **Database:** MySQL (MariaDB)
- **Frontend:** HTML5, CSS3, JavaScript (Vanilla), Bootstrap 5
- **Arsitektur:** Spec-Driven Development (SDD)

## ✨ Fitur Utama
1. **Multi-Role Access (RBAC):** Admin, Staf Akademik, Pejabat/Dekan, dan Mahasiswa.
2. **Pengajuan Surat:** Formulir *Wizard Multi-Step* interaktif dengan validasi upload berkas (PDF/JPG).
3. **Tracking Surat:** Timeline vertikal status surat yang transparan.
4. **Simulasi TTE:** Generate QR Code berisi *Hash SHA-256* sebagai tanda keaslian dokumen.
5. **Verifikasi Publik:** Halaman scan QR Code untuk mengecek keabsahan surat tanpa login.
6. **Keamanan:** Password hashing (Bcrypt), Prepared Statements (Anti SQLi), Proteksi CSRF, dan Audit Log.

## 🛠️ Cara Instalasi & Menjalankan (Lokal)
1. Pastikan **XAMPP** (Apache & MySQL) sudah terinstal dan berjalan.
2. Pindahkan folder proyek ini ke dalam direktori `C:\xampp\htdocs\`.
3. Buka **phpMyAdmin** (`http://localhost/phpmyadmin`).
4. Buat database baru bernama `persuratan_fuad`.
5. Import file `database.sql` yang ada di dalam folder proyek ini.
6. Buka browser dan akses `http://localhost/nama-folder-anda/index.php`.

## 🔑 Akun Demonstrasi
Semua akun menggunakan password default: **`password123`**

| Role | Username | Nama Lengkap |
| :--- | :--- | :--- |
| **Admin** | `admin` | Administrator Akademik |
| **Staf** | `staf` | Siti Rahmah, S.Sos. |
| **Pejabat** | `pejabat` | Dr. H. Muhammad Ilyas, M.Ag. (Dekan) |
| **Mahasiswa** | `mahasiswa` | Ahmad Fauzi |

## 👨‍💻 Pengembang
[Nama Lengkap Anda] - [NIM Anda]
Jurusan Sistem Informasi - Fakultas Ushuluddin, Adab dan Dakwah (FUAD)
Universitas Islam Negeri Sultan Aji Muhammad Idris (UINSI) Samarinda
