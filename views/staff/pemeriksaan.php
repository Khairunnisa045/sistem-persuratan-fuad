<?php
/**
 * Tabel Daftar Seluruh Pengajuan Surat (Fase 4: Fitur Staf Akademik)
 * Menampilkan antrean permohonan surat masuk dengan filter status & pencarian
 * Sistem Informasi Persuratan dan TTE FUAD UINSI Samarinda
 */

defined('APP_INIT') or die('Akses langsung ditolak');
require_once BASE_PATH . '/views/layouts/header.php';

$activeStatus = $statusFilter ?? '';
?>

<!-- Header Banner Staf -->
<div class="card-academic mb-4 p-4" style="background: linear-gradient(135deg, #173B35 0%, #2E7465 100%); color: #FFFFFF; border: none;">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <span class="badge bg-white text-dark-green fw-semibold px-3 py-1 mb-2 rounded-pill small">
                <i class="bi bi-inbox-fill text-teal me-1"></i> Antrean Surat Masuk
            </span>
            <h4 class="fw-bold text-white mb-1">Pemeriksaan Berkas Surat Mahasiswa</h4>
            <p class="text-white-50 small mb-0">
                Verifikasi keaslian dan kelengkapan dokumen persyaratan sebelum diteruskan ke Dekanat untuk TTE.
            </p>
        </div>
        <div>
            <span class="badge bg-gold-light text-dark-green px-3 py-2 rounded-3 border border-warning small fw-bold">
                <i class="bi bi-bell-fill text-gold me-1"></i> <?= (int)($countsByStatus['Menunggu Pemeriksaan'] ?? 0) ?> Menunggu Diperiksa
            </span>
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

<?php if ($flashWarning = getFlash('warning')): ?>
    <div class="alert alert-warning alert-dismissible fade show d-flex align-items-center gap-2 mb-4 shadow-sm" role="alert">
        <i class="bi bi-exclamation-triangle-fill fs-5"></i>
        <div><?= $flashWarning ?></div>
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

<!-- Filter & Search Bar -->
<div class="card-academic p-3 mb-4">
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
        <!-- Filter Tabs Status -->
        <div class="d-flex flex-wrap gap-2 align-items-center">
            <a href="index.php?page=pemeriksaan" 
               class="btn btn-sm <?= empty($activeStatus) ? 'btn-primary-custom' : 'btn-light-custom' ?>">
                Semua (<?= $totalAll ?>)
            </a>
            <a href="index.php?page=pemeriksaan&status=Menunggu+Pemeriksaan" 
               class="btn btn-sm <?= $activeStatus === 'Menunggu Pemeriksaan' ? 'btn-warning fw-bold text-dark' : 'btn-light-custom' ?>">
                Menunggu (<?= (int)($countsByStatus['Menunggu Pemeriksaan'] ?? 0) ?>)
            </a>
            <a href="index.php?page=pemeriksaan&status=Perlu+Revisi" 
               class="btn btn-sm <?= $activeStatus === 'Perlu Revisi' ? 'btn-danger' : 'btn-light-custom' ?>">
                Perlu Revisi (<?= (int)($countsByStatus['Perlu Revisi'] ?? 0) ?>)
            </a>
            <a href="index.php?page=pemeriksaan&status=Menunggu+Persetujuan" 
               class="btn btn-sm <?= $activeStatus === 'Menunggu Persetujuan' ? 'btn-primary-custom' : 'btn-light-custom' ?>">
                Antrean Dekanat (<?= (int)($countsByStatus['Menunggu Persetujuan'] ?? 0) ?>)
            </a>
            <a href="index.php?page=pemeriksaan&status=Selesai" 
               class="btn btn-sm <?= $activeStatus === 'Selesai' ? 'btn-success' : 'btn-light-custom' ?>">
                Selesai (<?= (int)($countsByStatus['Selesai'] ?? 0) ?>)
            </a>
            <a href="index.php?page=pemeriksaan&status=Ditolak" 
               class="btn btn-sm <?= $activeStatus === 'Ditolak' ? 'btn-secondary' : 'btn-light-custom' ?>">
                Ditolak (<?= (int)($countsByStatus['Ditolak'] ?? 0) ?>)
            </a>
        </div>

        <!-- Form Pencarian Cepat -->
        <form action="index.php" method="GET" class="d-flex gap-2">
            <input type="hidden" name="page" value="pemeriksaan">
            <?php if (!empty($activeStatus)): ?>
                <input type="hidden" name="status" value="<?= htmlspecialchars($activeStatus) ?>">
            <?php endif; ?>
            <div class="input-group input-group-sm">
                <input type="text" name="q" class="form-control" placeholder="Cari nama, NIM, berkas..." value="<?= htmlspecialchars($search ?? '') ?>" style="min-width: 200px;">
                <button type="submit" class="btn btn-primary-custom">
                    <i class="bi bi-search"></i>
                </button>
                <?php if (!empty($search)): ?>
                    <a href="index.php?page=pemeriksaan<?= !empty($activeStatus) ? '&status=' . urlencode($activeStatus) : '' ?>" class="btn btn-outline-secondary" title="Reset Pencarian">
                        <i class="bi bi-x-lg"></i>
                    </a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<!-- Tabel Daftar Seluruh Pengajuan -->
