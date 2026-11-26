<?php
/**
 * Halaman Tracking Surat (Timeline Vertikal)
 * Sesuai arahan PRD & Tasks: Layout 2 Kolom (Info Detail Berkas | Timeline Tracking Vertikal)
 * Sistem Informasi Persuratan dan TTE FUAD UINSI Samarinda
 */

defined('APP_INIT') or die('Akses langsung ditolak');
require_once BASE_PATH . '/views/layouts/header.php';

$formData = json_decode($request['form_data'] ?? '{}', true) ?: [];
$status = $request['status'];

// Tentukan state untuk timeline 5 tahapan
// 1. Pengajuan Masuk
// 2. Pemeriksaan Berkas
// 3. Proses Draf
// 4. Persetujuan & TTE
// 5. Selesai
$step1State = 'completed'; // selalu completed karena request sudah ada di DB
$step2State = 'pending';
$step3State = 'pending';
$step4State = 'pending';
$step5State = 'pending';

if ($status === 'Menunggu Pemeriksaan') {
    $step2State = 'current';
} elseif ($status === 'Perlu Revisi') {
    $step2State = 'revisi';
} elseif ($status === 'Sedang Diproses') {
    $step2State = 'completed';
    $step3State = 'current';
} elseif ($status === 'Menunggu Persetujuan') {
    $step2State = 'completed';
    $step3State = 'completed';
    $step4State = 'current';
} elseif ($status === 'Disetujui' || $status === 'Selesai') {
    $step2State = 'completed';
    $step3State = 'completed';
    $step4State = 'completed';
    $step5State = 'completed';
} elseif ($status === 'Ditolak') {
    $step2State = 'revisi'; // ditolak pada pemeriksaan
}

// Badge warna status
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
                    <i class="bi bi-geo-alt-fill text-teal me-1"></i> Tracking Status Surat
                </span>
                <span class="badge bg-gold text-dark-green fw-bold px-3 py-1 rounded-pill small" style="background-color: #D6B875;">
                    #REQ-<?= str_pad((string)$request['id'], 4, '0', STR_PAD_LEFT) ?>
                </span>
            </div>
            <h4 class="fw-bold text-white mb-1"><?= htmlspecialchars($request['letter_type_name']) ?></h4>
            <p class="text-white-50 small mb-0">
                Diajukan pada <strong><?= date('d M Y, H:i', strtotime($request['created_at'])) ?> WITA</strong> &bull; Pemohon: <strong><?= htmlspecialchars($request['nama_lengkap']) ?></strong>
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="index.php?page=riwayat" class="btn btn-outline-light btn-sm px-3 py-2 fw-medium">
                <i class="bi bi-arrow-left me-1"></i> Semua Riwayat
            </a>
            <a href="index.php?page=form-pengajuan" class="btn btn-warning btn-sm px-3 py-2 fw-bold" style="background-color: #D6B875; border-color: #D6B875; color: #173B35;">
                <i class="bi bi-plus-circle me-1"></i> Buat Pengajuan Baru
            </a>
        </div>
    </div>
</div>

<!-- Notifikasi Flash -->
<?php if ($flashSuccess = getFlash('success')): ?>
    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 mb-4 shadow-sm" role="alert">
        <i class="bi bi-check-circle-fill fs-5"></i>
        <div><?= $flashSuccess ?></div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<!-- Box Peringatan Revisi (Jika Ada) -->
