<?php
/**
 * Dashboard Pejabat (Dekanat / Penyetuju Surat)
 * Sistem Informasi Persuratan dan TTE FUAD UINSI Samarinda
 */
require_once BASE_PATH . '/views/layouts/header.php';
?>

<!-- Welcome Banner Pejabat -->
<div class="card-academic mb-4 p-4" style="background: linear-gradient(135deg, #173B35 0%, #2E7465 100%); color: #FFFFFF; border: none;">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <span class="badge bg-white text-dark-green fw-semibold px-3 py-1 mb-2 rounded-pill small">
                <i class="bi bi-award-fill text-gold me-1"></i> Pimpinan Dekanat FUAD
            </span>
            <h4 class="fw-bold text-white mb-1">Selamat Datang, <?= htmlspecialchars($user['nama_lengkap']) ?></h4>
            <p class="text-white-50 small mb-0">
                NIP: <strong><?= htmlspecialchars($user['nim_nip']) ?></strong> &bull; Portal Otorisasi & Simulasi Tanda Tangan Elektronik Internal
            </p>
        </div>
        <div>
            <a href="index.php?page=persetujuan" class="btn btn-warning fw-bold px-3 py-2 shadow-sm d-inline-flex align-items-center gap-2" style="background-color: #D6B875; border-color: #D6B875; color: #173B35;">
                <i class="bi bi-pen-fill"></i> Tinjau & Tandatangani (<?= (int)$stats['menunggu_tte'] ?>)
            </a>
        </div>
    </div>
</div>

<!-- Card Statistik Pejabat -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-4">
        <div class="card-academic stat-card">
            <div>
                <div class="stat-value text-warning-emphasis"><?= (int)$stats['menunggu_tte'] ?></div>
                <div class="stat-label">Menunggu TTE Pejabat</div>
            </div>
            <div class="stat-icon" style="background-color: #FFF8E6; color: #D9822B;">
                <i class="bi bi-pen"></i>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-4">
        <div class="card-academic stat-card">
            <div>
                <div class="stat-value text-success"><?= (int)$stats['disetujui'] ?></div>
                <div class="stat-label">Dokumen Telah Ditandatangani</div>
            </div>
            <div class="stat-icon" style="background-color: #E7F6ED; color: #15B374;">
                <i class="bi bi-check-circle-fill"></i>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-4">
        <div class="card-academic stat-card">
            <div>
                <div class="stat-value"><?= (int)$stats['total_surat'] ?></div>
                <div class="stat-label">Total Seluruh Surat Fakultas</div>
            </div>
            <div class="stat-icon" style="background-color: #E7F0EC; color: #2E7465;">
                <i class="bi bi-archive-fill"></i>
            </div>
        </div>
    </div>
</div>

<!-- Daftar Dokumen Menunggu Tanda Tangan -->
<div class="card-academic">
    <div class="p-3 px-4 border-bottom d-flex justify-content-between align-items-center">
        <div>
            <h6 class="fw-bold mb-0 text-dark-green">
                <i class="bi bi-file-earmark-text-fill text-teal me-2"></i>Antrean Surat Menunggu Tanda Tangan Elektronik
            </h6>
            <span class="text-muted small">Surat telah lolos verifikasi berkas oleh Staf Akademik</span>
        </div>
        <a href="index.php?page=persetujuan" class="btn btn-sm btn-light-custom">
            Lihat Semua Antrean <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>

    <div class="table-responsive">
        <table class="table-academic">
            <thead>
                <tr>
                    <th>Nama Mahasiswa</th>
                    <th>Program Studi</th>
                    <th>Jenis Layanan Surat</th>
                    <th>Keperluan</th>
                    <th>Status</th>
                    <th class="text-end">Aksi Otorisasi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($pendingSignatures)): ?>
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-check2-circle fs-1 text-success opacity-75 d-block mb-2"></i>
                            Tidak ada surat yang sedang menunggu persetujuan atau tanda tangan saat ini.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($pendingSignatures as $item): ?>
                        <tr>
                            <td>
                                <div class="fw-bold text-dark-green"><?= htmlspecialchars($item['pemohon_nama']) ?></div>
                                <span class="small text-muted">NIM: <?= htmlspecialchars($item['nim_nip']) ?></span>
                            </td>
                            <td>
                                <span class="small text-secondary"><?= htmlspecialchars($item['prodi'] ?: 'FUAD') ?></span>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark-green"><?= htmlspecialchars($item['letter_type_name']) ?></div>
                            </td>
                            <td>
                                <div class="text-truncate" style="max-width: 200px;" title="<?= htmlspecialchars($item['keperluan']) ?>">
                                    <?= htmlspecialchars($item['keperluan']) ?>
                                </div>
                            </td>
                            <td>
                                <span class="status-badge badge-proses">
                                    Menunggu Persetujuan
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="index.php?page=preview-dokumen&id=<?= $item['id'] ?>" class="btn btn-sm btn-warning fw-bold text-dark py-1 px-3" style="font-size: 0.8rem; background-color: #D6B875; border-color: #D6B875;">
                                    <i class="bi bi-pen-fill"></i> Tinjau & TTE
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once BASE_PATH . '/views/layouts/footer.php'; ?>
