<?php
/**
 * Halaman Riwayat Pengajuan Surat Mahasiswa
 * Menampilkan daftar seluruh surat yang diajukan beserta status terbarunya
 * Sistem Informasi Persuratan dan TTE FUAD UINSI Samarinda
 */

defined('APP_INIT') or die('Akses langsung ditolak');
require_once BASE_PATH . '/views/layouts/header.php';

$currentStatus = $_GET['status'] ?? '';
?>

<!-- Header Banner -->
<div class="card-academic mb-4 p-4" style="background: linear-gradient(135deg, #173B35 0%, #2E7465 100%); color: #FFFFFF; border: none;">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <span class="badge bg-white text-dark-green fw-semibold px-3 py-1 mb-2 rounded-pill small">
                <i class="bi bi-clock-history text-teal me-1"></i> Riwayat & Tracking
            </span>
            <h4 class="fw-bold text-white mb-1">Daftar Pengajuan Surat Anda</h4>
            <p class="text-white-50 small mb-0">
                Pantau proses verifikasi dokumen dan status penerbitan tanda tangan elektronik (TTE) secara real-time.
            </p>
        </div>
        <div>
            <a href="index.php?page=form-pengajuan" class="btn btn-warning fw-bold px-3 py-2 shadow-sm d-inline-flex align-items-center gap-2" style="background-color: #D6B875; border-color: #D6B875; color: #173B35;">
                <i class="bi bi-plus-circle-fill"></i> Ajukan Surat Baru
            </a>
        </div>
    </div>
</div>

<!-- Flash Notifications -->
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

<!-- Filter Status Bar -->
<div class="card-academic p-3 mb-4">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div class="d-flex flex-wrap gap-2">
            <a href="index.php?page=riwayat" class="btn btn-sm <?= empty($currentStatus) ? 'btn-primary-custom' : 'btn-light-custom' ?>">
                Semua Status
            </a>
            <a href="index.php?page=riwayat&status=Menunggu+Pemeriksaan" class="btn btn-sm <?= $currentStatus === 'Menunggu Pemeriksaan' ? 'btn-primary-custom' : 'btn-light-custom' ?>">
                Menunggu
            </a>
            <a href="index.php?page=riwayat&status=Sedang+Diproses" class="btn btn-sm <?= $currentStatus === 'Sedang Diproses' ? 'btn-primary-custom' : 'btn-light-custom' ?>">
                Diproses
            </a>
            <a href="index.php?page=riwayat&status=Perlu+Revisi" class="btn btn-sm <?= $currentStatus === 'Perlu Revisi' ? 'btn-danger' : 'btn-light-custom' ?>">
                Perlu Revisi
            </a>
            <a href="index.php?page=riwayat&status=Selesai" class="btn btn-sm <?= $currentStatus === 'Selesai' ? 'btn-success' : 'btn-light-custom' ?>">
                Selesai
            </a>
        </div>
        <div class="small text-muted">
            Total: <strong><?= count($requests) ?></strong> Pengajuan
        </div>
    </div>
</div>

<!-- Tabel Daftar Pengajuan Surat -->
<div class="card-academic">
    <div class="table-responsive">
        <table class="table-academic">
            <thead>
                <tr>
                    <th style="width: 140px;">No. Berkas</th>
                    <th>Jenis Layanan Surat</th>
                    <th>Keperluan</th>
                    <th style="width: 170px;">Tanggal Pengajuan</th>
                    <th style="width: 180px;">Status</th>
                    <th style="width: 130px;" class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($requests)): ?>
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-1 d-block text-secondary opacity-50 mb-2"></i>
                            <div class="fw-semibold">Belum ada riwayat pengajuan surat</div>
                            <div class="small text-muted mb-3">Silakan ajukan surat permohonan akademik pertama Anda.</div>
                            <a href="index.php?page=form-pengajuan" class="btn btn-primary-custom btn-sm">
                                <i class="bi bi-plus-circle me-1"></i> Ajukan Sekarang
                            </a>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($requests as $req): 
                        $badgeClass = 'badge-menunggu';
                        if ($req['status'] === 'Sedang Diproses' || $req['status'] === 'Menunggu Persetujuan') $badgeClass = 'badge-proses';
                        elseif ($req['status'] === 'Selesai' || $req['status'] === 'Disetujui') $badgeClass = 'badge-selesai';
                        elseif ($req['status'] === 'Perlu Revisi') $badgeClass = 'badge-revisi';
                        elseif ($req['status'] === 'Ditolak') $badgeClass = 'badge-ditolak';
                    ?>
                        <tr>
                            <td>
                                <span class="fw-bold text-dark-green">#REQ-<?= str_pad((string)$req['id'], 4, '0', STR_PAD_LEFT) ?></span>
                                <?php if (!empty($req['reference_number'])): ?>
                                    <div class="small text-muted" style="font-size: 0.72rem;"><?= htmlspecialchars($req['reference_number']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark-green"><?= htmlspecialchars($req['letter_type_name']) ?></div>
                                <span class="badge bg-light text-secondary border" style="font-size: 0.7rem;"><?= htmlspecialchars($req['letter_type_code']) ?></span>
                            </td>
                            <td>
                                <div class="text-truncate" style="max-width: 280px;" title="<?= htmlspecialchars($req['keperluan']) ?>">
                                    <?= htmlspecialchars($req['keperluan']) ?>
                                </div>
                            </td>
                            <td class="text-muted small">
                                <div><?= date('d M Y', strtotime($req['created_at'])) ?></div>
                                <div class="text-muted opacity-75" style="font-size: 0.75rem;"><?= date('H:i', strtotime($req['created_at'])) ?> WITA</div>
                            </td>
                            <td>
                                <span class="status-badge <?= $badgeClass ?>">
                                    <?= htmlspecialchars($req['status']) ?>
                                </span>
                                <?php if ($req['status'] === 'Perlu Revisi'): ?>
                                    <div class="small text-danger mt-1" style="font-size: 0.75rem;">
                                        <i class="bi bi-exclamation-circle me-1"></i> Perlu perbaikan
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <a href="index.php?page=tracking&id=<?= $req['id'] ?>" class="btn btn-sm btn-primary-custom py-1 px-3" title="Lacak & Detail">
                                    <i class="bi bi-geo-alt-fill"></i> Lacak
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
