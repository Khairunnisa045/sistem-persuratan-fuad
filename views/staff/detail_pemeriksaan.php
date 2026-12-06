<?php
/**
 * Halaman Pemeriksaan Detail Surat & Berkas (Fase 4: Fitur Staf Akademik)
 * Layout 2 Kolom:
 * - Kolom Kiri: Informasi Mahasiswa, Detail Permohonan & Dokumen Lampiran yang Diunggah
 * - Kolom Kanan: Form Tindakan Staf dengan 3 Aksi Kritis & Modal Konfirmasi
 * 
 * Sistem Informasi Persuratan dan TTE FUAD UINSI Samarinda
 */

defined('APP_INIT') or die('Akses langsung ditolak');
require_once BASE_PATH . '/views/layouts/header.php';

$formData = json_decode($request['form_data'] ?? '{}', true) ?: [];
$status = $request['status'];

// Badge status
$badgeClass = 'badge-menunggu';
if ($status === 'Sedang Diproses' || $status === 'Menunggu Persetujuan') $badgeClass = 'badge-proses';
elseif ($status === 'Selesai' || $status === 'Disetujui') $badgeClass = 'badge-selesai';
elseif ($status === 'Perlu Revisi') $badgeClass = 'badge-revisi';
elseif ($status === 'Ditolak') $badgeClass = 'badge-ditolak';
?>

<!-- Header Banner -->
<div class="card-academic mb-4 p-4" style="background: linear-gradient(135deg, #173B35 0%, #2E7465 100%); color: #FFFFFF; border: none;">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <div class="d-flex align-items-center gap-2 mb-2">
                <span class="badge bg-white text-dark-green fw-semibold px-3 py-1 rounded-pill small">
                    <i class="bi bi-search text-teal me-1"></i> Lembar Pemeriksaan Berkas
                </span>
                <span class="badge bg-gold text-dark-green fw-bold px-3 py-1 rounded-pill small" style="background-color: #D6B875;">
                    #REQ-<?= str_pad((string)$request['id'], 4, '0', STR_PAD_LEFT) ?>
                </span>
            </div>
            <h4 class="fw-bold text-white mb-1"><?= htmlspecialchars($request['letter_type_name']) ?></h4>
            <p class="text-white-50 small mb-0">
                Pemohon: <strong><?= htmlspecialchars($request['nama_lengkap']) ?></strong> (NIM: <?= htmlspecialchars($request['nim_nip']) ?>) &bull; Diajukan: <?= date('d M Y, H:i', strtotime($request['created_at'])) ?> WITA
            </p>
        
            <br><a href="https://wa.me/6281234567890" target="_blank" class="btn btn-success btn-sm mt-2">Hubungi via WA</a>

        </div>
        <div class="d-flex gap-2">
            <a href="index.php?page=pemeriksaan" class="btn btn-outline-light btn-sm px-3 py-2 fw-medium">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Antrean
            </a>
            <a href="index.php?page=tracking&id=<?= $request['id'] ?>" target="_blank" class="btn btn-sm btn-light-custom text-dark-green fw-semibold px-3 py-2" title="Lihat Tampilan Mahasiswa">
                <i class="bi bi-eye me-1"></i> Lihat Live Tracking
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

