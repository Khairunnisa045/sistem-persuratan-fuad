# PRD - Sistem Informasi Persuratan

## 1. Alur Utama Sistem
1. Pemohon login -> Pilih jenis surat -> Isi form (multi-step) -> Upload dokumen.
2. Staf periksa -> Jika kurang, kembalikan (Perlu Revisi). Jika oke, proses surat.
3. Staf teruskan ke Pejabat -> Pejabat buka preview (gaya lembar A4).
4. Pejabat setujui -> Klik "Tanda Tangani" (simulasi e-sign) -> Sistem generate QR Code.
5. Status jadi "Selesai". Pemohon bisa unduh dokumen final (PDF/HTML).

## 2. User Stories Utama
- US-01: Pemohon bisa mengajukan surat dengan formulir bertahap (multi-step).
- US-02: Staf bisa melihat tabel pengajuan dan memfilter berdasarkan status.
- US-03: Pejabat bisa melihat detail surat dengan layout 2 kolom (Info | Timeline Tracking).
- US-04: Admin bisa melihat Audit Log aktivitas sistem.

## 3. Acceptance Criteria UI/UX
- Menggunakan micro-interactions: Hover tombol, transisi sidebar, animasi loading, toast notification, modal konfirmasi.
- Tabel menggunakan padding yang nyaman dibaca.
- Badge status berwarna berbeda (Kuning: Menunggu, Merah: Revisi/Ditolak, Hijau: Selesai).
- Tracking surat menggunakan timeline vertikal.
- Preview dokumen berwujud lembar A4.