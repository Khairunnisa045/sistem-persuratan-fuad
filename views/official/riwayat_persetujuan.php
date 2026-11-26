<?php
/**
 * Riwayat Dokumen Yang Telah Disetujui & Ditandatangani (Fase 5: Fitur Pejabat)
 * Sistem Informasi Persuratan dan TTE FUAD UINSI Samarinda
 */

defined('APP_INIT') or die('Akses langsung ditolak');
require_once BASE_PATH . '/views/layouts/header.php';
?>

<!-- Header Banner -->
<div class="card-academic mb-4 p-4" style="background: linear-gradient(135deg, #173B35 0%, #2E7465 100%); color: #FFFFFF; border: none;">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <span class="badge bg-white text-dark-green fw-semibold px-3 py-1 mb-2 rounded-pill small">
                <i class="bi bi-journal-check text-teal me-1"></i> Arsip Digital Surat
            </span>
            <h4 class="fw-bold text-white mb-1">Riwayat Surat Telah Ditandatangani</h4>
            <p class="text-white-50 small mb-0">
                Daftar seluruh surat akademik yang telah selesai dibubuhi Tanda Tangan Elektronik Internal (TTE) & QR Code.
            </p>
        </div>
        <div>
            <a href="index.php?page=persetujuan" class="btn btn-warning fw-bold px-3 py-2 btn-sm text-dark shadow-sm" style="background-color: #D6B875; border-color: #D6B875;">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Antrean TTE
            </a>
        </div>
    </div>
</div>

<div class="card-academic">
    <div class="table-responsive">
        <table class="table-academic">
            <thead>
                <tr>
                    <th style="width: 140px;">No. Berkas</th>
                    <th>Nomor Surat Resmi</th>
                    <th>Mahasiswa (Pemohon)</th>
                    <th>Jenis Layanan Surat</th>
                    <th style="width: 170px;">Waktu Penandatanganan</th>
                    <th>Verifikasi QR Hash</th>
                    <th style="width: 130px;" class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($signedRequests)): ?>
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-folder-x fs-1 opacity-50 d-block mb-2"></i>
                            Belum ada riwayat dokumen yang ditandatangani.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($signedRequests as $item): ?>
                        <tr>
                            <td>
                                <span class="fw-bold text-dark-green">#REQ-<?= str_pad((string)$item['id'], 4, '0', STR_PAD_LEFT) ?></span>
                            </td>
                            <td>
                                <div class="fw-bold text-dark-green font-monospace small">
                                    <?= htmlspecialchars($item['reference_number'] ?: 'Belum Terbit') ?>
                                </div>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark-green"><?= htmlspecialchars($item['nama_lengkap']) ?></div>
                                <span class="small text-muted">NIM: <?= htmlspecialchars($item['nim_nip']) ?></span>
                            </td>
                            <td>
                                <div class="text-secondary small fw-medium"><?= htmlspecialchars($item['letter_type_name']) ?></div>
                                <span class="badge bg-light text-secondary border" style="font-size: 0.68rem;"><?= htmlspecialchars($item['letter_type_code']) ?></span>
                            </td>
                            <td class="text-muted small">
                                <div><?= date('d M Y', strtotime($item['signed_at'])) ?></div>
                                <div class="opacity-75" style="font-size: 0.72rem;"><?= date('H:i', strtotime($item['signed_at'])) ?> WITA</div>
                            </td>
                            <td>
                                <span class="badge bg-light-green text-dark-green font-monospace small border" title="<?= htmlspecialchars($item['qr_code_hash']) ?>">
                                    <i class="bi bi-qr-code text-teal me-1"></i> <?= substr($item['qr_code_hash'], 0, 12) ?>...
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="index.php?page=preview-dokumen&id=<?= $item['id'] ?>" class="btn btn-sm btn-primary-custom py-1 px-3">
                                    <i class="bi bi-file-earmark-text"></i> Buka A4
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
