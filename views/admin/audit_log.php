<?php
/**
 * Audit Log Aktivitas Sistem (Fase 6: Fitur Administrator)
 * Menampilkan catatan jejak digital seluruh aksi pengguna pada tabel activity_logs
 * Sistem Informasi Persuratan dan TTE FUAD UINSI Samarinda
 */

defined('APP_INIT') or die('Akses langsung ditolak');
require_once BASE_PATH . '/views/layouts/header.php';
?>

<!-- Header Banner Admin -->
<div class="card-academic mb-4 p-4" style="background: linear-gradient(135deg, #173B35 0%, #2E7465 100%); color: #FFFFFF; border: none;">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <span class="badge bg-white text-dark-green fw-semibold px-3 py-1 mb-2 rounded-pill small">
                <i class="bi bi-shield-shaded text-teal me-1"></i> Keamanan & Akuntabilitas
            </span>
            <h4 class="fw-bold text-white mb-1">Audit Trail Aktivitas Sistem</h4>
            <p class="text-white-50 small mb-0">
                Mencatat setiap aksi pengguna, otorisasi surat, permohonan, dan peristiwa keamanan secara transparan.
            </p>
        </div>
        <div>
            <span class="badge bg-gold-light text-dark-green border border-warning px-3 py-2 small fw-bold">
                <i class="bi bi-activity text-gold me-1"></i> <?= count($logs) ?> Entri Terakhir
            </span>
        </div>
    </div>
</div>

<!-- Filter & Search Bar -->
<div class="card-academic p-3 mb-4">
    <form action="index.php" method="GET" class="row g-2 align-items-center">
        <input type="hidden" name="page" value="audit_log">

        <div class="col-md-4">
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-light text-muted"><i class="bi bi-filter"></i></span>
                <select name="action_filter" class="form-select" onchange="this.form.submit()">
                    <option value="">-- Semua Kategori Aksi --</option>
                    <?php foreach ($actionTypes as $act): ?>
                        <option value="<?= htmlspecialchars($act) ?>" <?= ($actionFilter === $act) ? 'selected' : '' ?>>
                            <?= htmlspecialchars(strtoupper(str_replace('_', ' ', $act))) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="col-md-6">
            <div class="input-group input-group-sm">
                <input type="text" name="q" class="form-control" placeholder="Cari deskripsi, username, nama, IP..." value="<?= htmlspecialchars($search ?? '') ?>">
                <button type="submit" class="btn btn-primary-custom">
                    <i class="bi bi-search me-1"></i> Cari Log
                </button>
            </div>
        </div>

        <div class="col-md-2 text-md-end">
            <?php if (!empty($actionFilter) || !empty($search)): ?>
                <a href="index.php?page=audit_log" class="btn btn-sm btn-outline-secondary w-100">
                    <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                </a>
            <?php endif; ?>
        </div>
    </form>
</div>

<!-- Tabel Log Aktivitas -->
<div class="card-academic">
    <div class="table-responsive">
        <table class="table-academic">
            <thead>
                <tr>
                    <th style="width: 170px;">Waktu & Tanggal</th>
                    <th>Pengguna (User)</th>
                    <th>Tipe Aksi</th>
                    <th>Deskripsi Aktivitas</th>
                    <th style="width: 140px;">IP Address</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($logs)): ?>
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="bi bi-shield-x fs-1 opacity-50 d-block mb-2"></i>
                            Tidak ditemukan log aktivitas yang sesuai kriteria.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($logs as $log): 
                        $badgeAction = 'bg-secondary';
                        $act = $log['action'];
                        if (strpos($act, 'login') !== false) $badgeAction = 'bg-info text-dark';
                        elseif (strpos($act, 'sign') !== false) $badgeAction = 'bg-success';
                        elseif (strpos($act, 'create') !== false) $badgeAction = 'bg-primary';
                        elseif (strpos($act, 'revis') !== false) $badgeAction = 'bg-warning text-dark';
                        elseif (strpos($act, 'reject') !== false) $badgeAction = 'bg-danger';
                        elseif (strpos($act, 'user') !== false || strpos($act, 'password') !== false) $badgeAction = 'bg-dark';
                    ?>
                        <tr>
                            <td class="text-muted small">
                                <div class="fw-semibold text-dark-green"><?= date('d M Y', strtotime($log['created_at'])) ?></div>
                                <div class="opacity-75" style="font-size: 0.72rem;"><?= date('H:i:s', strtotime($log['created_at'])) ?> WITA</div>
                            </td>
                            <td>
                                <?php if (!empty($log['nama_lengkap'])): ?>
                                    <div class="fw-bold text-dark-green small"><?= htmlspecialchars($log['nama_lengkap']) ?></div>
                                    <span class="badge bg-light text-secondary border" style="font-size: 0.68rem;">
                                        @<?= htmlspecialchars($log['username']) ?> (<?= htmlspecialchars($log['role_display'] ?? 'User') ?>)
                                    </span>
                                <?php else: ?>
                                    <span class="text-muted small fst-italic">Tamu Publik (Anonim)</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge <?= $badgeAction ?> px-2 py-1 small fw-semibold" style="font-size: 0.72rem;">
                                    <?= htmlspecialchars(strtoupper(str_replace('_', ' ', $log['action']))) ?>
                                </span>
                            </td>
                            <td>
                                <div class="text-dark small" style="line-height: 1.45;">
                                    <?= htmlspecialchars($log['description']) ?>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-light text-muted border font-monospace small">
                                    <?= htmlspecialchars($log['ip_address'] ?? '127.0.0.1') ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once BASE_PATH . '/views/layouts/footer.php'; ?>
