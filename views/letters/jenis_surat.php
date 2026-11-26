<?php
/**
 * Katalog Jenis Surat Akademik
 * Menampilkan daftar master jenis surat yang dapat diajukan oleh mahasiswa
 * Sistem Informasi Persuratan dan TTE FUAD UINSI Samarinda
 */

defined('APP_INIT') or die('Akses langsung ditolak');
require_once BASE_PATH . '/views/layouts/header.php';

// Pemetaan icon dan tema warna untuk setiap jenis surat
$iconMap = [
    'SKAK' => ['icon' => 'bi-mortarboard-fill', 'bg' => '#E7F0EC', 'color' => '#2E7465'],
    'SPP'  => ['icon' => 'bi-search-heart-fill', 'bg' => '#E8F4FD', 'color' => '#1070CA'],
    'SKM'  => ['icon' => 'bi-person-vcard-fill', 'bg' => '#FAF4E5', 'color' => '#D6B875'],
    'SPCA' => ['icon' => 'bi-pause-circle-fill', 'bg' => '#FDF0EE', 'color' => '#D13913'],
    'SKL'  => ['icon' => 'bi-award-fill', 'bg' => '#E7F6ED', 'color' => '#15B374'],
    'SPO'  => ['icon' => 'bi-building-fill-check', 'bg' => '#F1EEF9', 'color' => '#6A4FB6'],
];
?>

<!-- Header Banner -->
<div class="card-academic mb-4 p-4" style="background: linear-gradient(135deg, #173B35 0%, #2E7465 100%); color: #FFFFFF; border: none;">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <span class="badge bg-white text-dark-green fw-semibold px-3 py-1 mb-2 rounded-pill small">
                <i class="bi bi-collection-play-fill text-teal me-1"></i> Layanan Persuratan Terpadu
            </span>
            <h4 class="fw-bold text-white mb-1">Daftar Jenis Surat Akademik FUAD</h4>
            <p class="text-white-50 small mb-0">
                Pilih layanan persuratan yang Anda butuhkan, siapkan dokumen persyaratan, dan ajukan secara online.
            </p>
        </div>
        <div>
            <a href="index.php?page=riwayat" class="btn btn-outline-light btn-sm px-3 py-2 fw-medium">
                <i class="bi bi-clock-history me-1"></i> Lihat Riwayat Anda
            </a>
        </div>
    </div>
</div>

<!-- Notifikasi Flash Message -->
<?php if ($flashSuccess = getFlash('success')): ?>
    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 mb-4 shadow-sm" role="alert">
        <i class="bi bi-check-circle-fill fs-5"></i>
        <div><?= $flashSuccess ?></div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<?php if ($flashDanger = getFlash('danger')): ?>
    <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 mb-4 shadow-sm" role="alert">
        <i class="bi bi-exclamation-triangle-fill fs-5"></i>
        <div><?= $flashDanger ?></div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<!-- Grid Katalog Jenis Surat -->
<div class="row g-4">
    <?php foreach ($letterTypes as $type): 
        $meta = $iconMap[$type['code']] ?? ['icon' => 'bi-file-earmark-text-fill', 'bg' => '#E7F0EC', 'color' => '#2E7465'];
        $requirements = json_decode($type['requirements'] ?? '[]', true) ?: [];
    ?>
        <div class="col-md-6 col-xl-4">
            <div class="card-letter-type card-academic p-4 h-100 d-flex flex-column justify-content-between position-relative">
                <div>
                    <!-- Header Card: Icon & Kode -->
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="icon-wrapper" style="background-color: <?= $meta['bg'] ?>; color: <?= $meta['color'] ?>;">
                            <i class="bi <?= $meta['icon'] ?>"></i>
                        </div>
                        <span class="badge bg-light-green text-dark-green fw-bold px-2 py-1 rounded border">
                            <?= htmlspecialchars($type['code']) ?>
                        </span>
                    </div>

                    <!-- Judul & Deskripsi -->
                    <h5 class="fw-bold text-dark-green mb-2" style="font-size: 1.1rem; line-height: 1.35;">
                        <?= htmlspecialchars($type['name']) ?>
                    </h5>
                    <p class="text-muted small mb-3" style="line-height: 1.5; min-height: 60px;">
                        <?= htmlspecialchars($type['description']) ?>
                    </p>

                    <!-- Berkas Persyaratan -->
                    <div class="mb-4">
                        <div class="text-uppercase small fw-bold text-secondary mb-2" style="font-size: 0.7rem; letter-spacing: 0.5px;">
                            <i class="bi bi-paperclip me-1 text-teal"></i> Dokumen Persyaratan:
                        </div>
                        <ul class="list-unstyled mb-0 small">
                            <?php foreach ($requirements as $req): ?>
                                <li class="d-flex align-items-start gap-2 mb-1 text-muted">
                                    <i class="bi bi-check2 text-teal fw-bold" style="font-size: 0.95rem; margin-top: 1px;"></i>
                                    <span><?= htmlspecialchars($req) ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>

                <!-- Footer Card: Estimasi & Tombol Aksi -->
                <div class="pt-3 border-top mt-auto">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="small text-muted" style="font-size: 0.78rem;">
                            <i class="bi bi-clock me-1 text-gold"></i> Estimasi: <strong>1 - 2 Hari</strong>
                        </span>
                        <span class="small text-success fw-semibold" style="font-size: 0.78rem;">
                            <i class="bi bi-shield-check me-1"></i> TTE Dekanat
                        </span>
                    </div>
                    <a href="index.php?page=form-pengajuan&type_id=<?= (int)$type['id'] ?>" class="btn btn-primary-custom w-100 justify-content-center">
                        <i class="bi bi-pencil-square"></i> Ajukan Surat Ini
                    </a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<!-- Info Banner Bantuan -->
<div class="card-academic mt-4 p-3 px-4 bg-light-green border-0 d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
    <div class="d-flex align-items-center gap-3">
        <div class="text-teal fs-3">
            <i class="bi bi-info-circle-fill"></i>
        </div>
        <div>
            <div class="fw-semibold text-dark-green small">Butuh jenis surat lain atau mengalami kendala?</div>
            <div class="text-muted small">Silakan hubungi staf Subbag Layanan Akademik FUAD UINSI Samarinda di Gedung Pelayanan Terpadu.</div>
        </div>
    </div>
    <div>
        <a href="index.php?page=riwayat" class="btn btn-sm btn-outline-dark text-nowrap">
            Status Berkas Saya
        </a>
    </div>
</div>

<?php require_once BASE_PATH . '/views/layouts/footer.php'; ?>