<?php if ($status === 'Perlu Revisi'): ?>
    <div class="card-academic mb-4 p-4 border-danger" style="background-color: #FFF9F8;">
        <div class="d-flex align-items-start gap-3">
            <div class="text-danger fs-2">
                <i class="bi bi-exclamation-octagon-fill"></i>
            </div>
            <div>
                <h5 class="fw-bold text-danger mb-1">Permohonan Surat Memerlukan Perbaikan / Revisi</h5>
                <p class="text-muted small mb-2">
                    Staf pemeriksa berkas akademik menemukan kekurangan pada dokumen pengajuan Anda. Mohon cermati catatan revisi berikut:
                </p>
                <div class="p-3 bg-white border border-danger-subtle rounded text-dark small fw-medium mb-3">
                    <i class="bi bi-chat-left-dots text-danger me-2"></i>
                    <?= htmlspecialchars($request['rejection_notes'] ?: 'Silakan lengkapi berkas persyaratan yang kurang sesuai panduan.') ?>
                </div>
                <div class="small text-muted">
                    <i class="bi bi-info-circle me-1"></i> Silakan hubungi staf Subbag Akademik FUAD atau ajukan kembali permohonan dengan berkas lengkap.
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Box Surat Selesai (Jika Status Selesai) -->
<?php if ($status === 'Selesai' || !empty($request['reference_number'])): ?>
    <div class="card-academic mb-4 p-4 border-success" style="background-color: #F4FAF6;">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="text-success fs-1">
                    <i class="bi bi-patch-check-fill"></i>
                </div>
                <div>
                    <h5 class="fw-bold text-success mb-1">Surat Akademik Telah Selesai Diterbitkan</h5>
                    <div class="small text-dark-green">
                        Nomor Surat: <strong><?= htmlspecialchars($request['reference_number'] ?: 'Belum Terbit') ?></strong>
                    </div>
                    <?php if (!empty($signature['qr_code_hash'])): ?>
                        <div class="small text-muted font-monospace" style="font-size: 0.75rem;">
                            QR Hash: <?= substr($signature['qr_code_hash'], 0, 16) ?>... (Terverifikasi)
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <div>
                <a href="index.php?page=verifikasi&hash=<?= $signature['qr_code_hash'] ?? '' ?>" class="btn btn-success fw-semibold px-3 py-2 btn-sm">
                    <i class="bi bi-qr-code-scan me-1"></i> Validasi QR Code
                </a>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Layout 2 Kolom (PRD: Info Berkas | Timeline Tracking Vertikal) -->
