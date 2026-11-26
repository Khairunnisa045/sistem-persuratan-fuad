<?php
/**
 * Dashboard Administrator
 * Sistem Informasi Persuratan dan TTE FUAD UINSI Samarinda
 */
require_once BASE_PATH . '/views/layouts/header.php';
?>

<!-- Welcome Banner Admin -->
<div class="card-academic mb-4 p-4" style="background: linear-gradient(135deg, #173B35 0%, #2E7465 100%); color: #FFFFFF; border: none;">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <span class="badge bg-white text-dark-green fw-semibold px-3 py-1 mb-2 rounded-pill small">
                <i class="bi bi-shield-lock-fill text-teal me-1"></i> Panel Administrator
            </span>
            <h4 class="fw-bold text-white mb-1">Selamat Datang, <?= htmlspecialchars($user['nama_lengkap']) ?></h4>
            <p class="text-white-50 small mb-0">
                Pusat Kontrol Sistem Informasi Persuratan dan TTE FUAD UINSI Samarinda
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="index.php?page=users" class="btn btn-outline-light btn-sm px-3 py-2 fw-medium">
                <i class="bi bi-people me-1"></i> Kelola User
            </a>
            <a href="index.php?page=audit_log" class="btn btn-warning btn-sm px-3 py-2 fw-bold" style="background-color: #D6B875; border-color: #D6B875; color: #173B35;">
                <i class="bi bi-shield-shaded me-1"></i> Audit Trail
            </a>
        </div>
    </div>
</div>

<!-- Card Statistik Admin -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card-academic stat-card">
            <div>
                <div class="stat-value"><?= (int)$stats['users'] ?></div>
                <div class="stat-label">Total Pengguna Terdaftar</div>
            </div>
            <div class="stat-icon" style="background-color: #E7F0EC; color: #2E7465;">
                <i class="bi bi-people-fill"></i>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card-academic stat-card">
            <div>
                <div class="stat-value"><?= (int)$stats['letter_types'] ?></div>
                <div class="stat-label">Jenis Layanan Surat</div>
            </div>
            <div class="stat-icon" style="background-color: #FFF8E6; color: #D9822B;">
                <i class="bi bi-folder-fill"></i>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card-academic stat-card">
            <div>
                <div class="stat-value text-info"><?= (int)$stats['requests'] ?></div>
                <div class="stat-label">Total Transaksi Surat</div>
            </div>
            <div class="stat-icon" style="background-color: #E8F4FD; color: #1070CA;">
                <i class="bi bi-file-earmark-arrow-up-fill"></i>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card-academic stat-card">
            <div>
                <div class="stat-value text-success"><?= (int)$stats['logs'] ?></div>
                <div class="stat-label">Log Aktivitas Sistem</div>
            </div>
            <div class="stat-icon" style="background-color: #E7F6ED; color: #15B374;">
                <i class="bi bi-shield-check"></i>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Log Aktivitas Terbaru -->
<div class="card-academic">
    <div class="p-3 px-4 border-bottom d-flex justify-content-between align-items-center">
        <div>
            <h6 class="fw-bold mb-0 text-dark-green">
                <i class="bi bi-shield-check text-teal me-2"></i>Audit Log Aktivitas Terkini
            </h6>
            <span class="text-muted small">Catatan keamanan transaksi dan aktivitas pengguna</span>
        </div>
        <a href="index.php?page=audit_log" class="btn btn-sm btn-light-custom">
            Lihat Semua Log <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>

    <div class="table-responsive">
        <table class="table-academic">
            <thead>
                <tr>
                    <th>Waktu (WITA)</th>
                    <th>Pengguna</th>
                    <th>Aksi</th>
                    <th>Keterangan / Deskripsi</th>
                    <th>IP Address</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($recentLogs)): ?>
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">Belum ada catatan aktivitas.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($recentLogs as $log): ?>
                        <tr>
                            <td class="text-muted small text-nowrap">
                                <?= date('d M Y, H:i:s', strtotime($log['created_at'])) ?>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark-green"><?= htmlspecialchars($log['nama_lengkap'] ?? 'System / Anonymous') ?></div>
                                <span class="small text-muted"><?= htmlspecialchars($log['username'] ?? '-') ?></span>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark-green border px-2 py-1" style="font-size: 0.72rem; font-family: monospace;">
                                    <?= htmlspecialchars($log['action']) ?>
                                </span>
                            </td>
                            <td>
                                <div class="text-truncate" style="max-width: 320px;" title="<?= htmlspecialchars($log['description']) ?>">
                                    <?= htmlspecialchars($log['description']) ?>
                                </div>
                            </td>
                            <td class="text-muted small">
                                <code><?= htmlspecialchars($log['ip_address'] ?? '127.0.0.1') ?></code>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once BASE_PATH . '/views/layouts/footer.php'; ?>