<!-- Layout 2 Kolom (Sesuai Instruksi User & PRD) -->
<div class="row g-4">
    <!-- ========================================================================= -->
    <!-- KOLOM KIRI: DETAIL MAHASISWA, PERMOHONAN & BERKAS PERSYARATAN -->
    <!-- ========================================================================= -->
    <div class="col-lg-7">
        <!-- 1. Data Pemohon (Mahasiswa) -->
        <div class="card-academic p-4 mb-4">
            <h6 class="fw-bold text-dark-green mb-3 border-bottom pb-2">
                <i class="bi bi-person-lines-fill text-teal me-2"></i>Data Mahasiswa Pemohon
            </h6>
            <div class="row g-3">
                <div class="col-sm-6">
                    <label class="small text-muted mb-0">Nama Lengkap</label>
                    <div class="fw-bold text-dark-green"><?= htmlspecialchars($request['nama_lengkap']) ?></div>
                </div>
                <div class="col-sm-6">
                    <label class="small text-muted mb-0">NIM</label>
                    <div class="fw-bold text-dark-green"><?= htmlspecialchars($request['nim_nip']) ?></div>
                </div>
                <div class="col-sm-6">
                    <label class="small text-muted mb-0">Program Studi</label>
                    <div class="fw-semibold text-secondary"><?= htmlspecialchars($request['prodi'] ?: 'FUAD UINSI') ?></div>
                </div>
                <div class="col-sm-6">
                    <label class="small text-muted mb-0">Email Mahasiswa</label>
                    <div class="text-secondary"><?= htmlspecialchars($request['email'] ?: '-') ?></div>
                </div>
            </div>
        </div>

        <!-- 2. Rincian Surat & Form Data Spesifik -->
        <div class="card-academic p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-3">
                <h6 class="fw-bold text-dark-green mb-0">
                    <i class="bi bi-file-earmark-text text-teal me-2"></i>Rincian Isian Formulir
                </h6>
                <span class="badge bg-light-green text-dark-green border fw-bold">
                    <?= htmlspecialchars($request['letter_type_code']) ?>
                </span>
            </div>

            <div class="mb-3">
                <label class="small text-muted mb-0">Keperluan Surat:</label>
                <div class="p-2 bg-light rounded text-dark fw-medium small">
                    <?= htmlspecialchars($request['keperluan']) ?>
                </div>
            </div>

            <!-- Tabel Form Data Dinamis -->
            <div class="small">
                <div class="fw-semibold text-dark-green mb-2">Data Tambahan Formulir:</div>
                <table class="table table-sm table-bordered table-striped mb-0">
                    <tbody>
                        <?php if (empty($formData)): ?>
                            <tr>
                                <td colspan="2" class="text-muted text-center py-2">Tidak ada data tambahan.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($formData as $k => $v): ?>
                                <tr>
                                    <td class="text-muted text-capitalize bg-light" style="width: 40%; font-weight: 500;">
                                        <?= str_replace('_', ' ', htmlspecialchars($k)) ?>
                                    </td>
                                    <td class="fw-semibold text-dark-green">
                                        <?= htmlspecialchars((string)$v) ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- 3. Berkas Persyaratan yang Diunggah Mahasiswa -->
        <div class="card-academic p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-3">
                <h6 class="fw-bold text-dark-green mb-0">
                    <i class="bi bi-paperclip text-teal me-2"></i>Berkas Persyaratan yang Diunggah
                </h6>
                <span class="badge bg-light text-secondary border small">
                    <?= count($documents) ?> Dokumen Terlampir
                </span>
            </div>

            <?php if (empty($documents)): ?>
                <div class="text-muted small py-4 text-center">
                    <i class="bi bi-exclamation-circle fs-3 text-warning d-block mb-2"></i>
                    Belum ada berkas persyaratan yang tersimpan untuk permohonan ini.
                </div>
            <?php else: ?>
                <div class="list-group list-group-flush">
                    <?php foreach ($documents as $idx => $doc): 
                        $sizeKb = round($doc['file_size'] / 1024, 1);
                        $isPdf = strpos($doc['file_type'], 'pdf') !== false;
                    ?>
                        <div class="list-group-item px-0 py-3 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                            <div class="d-flex align-items-center gap-3 overflow-hidden">
                                <div class="fs-2 <?= $isPdf ? 'text-danger' : 'text-primary' ?>">
                                    <i class="bi <?= $isPdf ? 'bi-file-earmark-pdf-fill' : 'bi-file-earmark-image-fill' ?>"></i>
                                </div>
                                <div class="overflow-hidden">
                                    <div class="fw-bold text-dark-green small mb-1">
                                        <?= $idx + 1 ?>. <?= htmlspecialchars($doc['document_name']) ?>
                                    </div>
                                    <div class="text-muted small" style="font-size: 0.75rem;">
                                        File: <span class="font-monospace text-truncate"><?= htmlspecialchars(basename($doc['file_path'])) ?></span> &bull; <?= $sizeKb ?> KB &bull; <?= htmlspecialchars($doc['file_type']) ?>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex gap-2">
                                <a href="<?= htmlspecialchars($doc['file_path']) ?>" target="_blank" class="btn btn-sm btn-primary-custom text-nowrap py-1 px-3">
                                    <i class="bi bi-box-arrow-up-right me-1"></i> Buka / Periksa
                                </a>
                                <a href="<?= htmlspecialchars($doc['file_path']) ?>" download class="btn btn-sm btn-outline-secondary text-nowrap py-1 px-2" title="Unduh Berkas Fisik">
                                    <i class="bi bi-download"></i>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- 4. Riwayat Tindakan / Catatan Terdahulu -->
        <?php if (!empty($approvals)): ?>
            <div class="card-academic p-4">
                <h6 class="fw-bold text-dark-green mb-3 border-bottom pb-2">
                    <i class="bi bi-clock-history text-teal me-2"></i>Catatan Pemeriksaan Terdahulu
                </h6>
                <div class="list-group list-group-flush">
                    <?php foreach ($approvals as $app): 
                        $badgeAct = 'bg-secondary';
                        $lblAct = $app['action'];
                        if ($app['action'] === 'revision_requested') { $badgeAct = 'bg-danger'; $lblAct = 'Minta Revisi'; }
                        elseif ($app['action'] === 'rejected') { $badgeAct = 'bg-dark'; $lblAct = 'Ditolak'; }
                        elseif ($app['action'] === 'forwarded_to_official') { $badgeAct = 'bg-teal'; $lblAct = 'Diteruskan ke Dekanat'; }
                        elseif ($app['action'] === 'approved_by_official') { $badgeAct = 'bg-success'; $lblAct = 'Disetujui Dekanat'; }
                    ?>
                        <div class="list-group-item px-0 py-2">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <div>
                                    <span class="badge <?= $badgeAct ?> me-1 small"><?= $lblAct ?></span>
                                    <strong class="small text-dark-green"><?= htmlspecialchars($app['staff_name'] ?? $app['official_name'] ?? 'Petugas') ?></strong>
                                </div>
                                <span class="text-muted" style="font-size: 0.72rem;"><?= date('d/m/Y H:i', strtotime($app['created_at'])) ?> WITA</span>
                            </div>
                            <div class="p-2 bg-light rounded text-secondary small">
                                <?= htmlspecialchars($app['notes'] ?: 'Tidak ada catatan tertulis.') ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- ========================================================================= -->
    <!-- KOLOM KANAN: FORM TINDAKAN STAF DENGAN 3 AKSI KRITIS & MODAL KONFIRMASI -->
    <!-- ========================================================================= -->
    <div class="col-lg-5">
        <div class="card-academic p-4 sticky-top" style="top: 90px; z-index: 1010;">
            <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-3">
                <h5 class="fw-bold text-dark-green mb-0">
                    <i class="bi bi-pencil-square text-teal me-2"></i>Tindakan Pemeriksaan
                </h5>
                <span class="status-badge <?= $badgeClass ?>">
                    <?= htmlspecialchars($status) ?>
                </span>
            </div>

            <!-- Form Utama Tindakan Staf -->
            <form id="formTindakanStaf" action="index.php?page=detail-pemeriksaan" method="POST">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                <input type="hidden" name="request_id" value="<?= (int)$request['id'] ?>">
                <input type="hidden" name="tindakan" id="inputTindakan" value="">

                <!-- Input Textarea Catatan -->
                <div class="mb-4">
                    <label for="catatanStaf" class="form-label fw-bold text-dark-green small mb-1">
                        Catatan Pemeriksaan / Alasan:
                    </label>
                    <textarea class="form-control" id="catatanStaf" name="catatan" rows="4" 
                              placeholder="Tuliskan catatan pemeriksaan berkas, bagian yang perlu direvisi, atau alasan penolakan..."><?= htmlspecialchars($request['rejection_notes'] ?? '') ?></textarea>
                    <div class="form-text small" style="line-height: 1.4;">
                        <span class="text-danger">* Wajib diisi</span> jika Anda memilih <strong>Minta Revisi</strong> atau <strong>Tolak</strong>.
                    </div>
                </div>

                <!-- 3 Tombol Aksi Kritis Staf -->
                <div class="d-grid gap-3">
                    <!-- Aksi 1: Setujui & Teruskan ke Dekanat -->
                    <button type="button" class="btn btn-success fw-bold py-2 d-flex align-items-center justify-content-center gap-2" 
                            onclick="triggerModalAction('setujui_teruskan')">
                        <i class="bi bi-check-circle-fill"></i> Setujui & Teruskan ke Dekanat
                    </button>

                    <!-- Aksi 2: Minta Revisi -->
                    <button type="button" class="btn btn-warning fw-bold py-2 d-flex align-items-center justify-content-center gap-2 text-dark" 
                            style="background-color: #D6B875; border-color: #D6B875;"
                            onclick="triggerModalAction('minta_revisi')">
                        <i class="bi bi-arrow-counterclockwise"></i> Minta Revisi Berkas
                    </button>

                    <!-- Aksi 3: Tolak Pengajuan -->
                    <button type="button" class="btn btn-outline-danger py-2 d-flex align-items-center justify-content-center gap-2" 
                            onclick="triggerModalAction('tolak')">
                        <i class="bi bi-x-circle-fill"></i> Tolak Pengajuan Surat
                    </button>
                </div>
            </form>

            <!-- Petunjuk SOP Singkat -->
            <div class="mt-4 p-3 bg-light rounded small border">
                <div class="fw-bold text-dark-green mb-1"><i class="bi bi-shield-check text-teal me-1"></i> Standar Verifikasi FUAD:</div>
                <ul class="text-muted ps-3 mb-0 small" style="line-height: 1.5;">
                    <li>Pastikan scan KTM dan bukti UKT terbaca jelas.</li>
                    <li>Untuk permohonan penelitian, cek kesesuaian instansi tujuan.</li>
                    <li>Gunakan tombol <strong>Setujui & Teruskan</strong> agar pejabat penandatangan dapat memproses draf & TTE.</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- ============================================================================= -->
