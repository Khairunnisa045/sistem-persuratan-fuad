# Panduan Kontribusi (Contributing Guidelines)

Terima kasih atas ketertarikan Anda untuk berkontribusi pada pengembangan **Sistem Informasi Persuratan dan Simulasi Tanda Tangan Elektronik (TTE) FUAD UINSI Samarinda**. Panduan ini disusun untuk menjaga kualitas kode, konsistensi riwayat perubahan, serta kelancaran kolaborasi tim.

---

## 1. Alur Pembuatan Branch

Jangan pernah melakukan *commit* atau *push* langsung ke branch utama (`main`). Setiap perubahan harus dikembangkan pada branch terpisah dengan penamaan yang deskriptif sesuai jenis pekerjaan:

| Prefix Branch | Kegunaan | Contoh |
| :--- | :--- | :--- |
| `fitur/` | Penambahan fitur atau modul baru | `fitur/verifikasi-qr-publik` |
| `fix/` | Perbaikan bug atau celah keamanan | `fix/validasi-upload-pdf` |
| `docs/` | Pembaruan dokumentasi (`README.md`, panduan, dll.) | `docs/panduan-instalasi` |
| `refactor/` | Perapihan struktur kode tanpa mengubah fungsionalitas | `refactor/query-letter-controller` |

### Langkah Membuat Branch Baru
1. Pastikan branch `main` lokal Anda sudah dalam kondisi terbaru:
   ```bash
   git checkout main
   git pull origin main
   ```
2. Buat dan pindah ke branch baru sesuai tugas Anda:
   ```bash
   # Untuk fitur baru
   git checkout -b fitur/nama-fitur

   # Untuk perbaikan bug
   git checkout -b fix/nama-bug
   ```

---

## 2. Aturan Pesan Commit (Conventional Commits)

Proyek ini menerapkan standar **[Conventional Commits](https://www.conventionalcommits.org/)** agar riwayat commit mudah dibaca dan dilacak.

### Format Dasar
```text
<tipe>(<ruang-lingkup opsional>): <deskripsi singkat>
```

### Tipe Commit yang Digunakan
- **`feat:`** — Menambahkan fitur baru ke dalam aplikasi.
  - Contoh: `feat: tambah halaman verifikasi QR publik`
  - Contoh: `feat(pemohon): buat formulir pengajuan surat multi-step`
- **`fix:`** — Memperbaiki bug atau kesalahan logika/keamanan.
  - Contoh: `fix: perbaiki validasi ukuran file maksimal 2MB pada upload berkas`
  - Contoh: `fix(auth): cegah akses halaman staf oleh role mahasiswa`
- **`docs:`** — Perubahan yang hanya berkaitan dengan dokumentasi.
  - Contoh: `docs: lengkapi panduan kontribusi pada CONTRIBUTING.md`
  - Contoh: `docs: tambahkan bagian tim pengembang di README.md`
- **`style:`** — Perubahan format kode atau tampilan CSS tanpa mengubah logika bisnis.
  - Contoh: `style: sesuaikan warna badge status dengan palet akademik`
- **`refactor:`** — Penataan ulang kode tanpa menambah fitur atau memperbaiki bug.
  - Contoh: `refactor: pisahkan helper CSRF ke fungsi tersendiri`
- **`chore:`** — Tugas pemeliharaan rutin (konfigurasi, `.htaccess`, pembaruan dependensi).
  - Contoh: `chore: tambahkan proteksi .htaccess pada direktori uploads`

### Tips Penulisan Pesan Commit
- Gunakan kalimat imperatif (kata kerja perintah) yang ringkas dan jelas.
- Hindari pesan commit yang tidak deskriptif seperti `update`, `fix bug`, atau `final`.
- Buat satu commit untuk satu perubahan yang logis dan fokus.

---

## 3. Alur Pengajuan Pull Request (PR) dan Code Review

Setelah pengembangan pada branch Anda selesai, ikuti tahapan berikut untuk menggabungkan kode ke branch `main`:

### A. Persiapan Sebelum Membuka PR
1. Pastikan seluruh fitur berjalan normal tanpa error PHP (`php -l <nama-file>`).
2. Pastikan kode mematuhi standar keamanan dan kualitas pada `code_review.md`:
   - Semua query database menggunakan **PDO Prepared Statements**.
   - Validasi input dan proteksi CSRF diterapkan di sisi backend.
   - Pemeriksaan sesi dan hak akses (RBAC) diterapkan di setiap controller.
   - Tampilan responsif (Bootstrap 5) dan mengikuti palet warna akademik FUAD.
3. Push branch Anda ke repositori remote:
   ```bash
   git push origin fitur/nama-fitur
   ```

### B. Pembuatan Pull Request (PR)
1. Buka repositori proyek dan klik **New Pull Request**.
2. Pilih branch sumber (`fitur/nama-fitur` atau `fix/nama-bug`) dengan target branch `main`.
3. Isi judul PR mengikuti format Conventional Commits (contoh: `feat: implementasi fitur manajemen pengguna admin`).
4. Sertakan deskripsi PR yang jelas mencakup:
   - Ringkasan perubahan yang dilakukan.
   - Daftar file utama yang ditambahkan atau dimodifikasi.
   - Langkah pengujian (*testing steps*) atau tangkapan layar (*screenshot*) untuk perubahan UI.

### C. Proses Code Review & Merge
1. Minimal **1 anggota tim** selain pembuat PR bertugas meninjau (*review*) kode.
2. Reviewer memeriksa keamanan (SQL Injection, XSS, CSRF, RBAC), kebenaran alur bisnis, serta konsistensi tampilan UI/UX.
3. Jika reviewer memberikan catatan perbaikan (*Request Changes*), pembuat PR melakukan perbaikan pada branch yang sama lalu melakukan `commit` dan `push` ulang.
4. Setelah seluruh komentar terselesaikan dan PR mendapat persetujuan (**Approved**), lakukan **Merge** ke branch `main` dan hapus branch fitur yang sudah tidak digunakan.

---

## 4. Pelaporan Masalah (Issue)

Jika Anda menemukan bug atau memiliki saran peningkatan fitur, silakan buat **Issue** baru dengan menyertakan:
- Deskripsi singkat masalah atau usulan fitur.
- Langkah-langkah untuk mereproduksi bug (*steps to reproduce*).
- Pesan error atau tangkapan layar jika tersedia.
