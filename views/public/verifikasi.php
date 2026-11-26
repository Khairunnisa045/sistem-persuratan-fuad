<?php
/**
 * Halaman Publik Verifikasi Dokumen & QR Code (Fase 6)
 * Dapat diakses publik tanpa login untuk memvalidasi keaslian tanda tangan elektronik surat
 * Sistem Informasi Persuratan dan TTE FUAD UINSI Samarinda
 */

defined('APP_INIT') or die('Akses langsung ditolak');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Verifikasi Dokumen') ?> - FUAD UINSI Samarinda</title>

    <!-- Google Font: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Custom Theme Stylesheet -->
    <link href="assets/css/style.css" rel="stylesheet">

    <style>
        body {
            background-color: #F4F6F4;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .public-navbar {
            background-color: #173B35;
            padding: 1rem 0;
            border-bottom: 3px solid #D6B875;
            box-shadow: 0 4px 15px rgba(23, 59, 53, 0.15);
        }
        .verify-card {
            background: #FFFFFF;
            border-radius: 14px;
            box-shadow: 0 8px 30px rgba(23, 59, 53, 0.08);
            border: 1px solid #E2ECE6;
            overflow: hidden;
        }
        .verify-header-success {
            background: linear-gradient(135deg, #15B374 0%, #0F6E3B 100%);
            color: #FFFFFF;
            padding: 2.2rem 1.5rem;
            text-align: center;
        }
        .verify-header-failed {
            background: linear-gradient(135deg, #D13913 0%, #8C1D18 100%);
            color: #FFFFFF;
            padding: 2.2rem 1.5rem;
            text-align: center;
        }
        .verify-header-search {
            background: linear-gradient(135deg, #173B35 0%, #2E7465 100%);
            color: #FFFFFF;
            padding: 2.2rem 1.5rem;
            text-align: center;
        }
        .data-label {
            font-size: 0.8rem;
            color: #6C7A72;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 600;
        }
        .data-value {
            font-size: 0.95rem;
            color: #173B35;
            font-weight: 600;
        }
    </style>
</head>
<body>

    <!-- Public Top Navbar -->
    <nav class="public-navbar">
        <div class="container d-flex justify-content-between align-items-center">
            <a href="index.php?page=verifikasi" class="d-flex align-items-center gap-3 text-decoration-none">
                <div class="brand-icon-box" style="width: 38px; height: 38px; font-size: 1.1rem;">
                    <i class="bi bi-shield-check"></i>
                </div>
                <div>
                    <div class="fw-bold text-white fs-6 lh-1">VERIFIKASI DOKUMEN PUBLIK</div>
                    <span class="text-white-50" style="font-size: 0.72rem; letter-spacing: 0.5px;">FUAD UINSI SAMARINDA</span>
                </div>
            </a>
            <div>
                <?php if (isLoggedIn()): ?>
                    <a href="index.php?page=dashboard" class="btn btn-sm btn-outline-light px-3">
                        <i class="bi bi-speedometer2 me-1"></i> Kembali ke Dashboard
                    </a>
                <?php else: ?>
                    <a href="index.php?page=login" class="btn btn-sm btn-warning fw-bold px-3 text-dark" style="background-color: #D6B875; border-color: #D6B875;">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Login Sistem
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Main Content Container -->
    <div class="container my-5 flex-grow-1">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-xl-7">

                <!-- 1. KASUS: HASIL PENCARIAN VALID (ASLI / VALID) -->
                <?php if ($hasSearched && $isValid && $document): ?>
                    <div class="verify-card mb-4">
                        <div class="verify-header-success">
                            <div class="mx-auto mb-3" style="width: 72px; height: 72px; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 2.5rem;">
                                <i class="bi bi-patch-check-fill text-white"></i>
                            </div>
                            <h3 class="fw-bold mb-1">DOKUMEN ASLI & TERVERIFIKASI</h3>
                            <p class="mb-0 text-white-50 small">
                                Dokumen ini resmi dan sah diterbitkan oleh Fakultas Ushuluddin, Adab dan Dakwah UINSI Samarinda.
                            </p>
                        </div>

                        <div class="p-4 p-md-5">
                            <!-- Nomor Surat Besar -->
                            <div class="text-center p-3 mb-4 bg-light rounded-3 border">
                                <div class="data-label mb-1">Nomor Surat Resmi</div>
                                <div class="fs-5 fw-bold text-dark-green font-monospace">
                                    <?= htmlspecialchars($document['reference_number'] ?: 'Terdaftar di Basis Data') ?>
                                </div>
                            </div>

                            <!-- Grid Detail Dokumen -->
                            <div class="row g-3 mb-4">
                                <div class="col-sm-6">
                                    <div class="data-label">Jenis Layanan Surat</div>
                                    <div class="data-value"><?= htmlspecialchars($document['letter_type_name']) ?> (<?= htmlspecialchars($document['letter_type_code']) ?>)</div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="data-label">Nama Mahasiswa (Pemohon)</div>
                                    <div class="data-value"><?= htmlspecialchars($document['pemohon_nama']) ?></div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="data-label">NIM Mahasiswa</div>
                                    <div class="data-value"><?= htmlspecialchars($document['pemohon_nim']) ?></div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="data-label">Program Studi / Fakultas</div>
                                    <div class="data-value"><?= htmlspecialchars($document['pemohon_prodi'] ?: 'FUAD UINSI') ?></div>
                                </div>
                                <div class="col-12">
                                    <div class="data-label">Peruntukan / Keperluan Surat</div>
                                    <div class="data-value text-secondary"><?= htmlspecialchars($document['keperluan']) ?></div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="data-label">Pejabat Penandatangan</div>
                                    <div class="data-value text-dark-green">
                                        <i class="bi bi-pen-fill text-teal me-1"></i> <?= htmlspecialchars($document['signer_name']) ?>
                                    </div>
                                    <div class="small text-muted">NIP. <?= htmlspecialchars($document['signer_nip']) ?></div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="data-label">Waktu Penandatanganan (TTE)</div>
                                    <div class="data-value text-dark-green">
                                        <?= date('d F Y, H:i', strtotime($document['signed_at'])) ?> WITA
                                    </div>
                                    <div class="small text-muted">Lokasi: <?= htmlspecialchars($document['sign_location']) ?></div>
                                </div>
                            </div>

                            <!-- Hash Kriptografis SHA-256 -->
                            <div class="p-3 bg-light-green rounded border border-success-subtle mb-4">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="small fw-bold text-dark-green"><i class="bi bi-qr-code me-1"></i> QR Code SHA-256 Hash:</span>
                                    <span class="badge bg-success small">TTE Valid</span>
                                </div>
                                <div class="font-monospace small text-muted text-break" style="font-size: 0.75rem;">
                                    <?= htmlspecialchars($document['qr_code_hash']) ?>
                                </div>
                            </div>

                            <!-- Catatan Hukum & Integritas -->
                            <div class="alert alert-secondary small mb-4 py-2 px-3 text-muted" style="line-height: 1.4;">
                                <i class="bi bi-info-circle me-1"></i> <strong>Informasi Keabsahan:</strong> Verifikasi ini membuktikan bahwa surat di atas telah melalui alur pengajuan, pemeriksaan berkas, dan otorisasi pimpinan Dekanat pada Sistem Informasi Persuratan FUAD UINSI Samarinda.
                            </div>

                            <div class="text-center">
                                <a href="index.php?page=verifikasi" class="btn btn-outline-secondary btn-sm">
                                    <i class="bi bi-search me-1"></i> Verifikasi Dokumen Lain
                                </a>
                            </div>
                        </div>
                    </div>

                <!-- 2. KASUS: HASH TIDAK DITEMUKAN / DOKUMEN INVALID -->
                <?php elseif ($hasSearched && !$isValid): ?>
                    <div class="verify-card mb-4">
                        <div class="verify-header-failed">
                            <div class="mx-auto mb-3" style="width: 72px; height: 72px; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 2.5rem;">
                                <i class="bi bi-shield-x text-white"></i>
                            </div>
                            <h3 class="fw-bold mb-1">DOKUMEN TIDAK TERDAFTAR</h3>
                            <p class="mb-0 text-white-50 small">
                                Kode QR / Hash verifikasi tidak ditemukan dalam pangkalan data resmi fakultas.
                            </p>
                        </div>

                        <div class="p-4 p-md-5 text-center">
                            <div class="p-3 bg-light rounded text-danger font-monospace small mb-4 text-break">
                                Hash yang dicari: <strong><?= htmlspecialchars($cleanHash) ?></strong>
                            </div>

                            <p class="text-muted small mb-4" style="line-height: 1.6;">
                                Mohon pastikan kode hash yang Anda masukkan benar atau QR Code yang Anda pindai berasal langsung dari dokumen resmi yang diterbitkan oleh Bagian Akademik FUAD UINSI Samarinda. Dokumen yang belum ditandatangani atau telah dimodifikasi tidak dapat diverifikasi.
                            </p>

                            <!-- Form Input Ulang -->
                            <form action="index.php" method="GET" class="mb-4">
                                <input type="hidden" name="page" value="verifikasi">
                                <div class="input-group">
                                    <input type="text" name="hash" class="form-control" placeholder="Masukkan kode hash SHA-256 yang benar..." required>
                                    <button class="btn btn-primary-custom" type="submit">
                                        <i class="bi bi-search me-1"></i> Cari Ulang
                                    </button>
                                </div>
                            </form>

                            <a href="index.php?page=verifikasi" class="btn btn-outline-secondary btn-sm">
                                <i class="bi bi-arrow-left me-1"></i> Kembali ke Form Utama
                            </a>
                        </div>
                    </div>

                <!-- 3. KASUS: BELUM MENCARI (PORTAL INPUT HASH PUBLIK) -->
                <?php else: ?>
                    <div class="verify-card mb-4">
                        <div class="verify-header-search">
                            <div class="mx-auto mb-3" style="width: 72px; height: 72px; background: rgba(255,255,255,0.15); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 2.5rem;">
                                <i class="bi bi-qr-code-scan text-white"></i>
                            </div>
                            <h3 class="fw-bold mb-1">Pusat Verifikasi Dokumen Digital</h3>
                            <p class="mb-0 text-white-50 small">
                                Periksa keabsahan tanda tangan elektronik (TTE) dan keaslian surat akademik FUAD UINSI Samarinda.
                            </p>
                        </div>

                        <div class="p-4 p-md-5">
                            <form action="index.php" method="GET" class="mb-4">
                                <input type="hidden" name="page" value="verifikasi">
                                <label class="form-label fw-bold text-dark-green small mb-2">
                                    <i class="bi bi-key-fill text-teal me-1"></i> Masukkan Kode Hash SHA-256 Dokumen:
                                </label>
                                <div class="input-group mb-3">
                                    <input type="text" name="hash" class="form-control font-monospace small" 
                                           placeholder="Contoh: e3b0c44298fc1c149afbf4c8996fb92427ae41e4649b934ca495991b7852b855" required>
                                    <button class="btn btn-primary-custom px-4" type="submit">
                                        <i class="bi bi-shield-check me-1"></i> Verifikasi
                                    </button>
                                </div>
                                <div class="form-text small">
                                    Kode hash 64 karakter dapat Anda temukan pada teks di bawah QR Code lembar surat resmi.
                                </div>
                            </form>

                            <!-- Panduan Verifikasi -->
                            <div class="p-3 bg-light rounded small border">
                                <div class="fw-bold text-dark-green mb-2"><i class="bi bi-lightbulb text-gold me-1"></i> Cara Memverifikasi Dokumen:</div>
                                <ol class="ps-3 mb-0 text-muted small" style="line-height: 1.6;">
                                    <li>Pindai (Scan) QR Code yang tercantum pada lembar fisik/PDF surat menggunakan kamera smartphone.</li>
                                    <li>Browser Anda akan otomatis membuka halaman verifikasi keabsahan ini.</li>
                                    <li>Pastikan nomor surat, nama pemohon, dan nama Dekan yang tertera sesuai dengan isi fisik surat.</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>

    <!-- Public Footer -->
    <footer class="py-3 bg-white border-top text-center text-muted small mt-auto">
        <div class="container">
            &copy; <?= date('Y') ?> <strong>Bagian Akademik FUAD</strong> — UIN Sultan Aji Muhammad Idris Samarinda.
            <div class="small opacity-75 mt-1">Sistem Informasi Persuratan & Simulasi Tanda Tangan Elektronik Internal (TTE)</div>
        </div>
    </footer>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
