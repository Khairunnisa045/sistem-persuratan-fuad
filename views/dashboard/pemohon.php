<?php
/**
 * Dashboard Pemohon (Mahasiswa)
 * Sistem Informasi Persuratan dan TTE FUAD UINSI Samarinda
 */
require_once BASE_PATH . '/views/layouts/header.php';
?>

<!-- Welcome Banner -->
<div class="card-academic mb-4 p-4" style="background: linear-gradient(135deg, #173B35 0%, #2E7465 100%); color: #FFFFFF; border: none;">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <span class="badge bg-white text-dark-green fw-semibold px-3 py-1 mb-2 rounded-pill small">
                <i class="bi bi-mortarboard-fill text-teal me-1"></i> Portal Mahasiswa
            </span>
            <h4 class="fw-bold text-white mb-1">Selamat Datang, <?= htmlspecialchars($user['nama_lengkap']) ?>!</h4>
            <p class="text-white-50 small mb-0">
                NIM: <strong><?= htmlspecialchars($user['nim_nip']) ?></strong> &bull; Program Studi: <strong><?= htmlspecialchars($user['prodi'] ?: 'Fakultas Ushuluddin, Adab dan Dakwah') ?></strong>
            </p>
        </div>
        <div>
            <a href="index.php?page=form-pengajuan" class="btn btn-warning fw-bold px-3 py-2 shadow-sm d-inline-flex align-items-center gap-2" style="background-color: #D6B875; border-color: #D6B875; color: #173B35;">
                <i class="bi bi-plus-circle-fill"></i> Buat Pengajuan Baru
            </a>
        </div>
    </div>
</div>

<!-- Statistik Surat Pemohon -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card-academic stat-card">
            <div>
                <div class="stat-value"><?= (int)($stats['total'] ?? 0) ?></div>
                <div class="stat-label">Total Diajukan</div>
            </div>
            <div class="stat-icon" style="background-color: #E7F0EC; color: #2E7465;">
                <i class="bi bi-folder-check"></i>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card-academic stat-card">
            <div>
                <div class="stat-value text-warning-emphasis"><?= (int)($stats['menunggu'] ?? 0) ?></div>
                <div class="stat-label">Menunggu Pemeriksaan</div>
            </div>
            <div class="stat-icon" style="background-color: #FFF8E6; color: #D9822B;">
                <i class="bi bi-hourglass-split"></i>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card-academic stat-card">
            <div>
                <div class="stat-value text-info"><?= (int)($stats['diproses'] ?? 0) ?></div>
                <div class="stat-label">Sedang Diproses</div>
            </div>
            <div class="stat-icon" style="background-color: #E8F4FD; color: #1070CA;">
                <i class="bi bi-arrow-repeat"></i>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card-academic stat-card">
            <div>
                <div class="stat-value text-success"><?= (int)($stats['selesai'] ?? 0) ?></div>
                <div class="stat-label">Surat Selesai</div>
            </div>
            <div class="stat-icon" style="background-color: #E7F6ED; color: #15B374;">
                <i class="bi bi-patch-check-fill"></i>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Pengajuan Terbaru Mahasiswa -->
<div class="card-academic">
    <div class="p-3 px-4 border-bottom d-flex justify-content-between align-items-center">
        <div>
            <h6 class="fw-bold mb-0 text-dark-green">
                <i class="bi bi-clock-history text-teal me-2"></i>Status Pengajuan Surat Anda
            </h6>
            <span class="text-muted small">Pantau perkembangan status verifikasi dan penerbitan surat</span>
        </div>
        <a href="index.php?page=riwayat" class="btn btn-sm btn-light-custom">
            Lihat Semua Riwayat <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>

    <div class="table-responsive">
        <table class="table-academic">
            <thead>
                <tr>
                    <th>ID / No. Berkas</th>
                    <th>Jenis Layanan Surat</th>
                    <th>Keperluan</th>
                    <th>Tanggal Diajukan</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($recentRequests)): ?>
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-1 d-block text-secondary opacity-50 mb-2"></i>
                            Belum ada pengajuan surat yang dibuat. Klik tombol <strong>"Buat Pengajuan Baru"</strong> untuk memulai.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($recentRequests as $req): 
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
                                    <div class="small text-muted" style="font-size: 0.75rem;"><?= htmlspecialchars($req['reference_number']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark-green"><?= htmlspecialchars($req['letter_type_name']) ?></div>
                                <span class="badge bg-light text-secondary border" style="font-size: 0.7rem;"><?= htmlspecialchars($req['letter_type_code']) ?></span>
                            </td>
                            <td>
                                <div class="text-truncate" style="max-width: 250px;" title="<?= htmlspecialchars($req['keperluan']) ?>">
                                    <?= htmlspecialchars($req['keperluan']) ?>
                                </div>
                            </td>
                            <td class="text-muted small">
                                <?= date('d M Y, H:i', strtotime($req['created_at'])) ?> WITA
                            </td>
                            <td>
                                <span class="status-badge <?= $badgeClass ?>">
                                    <?= htmlspecialchars($req['status']) ?>
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="index.php?page=tracking&id=<?= $req['id'] ?>" class="btn btn-sm btn-primary-custom py-1 px-3" title="Detail & Tracking">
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
