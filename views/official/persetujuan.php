<?php
/**
 * Dashboard Antrean Persetujuan & TTE (Fase 5: Fitur Pejabat)
 * Menampilkan berkas permohonan surat yang telah lolos verifikasi staf dan menunggu tanda tangan Dekanat
 * Sistem Informasi Persuratan dan TTE FUAD UINSI Samarinda
 */

defined('APP_INIT') or die('Akses langsung ditolak');
require_once BASE_PATH . '/views/layouts/header.php';
?>

<!-- Header Banner Dekanat -->
<div class="card-academic mb-4 p-4" style="background: linear-gradient(135deg, #173B35 0%, #2E7465 100%); color: #FFFFFF; border: none;">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <span class="badge bg-white text-dark-green fw-semibold px-3 py-1 mb-2 rounded-pill small">
                <i class="bi bi-pen-fill text-gold me-1"></i> Otorisasi & TTE Dekanat
            </span>
            <h4 class="fw-bold text-white mb-1">Antrean Persetujuan Surat Masuk</h4>
            <p class="text-white-50 small mb-0">
                Tinjau draf dokumen lembar A4 dan bubuhkan Tanda Tangan Elektronik (TTE) internal beserta QR Code verifikasi.
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="index.php?page=riwayat_persetujuan" class="btn btn-outline-light btn-sm px-3 py-2 fw-medium">
                <i class="bi bi-journal-check me-1"></i> Riwayat Ditandatangani (<?= $signedCount ?>)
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

<?php if ($flashInfo = getFlash('info')): ?>
    <div class="alert alert-info alert-dismissible fade show d-flex align-items-center gap-2 mb-4 shadow-sm" role="alert">
        <i class="bi bi-info-circle-fill fs-5"></i>
        <div><?= $flashInfo ?></div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<?php if ($flashDanger = getFlash('danger')): ?>
    <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 mb-4 shadow-sm" role="alert">
        <i class="bi bi-x-octagon-fill fs-5"></i>
        <div><?= $flashDanger ?></div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<!-- Bar Ringkasan Status -->
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card-academic stat-card">
            <div>
                <div class="stat-value text-warning-emphasis"><?= count($pendingRequests) ?></div>
                <div class="stat-label">Menunggu Tanda Tangan Dekanat</div>
            </div>
            <div class="stat-icon" style="background-color: #FFF8E6; color: #D9822B;">
                <i class="bi bi-pen-fill"></i>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card-academic stat-card">
            <div>
                <div class="stat-value text-success"><?= $signedCount ?></div>
                <div class="stat-label">Dokumen Telah Diterbitkan & Selesai</div>
            </div>
            <div class="stat-icon" style="background-color: #E7F6ED; color: #15B374;">
                <i class="bi bi-patch-check-fill"></i>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Daftar Antrean Surat -->
<div class="card-academic">
    <div class="p-3 px-4 border-bottom d-flex justify-content-between align-items-center">
        <div>
            <h6 class="fw-bold mb-0 text-dark-green">
                <i class="bi bi-file-earmark-check-fill text-teal me-2"></i>Daftar Berkas Terverifikasi Staf
            </h6>
            <span class="text-muted small">Silakan buka preview lembar A4 untuk memeriksa draf dan membubuhkan TTE</span>
        </div>
        <span class="badge bg-gold-light text-dark-green border border-warning px-3 py-1 small fw-bold">
            <?= count($pendingRequests) ?> Dokumen Dalam Antrean
        </span>
    </div>

    <div class="table-responsive">
        <table class="table-academic">
            <thead>
                <tr>
                    <th style="width: 130px;">No. Berkas</th>
                    <th>Mahasiswa (Pemohon)</th>
                    <th>Jenis Layanan Surat</th>
                    <th>Keperluan</th>
                    <th style="width: 160px;">Tanggal Pengajuan</th>
                    <th style="width: 170px;">Status</th>
                    <th style="width: 150px;" class="text-end">Aksi Otorisasi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($pendingRequests)): ?>
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-check2-circle fs-1 text-success opacity-75 d-block mb-2"></i>
                            <div class="fw-semibold">Tidak ada surat yang menunggu persetujuan saat ini.</div>
                            <div class="small text-muted">Seluruh berkas yang masuk telah selesai ditandatangani.</div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($pendingRequests as $req): ?>
                        <tr>
                            <td>
                                <span class="fw-bold text-dark-green">#REQ-<?= str_pad((string)$req['id'], 4, '0', STR_PAD_LEFT) ?></span>
                            </td>
                            <td>
                                <div class="fw-bold text-dark-green"><?= htmlspecialchars($req['nama_lengkap']) ?></div>
                                <div class="small text-muted">
                                    NIM: <strong><?= htmlspecialchars($req['nim_nip']) ?></strong> &bull; <?= htmlspecialchars($req['prodi'] ?: 'FUAD') ?>
                                </div>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark-green"><?= htmlspecialchars($req['letter_type_name']) ?></div>
                                <span class="badge bg-light-green text-dark-green border" style="font-size: 0.7rem; font-weight: 600;">
                                    <?= htmlspecialchars($req['letter_type_code']) ?>
                                </span>
                            </td>
                            <td>
                                <div class="text-truncate" style="max-width: 250px;" title="<?= htmlspecialchars($req['keperluan']) ?>">
                                    <?= htmlspecialchars($req['keperluan']) ?>
                                </div>
                            </td>
                            <td class="text-muted small">
                                <div><?= date('d M Y', strtotime($req['created_at'])) ?></div>
                                <div class="text-muted opacity-75" style="font-size: 0.72rem;"><?= date('H:i', strtotime($req['created_at'])) ?> WITA</div>
                            </td>
                            <td>
                                <span class="status-badge badge-proses">
                                    Menunggu Persetujuan
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="index.php?page=preview-dokumen&id=<?= $req['id'] ?>" 
                                   class="btn btn-sm btn-warning fw-bold text-dark py-1 px-3 d-inline-flex align-items-center gap-1 shadow-sm" 
                                   style="background-color: #D6B875; border-color: #D6B875;"
                                   title="Tinjau Draf Lembar A4 & Tandatangani">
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
