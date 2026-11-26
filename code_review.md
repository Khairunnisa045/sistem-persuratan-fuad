# Code Review Checklist - Sistem Persuratan

## 1. Keamanan (Security)
- [ ] Password di-hash menggunakan `password_hash()` PHP.
- [ ] Query database wajib menggunakan PDO Prepared Statements (mencegah SQL Injection).
- [ ] Validasi input (POST/GET) di backend (bukan hanya HTML required).
- [ ] Session authentication diterapkan di setiap halaman (kecuali login & verifikasi QR).
- [ ] Hak akses (RBAC) diperiksa di Controller (Pemohon tidak bisa akses halaman Admin).

## 2. Aturan Bisnis & Logika
- [ ] Alur status surat valid: Menunggu Pemeriksaan -> Diproses -> Menunggu Persetujuan -> Disetujui -> Selesai.
- [ ] Pejabat tidak bisa menyetujui jika staf belum meneruskan surat.
- [ ] QR Code yang di-generate memiliki hash unik yang tersimpan di database.
- [ ] File upload (PDF/JPG) dibatasi ukurannya dan divalidasi ekstensinya.

## 3. UI/UX (Sesuai PRD)
- [ ] Menggunakan palet warna: Dark Green (#173B35), Teal (#2E7465), Light Green (#E7F0EC), Background (#F7F8F6), Gold (#D6B875).
- [ ] Menggunakan font Inter.
- [ ] Layout responsif (Bootstrap 5).
- [ ] Tombol menggunakan micro-interactions (hover effect).
- [ ] Status badge berwarna: Merah (Ditolak/Revisi), Kuning (Menunggu), Hijau (Selesai).
- [ ] Tabel memiliki padding yang nyaman.
- [ ] Ada Modal konfirmasi untuk aksi kritis (Setujui, Hapus, Tanda Tangan).