<!-- MODAL KONFIRMASI 1: SETUJUI & TERUSKAN (MICRO-INTERACTIONS PRD) -->
<!-- ============================================================================= -->
<div class="modal fade" id="modalConfirmSetujui" tabindex="-1" aria-labelledby="modalSetujuiLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-success text-white">
                <h6 class="modal-title fw-bold" id="modalSetujuiLabel">
                    <i class="bi bi-check-circle-fill me-2"></i>Konfirmasi Persetujuan Berkas
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 text-center">
                <div class="mx-auto mb-3 text-success" style="font-size: 3rem;">
                    <i class="bi bi-send-check-fill"></i>
                </div>
                <h5 class="fw-bold text-dark-green mb-2">Teruskan Berkas ke Pejabat Dekanat?</h5>
                <p class="text-muted small mb-3">
                    Anda menyatakan bahwa seluruh berkas permohonan <strong>#REQ-<?= str_pad((string)$request['id'], 4, '0', STR_PAD_LEFT) ?></strong> milik <strong><?= htmlspecialchars($request['nama_lengkap']) ?></strong> telah lengkap dan absah.
                </p>
                <div class="p-2 bg-light rounded text-start small border">
                    <span class="text-muted">Status akan berubah menjadi:</span>
                    <strong class="text-primary d-block">Menunggu Persetujuan (Antrean Dekanat)</strong>
                </div>
            </div>
            <div class="modal-footer bg-light justify-content-between">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-success btn-sm fw-bold px-4" onclick="executeSubmit('setujui_teruskan')">
                    <i class="bi bi-check-lg me-1"></i> Ya, Setujui & Teruskan
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ============================================================================= -->
<!-- MODAL KONFIRMASI 2: MINTA REVISI -->
<!-- ============================================================================= -->
<div class="modal fade" id="modalConfirmRevisi" tabindex="-1" aria-labelledby="modalRevisiLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-warning text-dark" style="background-color: #D6B875 !important;">
                <h6 class="modal-title fw-bold" id="modalRevisiLabel">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>Konfirmasi Pengembalian Berkas (Revisi)
                </h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="text-center mb-3 text-warning" style="font-size: 3rem; color: #D9822B !important;">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </div>
                <h5 class="fw-bold text-dark-green text-center mb-2">Kembalikan Berkas ke Mahasiswa?</h5>
                <p class="text-muted small text-center mb-3">
                    Status surat akan diubah menjadi <strong>Perlu Revisi</strong>. Mahasiswa dapat melihat catatan Anda dan mengunggah perbaikan berkas.
                </p>
                <div class="card bg-light border p-2 mb-2">
                    <span class="small text-muted fw-bold">Catatan Revisi Yang Akan Dikirim:</span>
                    <div class="small text-danger fw-semibold mt-1" id="previewCatatanRevisi" style="white-space: pre-line;">-</div>
                </div>
            </div>
            <div class="modal-footer bg-light justify-content-between">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-warning btn-sm fw-bold px-4 text-dark" style="background-color: #D6B875; border-color: #D6B875;" onclick="executeSubmit('minta_revisi')">
                    <i class="bi bi-send me-1"></i> Kirim Catatan Revisi
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ============================================================================= -->
<!-- MODAL KONFIRMASI 3: TOLAK PENGAJUAN -->
<!-- ============================================================================= -->
<div class="modal fade" id="modalConfirmTolak" tabindex="-1" aria-labelledby="modalTolakLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-danger text-white">
                <h6 class="modal-title fw-bold" id="modalTolakLabel">
                    <i class="bi bi-x-octagon-fill me-2"></i>Konfirmasi Penolakan Permohonan
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="text-center mb-3 text-danger" style="font-size: 3rem;">
                    <i class="bi bi-slash-circle-fill"></i>
                </div>
                <h5 class="fw-bold text-danger text-center mb-2">Apakah Anda Yakin Ingin Menolak Surat Ini?</h5>
                <p class="text-muted small text-center mb-3">
                    Aksi ini akan mengubah status pengajuan secara permanen menjadi <strong>Ditolak</strong>.
                </p>
                <div class="card bg-light border p-2 mb-2">
                    <span class="small text-muted fw-bold">Alasan Penolakan:</span>
                    <div class="small text-danger fw-semibold mt-1" id="previewCatatanTolak" style="white-space: pre-line;">-</div>
                </div>
            </div>
            <div class="modal-footer bg-light justify-content-between">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger btn-sm fw-bold px-4" onclick="executeSubmit('tolak')">
                    <i class="bi bi-x-lg me-1"></i> Ya, Tolak Permohonan
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Script Handler Modal Konfirmasi Staf -->
<script>
function triggerModalAction(action) {
    const catatanInput = document.getElementById('catatanStaf');
    const catatanVal = catatanInput ? catatanInput.value.trim() : '';

    if (action === 'minta_revisi') {
        if (!catatanVal) {
            showToast('Catatan revisi wajib diisi agar mahasiswa mengetahui bagian berkas yang perlu diperbaiki.', 'warning');
            if (catatanInput) catatanInput.focus();
            return;
        }
        document.getElementById('previewCatatanRevisi').innerText = catatanVal;
        const modal = new bootstrap.Modal(document.getElementById('modalConfirmRevisi'));
        modal.show();

    } else if (action === 'tolak') {
        if (!catatanVal) {
            showToast('Alasan penolakan wajib diisi untuk mendokumentasikan alasan ditolaknya berkas.', 'danger');
            if (catatanInput) catatanInput.focus();
            return;
        }
        document.getElementById('previewCatatanTolak').innerText = catatanVal;
        const modal = new bootstrap.Modal(document.getElementById('modalConfirmTolak'));
        modal.show();

    } else if (action === 'setujui_teruskan') {
        const modal = new bootstrap.Modal(document.getElementById('modalConfirmSetujui'));
        modal.show();
    }
}

function executeSubmit(action) {
    document.getElementById('inputTindakan').value = action;
    const form = document.getElementById('formTindakanStaf');
    if (form) {
        form.submit();
    }
}
</script>

<?php require_once BASE_PATH . '/views/layouts/footer.php'; ?>