<div class="row g-4">
    <!-- ========================================================================= -->
    <!-- KOLOM KIRI: DETAIL INFORMASI SURAT & DOKUMEN -->
    <!-- ========================================================================= -->
    <div class="col-lg-5">
        <!-- Card 1: Informasi Permohonan -->
        <div class="card-academic p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-3">
                <h6 class="fw-bold text-dark-green mb-0">
                    <i class="bi bi-file-earmark-text text-teal me-2"></i>Rincian Permohonan
                </h6>
                <span class="status-badge <?= $badgeClass ?>">
                    <?= htmlspecialchars($status) ?>
                </span>
            </div>

            <div class="mb-3">
                <label class="small text-muted mb-0">Jenis Surat</label>
                <div class="fw-bold text-dark-green"><?= htmlspecialchars($request['letter_type_name']) ?> (<?= htmlspecialchars($request['letter_type_code']) ?>)</div>
            </div>

            <div class="mb-3">
                <label class="small text-muted mb-0">Keperluan</label>
                <div class="fw-semibold text-secondary"><?= htmlspecialchars($request['keperluan']) ?></div>
            </div>

            <div class="row g-2 p-2 bg-light rounded small mb-3">
                <div class="col-6">
                    <span class="text-muted">Nama:</span>
                    <div class="fw-semibold"><?= htmlspecialchars($request['nama_lengkap']) ?></div>
                </div>
                <div class="col-6">
                    <span class="text-muted">NIM:</span>
                    <div class="fw-semibold"><?= htmlspecialchars($request['nim_nip']) ?></div>
                </div>
                <div class="col-12 mt-1">
                    <span class="text-muted">Program Studi:</span>
                    <div class="fw-semibold"><?= htmlspecialchars($request['prodi'] ?: 'FUAD UINSI') ?></div>
                </div>
            </div>

            <!-- Rincian Spesifik Form Data -->
            <div class="border-top pt-3">
                <div class="fw-bold text-dark-green small mb-2">
                    <i class="bi bi-list-check text-teal me-1"></i> Data Spesifik Formulir:
                </div>
                <table class="table table-sm table-borderless small mb-0">
                    <tbody>
                        <?php foreach ($formData as $key => $val): ?>
                            <tr>
                                <td class="text-muted text-capitalize" style="width: 45%;"><?= str_replace('_', ' ', htmlspecialchars($key)) ?></td>
                                <td class="fw-semibold text-dark-green">: <?= htmlspecialchars($val) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Card 2: Berkas Dokumen Persyaratan -->
        <div class="card-academic p-4 mb-4">
            <h6 class="fw-bold text-dark-green mb-3 border-bottom pb-2">
                <i class="bi bi-paperclip text-teal me-2"></i>Berkas Persyaratan yang Diunggah
            </h6>

            <?php if (empty($documents)): ?>
                <div class="text-muted small py-3 text-center">
                    <i class="bi bi-file-earmark-x fs-3 d-block text-secondary opacity-50 mb-1"></i>
                    Tidak ada lampiran berkas yang tercatat.
                </div>
            <?php else: ?>
                <div class="list-group list-group-flush">
                    <?php foreach ($documents as $doc): 
                        $fileSizeKb = round($doc['file_size'] / 1024, 1);
                        $isPdf = strpos($doc['file_type'], 'pdf') !== false;
                    ?>
                        <div class="list-group-item px-0 py-2 d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center gap-2 overflow-hidden">
                                <div class="fs-4 <?= $isPdf ? 'text-danger' : 'text-primary' ?>">
                                    <i class="bi <?= $isPdf ? 'bi-file-earmark-pdf-fill' : 'bi-file-earmark-image-fill' ?>"></i>
                                </div>
                                <div class="overflow-hidden">
                                    <div class="text-truncate fw-semibold small text-dark" title="<?= htmlspecialchars($doc['document_name']) ?>">
                                        <?= htmlspecialchars($doc['document_name']) ?>
                                    </div>
                                    <div class="small text-muted" style="font-size: 0.72rem;">
                                        <?= $fileSizeKb ?> KB &bull; <?= htmlspecialchars($doc['file_type']) ?>
                                    </div>
                                </div>
                            </div>
                            <a href="<?= htmlspecialchars($doc['file_path']) ?>" target="_blank" class="btn btn-sm btn-light-custom text-nowrap py-1 px-2" title="Buka / Unduh Berkas">
                                <i class="bi bi-box-arrow-up-right"></i> Buka
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- KOLOM KANAN: TIMELINE PELACAKAN STATUS SURAT (VERTIKAL) -->
    <!-- ========================================================================= -->
    <div class="col-lg-7">
        <div class="card-academic p-4">
            <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-4">
                <div>
                    <h5 class="fw-bold text-dark-green mb-0">
                        <i class="bi bi-clock-history text-teal me-2"></i>Timeline Progres Surat
                    </h5>
                    <span class="text-muted small">Tahapan proses dari pengajuan hingga terbit tanda tangan elektronik</span>
                </div>
                <span class="badge bg-light-green text-dark-green border px-3 py-1 small">
                    Alur 5 Langkah
                </span>
            </div>

            <!-- Vertikal Timeline Component -->
            <div class="timeline-vertical">

                <!-- 1. Tahap: Pengajuan Dibuat -->
                <div class="timeline-item <?= $step1State ?>">
                    <div class="timeline-marker">
                        <i class="bi bi-check-lg"></i>
                    </div>
                    <div class="timeline-card">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="timeline-title">1. Permohonan Diajukan</div>
                            <span class="timeline-date"><?= date('d M Y, H:i', strtotime($request['created_at'])) ?> WITA</span>
                        </div>
                        <div class="timeline-desc">
                            Mahasiswa berhasil mengirimkan formulir dan mengunggah seluruh berkas persyaratan akademik secara online.
                        </div>
                    </div>
                </div>

                <!-- 2. Tahap: Pemeriksaan Berkas Staf Akademik -->
                <div class="timeline-item <?= $step2State ?>">
                    <div class="timeline-marker">
                        <?php if ($step2State === 'completed'): ?>
                            <i class="bi bi-check-lg"></i>
                        <?php elseif ($step2State === 'revisi'): ?>
                            <i class="bi bi-exclamation-triangle-fill"></i>
                        <?php elseif ($step2State === 'current'): ?>
                            <i class="bi bi-hourglass-split"></i>
                        <?php else: ?>
                            <i class="bi bi-circle"></i>
                        <?php endif; ?>
                    </div>
                    <div class="timeline-card">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="timeline-title">2. Pemeriksaan Berkas Akademik</div>
                            <?php if ($step2State === 'current'): ?>
                                <span class="badge bg-warning text-dark small">Sedang Berlangsung</span>
                            <?php elseif ($step2State === 'revisi'): ?>
                                <span class="badge bg-danger small">Perlu Revisi</span>
                            <?php elseif ($step2State === 'completed'): ?>
                                <span class="badge bg-success small">Terverifikasi</span>
                            <?php else: ?>
                                <span class="badge bg-light text-muted border small">Menunggu Giliran</span>
                            <?php endif; ?>
                        </div>
                        <div class="timeline-desc">
                            Staf Bagian Akademik memvalidasi keaslian KTM, pembayaran UKT, KRS, dan kelengkapan dokumen pendukung.
                        </div>

                        <!-- Catatan Staf dari Approvals -->
                        <?php foreach ($approvals as $app): ?>
                            <?php if ($app['action'] === 'verified_by_staff' || $app['action'] === 'revision_requested'): ?>
                                <div class="mt-2 p-2 bg-light rounded border-start border-3 <?= $app['action'] === 'revision_requested' ? 'border-danger' : 'border-success' ?> small">
                                    <div class="fw-semibold text-dark-green d-flex justify-content-between">
                                        <span><i class="bi bi-person-badge text-teal me-1"></i> <?= htmlspecialchars($app['staff_name'] ?? 'Staf Akademik') ?>:</span>
                                        <span class="text-muted" style="font-size: 0.7rem;"><?= date('d/m/Y H:i', strtotime($app['created_at'])) ?> WITA</span>
                                    </div>
                                    <div class="text-muted mt-1"><?= htmlspecialchars($app['notes']) ?></div>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- 3. Tahap: Pemrosesan Draf Surat -->
                <div class="timeline-item <?= $step3State ?>">
                    <div class="timeline-marker">
                        <?php if ($step3State === 'completed'): ?>
                            <i class="bi bi-check-lg"></i>
                        <?php elseif ($step3State === 'current'): ?>
                            <i class="bi bi-arrow-repeat"></i>
                        <?php else: ?>
                            <i class="bi bi-circle"></i>
                        <?php endif; ?>
                    </div>
                    <div class="timeline-card">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="timeline-title">3. Penyusunan Draf Surat Resmi</div>
                            <?php if ($step3State === 'current'): ?>
                                <span class="badge bg-info text-dark small">Sedang Disusun</span>
                            <?php elseif ($step3State === 'completed'): ?>
                                <span class="badge bg-success small">Draf Siap</span>
                            <?php else: ?>
                                <span class="badge bg-light text-muted border small">Antrean</span>
                            <?php endif; ?>
                        </div>
                        <div class="timeline-desc">
                            Pengetikan draf surat dengan template standar akademik FUAD UINSI Samarinda dan penyiapan berkas persetujuan.
                        </div>

                        <!-- Catatan Penerusan ke Pejabat -->
                        <?php foreach ($approvals as $app): ?>
                            <?php if ($app['action'] === 'forwarded_to_official'): ?>
                                <div class="mt-2 p-2 bg-light rounded border-start border-3 border-teal small">
                                    <div class="fw-semibold text-dark-green d-flex justify-content-between">
                                        <span><i class="bi bi-send-check text-teal me-1"></i> Diteruskan ke Dekanat:</span>
                                        <span class="text-muted" style="font-size: 0.7rem;"><?= date('d/m/Y H:i', strtotime($app['created_at'])) ?> WITA</span>
                                    </div>
                                    <div class="text-muted mt-1"><?= htmlspecialchars($app['notes']) ?></div>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- 4. Tahap: Persetujuan & Tanda Tangan Elektronik Dekanat -->
                <div class="timeline-item <?= $step4State ?>">
                    <div class="timeline-marker">
                        <?php if ($step4State === 'completed'): ?>
                            <i class="bi bi-check-lg"></i>
                        <?php elseif ($step4State === 'current'): ?>
                            <i class="bi bi-pen-fill"></i>
                        <?php else: ?>
                            <i class="bi bi-circle"></i>
                        <?php endif; ?>
                    </div>
                    <div class="timeline-card">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="timeline-title">4. Persetujuan & Tanda Tangan Dekanat</div>
                            <?php if ($step4State === 'current'): ?>
                                <span class="badge bg-warning text-dark small">Menunggu TTE</span>
                            <?php elseif ($step4State === 'completed'): ?>
                                <span class="badge bg-success small">Ditandatangani</span>
                            <?php else: ?>
                                <span class="badge bg-light text-muted border small">Antrean</span>
                            <?php endif; ?>
                        </div>
                        <div class="timeline-desc">
                            Pemeriksaan preview dokumen lembar A4 dan simulasi pembubuhan TTE Internal serta QR Code oleh Dekan / Wakil Dekan.
                        </div>

                        <!-- Info Tanda Tangan Jika Selesai -->
                        <?php if (!empty($signature)): ?>
                            <div class="mt-2 p-2 bg-light-green rounded border-start border-3 border-success small">
                                <div class="fw-semibold text-dark-green d-flex justify-content-between">
                                    <span><i class="bi bi-shield-check text-success me-1"></i> Ditandatangani oleh: <?= htmlspecialchars($signature['signer_name']) ?></span>
                                    <span class="text-muted" style="font-size: 0.7rem;"><?= date('d/m/Y H:i', strtotime($signature['signed_at'])) ?> WITA</span>
                                </div>
                                <div class="text-muted mt-1">Jabatan: <?= htmlspecialchars($signature['signer_title']) ?> (Lokasi: <?= htmlspecialchars($signature['sign_location']) ?>)</div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- 5. Tahap: Surat Selesai & Diterbitkan -->
                <div class="timeline-item <?= $step5State ?>">
                    <div class="timeline-marker">
                        <?php if ($step5State === 'completed'): ?>
                            <i class="bi bi-patch-check-fill"></i>
                        <?php else: ?>
                            <i class="bi bi-circle"></i>
                        <?php endif; ?>
                    </div>
                    <div class="timeline-card">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="timeline-title">5. Surat Selesai & Pengarsipan</div>
                            <?php if ($step5State === 'completed'): ?>
                                <span class="badge bg-success small">Siap Digunakan</span>
                            <?php else: ?>
                                <span class="badge bg-light text-muted border small">Tahap Akhir</span>
                            <?php endif; ?>
                        </div>
                        <div class="timeline-desc">
                            Dokumen surat resmi diterbitkan dengan nomor surat sah dan terdaftar pada arsip digital fakultas.
                        </div>

                        <?php if (!empty($archive)): ?>
                            <div class="mt-2 p-2 bg-light rounded small">
                                <span class="text-muted">Kode Arsip:</span>
                                <strong class="text-dark-green"><?= htmlspecialchars($archive['archive_code']) ?></strong>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

            </div> <!-- End of timeline-vertical -->
        </div>
    </div>
</div>

<?php require_once BASE_PATH . '/views/layouts/footer.php'; ?>