<div class="card-academic">
    <div class="table-responsive">
        <table class="table-academic">
            <thead>
                <tr>
                    <th style="width: 140px;">No. Berkas</th>
                    <th>Mahasiswa (Pemohon)</th>
                    <th>Layanan Surat</th>
                    <th>Keperluan</th>
                    <th style="width: 160px;">Tanggal Masuk</th>
                    <th style="width: 180px;">Status</th>
                    <th style="width: 140px;" class="text-end">Tindakan</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($requests)): ?>
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-1 d-block text-secondary opacity-50 mb-2"></i>
                            <div class="fw-semibold">Tidak ada data permohonan surat</div>
                            <div class="small text-muted">
                                <?= !empty($activeStatus) || !empty($search) ? 'Tidak ditemukan data dengan kriteria filter saat ini.' : 'Belum ada surat yang diajukan oleh mahasiswa.' ?>
                            </div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($requests as $req): 
                        $badgeClass = 'badge-menunggu';
                        if ($req['status'] === 'Sedang Diproses' || $req['status'] === 'Menunggu Persetujuan') $badgeClass = 'badge-proses';
                        elseif ($req['status'] === 'Selesai' || $req['status'] === 'Disetujui') $badgeClass = 'badge-selesai';
                        elseif ($req['status'] === 'Perlu Revisi') $badgeClass = 'badge-revisi';
                        elseif ($req['status'] === 'Ditolak') $badgeClass = 'badge-ditolak';

                        $isPending = ($req['status'] === 'Menunggu Pemeriksaan');
                    ?>
                        <tr class="<?= $isPending ? 'table-warning table-opacity-10' : '' ?>">
                            <td>
                                <span class="fw-bold text-dark-green">#REQ-<?= str_pad((string)$req['id'], 4, '0', STR_PAD_LEFT) ?></span>
                                <?php if (!empty($req['reference_number'])): ?>
                                    <div class="small text-muted font-monospace" style="font-size: 0.72rem;">
                                        <?= htmlspecialchars($req['reference_number']) ?>
                                    </div>
                                <?php endif; ?>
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
                                <div class="text-muted opacity-75" style="font-size: 0.75rem;"><?= date('H:i', strtotime($req['created_at'])) ?> WITA</div>
                            </td>
                            <td>
                                <span class="status-badge <?= $badgeClass ?>">
                                    <?= htmlspecialchars($req['status']) ?>
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="index.php?page=detail-pemeriksaan&id=<?= $req['id'] ?>" 
                                   class="btn btn-sm <?= $isPending ? 'btn-warning fw-bold text-dark' : 'btn-primary-custom' ?> py-1 px-3"
                                   title="Buka Lembar Pemeriksaan Berkas">
                                    <i class="bi <?= $isPending ? 'bi-search' : 'bi-eye' ?>"></i> Periksa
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
