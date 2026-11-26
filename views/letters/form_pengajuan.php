<?php
/**
 * Formulir Pengajuan Surat Multi-Step (Wizard)
 * Step 1: Pilih Surat & Isi Form Data
 * Step 2: Upload Berkas Persyaratan
 * Step 3: Konfirmasi & Kirim Pengajuan
 * 
 * Sistem Informasi Persuratan dan TTE FUAD UINSI Samarinda
 */

defined('APP_INIT') or die('Akses langsung ditolak');
require_once BASE_PATH . '/views/layouts/header.php';

$preselectedId = $selectedType['id'] ?? ($letterTypes[0]['id'] ?? 0);
?>

<!-- Header Banner -->
<div class="card-academic mb-4 p-4" style="background: linear-gradient(135deg, #173B35 0%, #2E7465 100%); color: #FFFFFF; border: none;">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <span class="badge bg-white text-dark-green fw-semibold px-3 py-1 mb-2 rounded-pill small">
                <i class="bi bi-file-earmark-plus-fill text-teal me-1"></i> Formulir Pengajuan
            </span>
            <h4 class="fw-bold text-white mb-1">Pengajuan Surat Akademik</h4>
            <p class="text-white-50 small mb-0">
                Lengkapi data formulir permohonan dan unggah berkas persyaratan sesuai ketentuan.
            </p>
        </div>
        <div>
            <a href="index.php?page=jenis-surat" class="btn btn-outline-light btn-sm px-3 py-2 fw-medium">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Katalog Surat
            </a>
        </div>
    </div>
</div>

<!-- Flash Message Error / Warning -->
<?php if ($flashDanger = getFlash('danger')): ?>
    <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 mb-4 shadow-sm" role="alert">
        <i class="bi bi-exclamation-triangle-fill fs-5"></i>
        <div><?= $flashDanger ?></div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<!-- Wizard Header / Step Progress Indicator -->
<div class="wizard-header">
    <div class="wizard-steps">
        <div class="wizard-step active" id="stepIndicator1" onclick="wizardGoToStep(1)">
            <div class="step-circle"><i class="bi bi-pencil-square"></i></div>
            <div class="step-label">Step 1</div>
            <div class="step-sub d-none d-sm-block">Pilih & Isi Form</div>
        </div>
        <div class="wizard-step" id="stepIndicator2" onclick="wizardGoToStep(2)">
            <div class="step-circle"><i class="bi bi-cloud-arrow-up-fill"></i></div>
            <div class="step-label">Step 2</div>
            <div class="step-sub d-none d-sm-block">Upload Berkas</div>
        </div>
        <div class="wizard-step" id="stepIndicator3" onclick="wizardGoToStep(3)">
            <div class="step-circle"><i class="bi bi-check2-circle"></i></div>
            <div class="step-label">Step 3</div>
            <div class="step-sub d-none d-sm-block">Konfirmasi & Kirim</div>
        </div>
    </div>
</div>

<!-- Form Container Utama -->
<form id="formPengajuanSurat" action="index.php?page=form-pengajuan" method="POST" enctype="multipart/form-data" novalidate>
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">

    <!-- ========================================================================= -->
    <!-- STEP 1: PILIH SURAT & ISI FORM DATA -->
    <!-- ========================================================================= -->
    <div class="wizard-pane active" id="stepPane1">
        <div class="card-academic p-4 mb-4">
            <h5 class="fw-bold text-dark-green mb-1">
                <i class="bi bi-info-circle text-teal me-2"></i>Informasi Pemohon & Jenis Surat
            </h5>
            <p class="text-muted small mb-4">Pastikan data identitas Anda valid sesuai data di Bagian Akademik FUAD.</p>

            <!-- Data Profil Mahasiswa (Read-Only) -->
            <div class="row g-3 p-3 bg-light-green rounded-3 mb-4">
                <div class="col-md-4">
                    <label class="form-label small text-muted mb-1">Nama Mahasiswa</label>
                    <div class="fw-bold text-dark-green"><?= htmlspecialchars($user['nama_lengkap']) ?></div>
                </div>
                <div class="col-md-4">
                    <label class="form-label small text-muted mb-1">NIM</label>
                    <div class="fw-bold text-dark-green"><?= htmlspecialchars($user['nim_nip']) ?></div>
                </div>
                <div class="col-md-4">
                    <label class="form-label small text-muted mb-1">Program Studi / Fakultas</label>
                    <div class="fw-bold text-dark-green"><?= htmlspecialchars($user['prodi'] ?: 'Fakultas Ushuluddin, Adab dan Dakwah') ?></div>
                </div>
            </div>

            <div class="row g-3">
                <!-- Dropdown Pilihan Jenis Surat -->
                <div class="col-md-6">
                    <label for="letter_type_id" class="form-label fw-semibold text-dark-green small">
                        Pilih Jenis Layanan Surat <span class="text-danger">*</span>
                    </label>
                    <select class="form-select" id="letter_type_id" name="letter_type_id" required onchange="handleLetterTypeChange()">
                        <?php foreach ($letterTypes as $lt): ?>
                            <option value="<?= (int)$lt['id'] ?>" 
                                    data-code="<?= htmlspecialchars($lt['code']) ?>"
                                    data-name="<?= htmlspecialchars($lt['name']) ?>"
                                    data-desc="<?= htmlspecialchars($lt['description']) ?>"
                                    data-reqs='<?= htmlspecialchars($lt['requirements']) ?>'
                                    <?= ((int)$lt['id'] === (int)$preselectedId) ? 'selected' : '' ?>>
                                [<?= htmlspecialchars($lt['code']) ?>] <?= htmlspecialchars($lt['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Keperluan Surat -->
                <div class="col-md-6">
                    <label for="keperluan" class="form-label fw-semibold text-dark-green small">
                        Keperluan Pengajuan Surat <span class="text-danger">*</span>
                    </label>
                    <input type="text" class="form-control" id="keperluan" name="keperluan" 
                           placeholder="Contoh: Pengurusan Tunjangan Gaji PNS Orang Tua" required maxlength="255">
                    <div class="form-text small">Jelaskan secara ringkas peruntukan surat ini.</div>
                </div>
            </div>

            <!-- Box Deskripsi Singkat Jenis Surat Terpilih -->
            <div class="mt-3 p-3 bg-white border rounded d-flex align-items-start gap-2 text-muted small" id="letterTypeDescBox">
                <i class="bi bi-lightbulb-fill text-gold fs-5 mt-n1"></i>
                <div id="letterTypeDescText">Deskripsi jenis surat akan muncul di sini.</div>
            </div>
        </div>

        <!-- Card Form Data Spesifik Sesuai Jenis Surat -->
        <div class="card-academic p-4 mb-4">
            <h5 class="fw-bold text-dark-green mb-1">
                <i class="bi bi-ui-checks-grid text-teal me-2"></i>Rincian Data Pengajuan
            </h5>
            <p class="text-muted small mb-4">Lengkapi field data berikut sesuai dengan jenis surat yang dipilih.</p>

            <div class="row g-3">
                <!-- Field Umum: Semester & Tahun Akademik -->
                <div class="col-md-6">
                    <label for="field_semester" class="form-label fw-semibold text-dark-green small">Semester Saat Ini <span class="text-danger">*</span></label>
                    <select class="form-select" id="field_semester" name="form_data[semester]" required>
                        <?php for ($s = 1; $s <= 14; $s++): ?>
                            <option value="<?= $s ?>" <?= $s === 5 ? 'selected' : '' ?>>Semester <?= $s ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="field_tahun_akademik" class="form-label fw-semibold text-dark-green small">Tahun Akademik <span class="text-danger">*</span></label>
                    <select class="form-select" id="field_tahun_akademik" name="form_data[tahun_akademik]" required>
                        <option value="2026/2027 Ganjil" selected>2026/2027 Ganjil</option>
                        <option value="2026/2027 Genap">2026/2027 Genap</option>
                        <option value="2025/2026 Genap">2025/2026 Genap</option>
                    </select>
                </div>
            </div>

            <!-- Dynamic Fields Container -->
            <div id="dynamicFieldsContainer" class="mt-3">
                <!-- Diisi otomatis oleh JavaScript berdasarkan kode jenis surat -->
            </div>
        </div>

        <!-- Tombol Aksi Step 1 -->
        <div class="d-flex justify-content-between align-items-center">
            <a href="index.php?page=jenis-surat" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Batal
            </a>
            <button type="button" class="btn btn-primary-custom" onclick="wizardValidateAndNext(1)">
                Lanjut ke Upload Berkas <i class="bi bi-arrow-right ms-1"></i>
            </button>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- STEP 2: UPLOAD BERKAS PERSYARATAN -->
    <!-- ========================================================================= -->
    <div class="wizard-pane" id="stepPane2">
        <div class="card-academic p-4 mb-4">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                <div>
                    <h5 class="fw-bold text-dark-green mb-1">
                        <i class="bi bi-cloud-arrow-up-fill text-teal me-2"></i>Unggah Dokumen Persyaratan
                    </h5>
                    <p class="text-muted small mb-0">
                        Unggah scan berkas asli yang diminta. Format: <strong>PDF, JPG, atau PNG</strong>. Maksimal <strong>2MB</strong> per file.
                    </p>
                </div>
                <span class="badge bg-gold-light text-dark-green border border-warning px-3 py-2 small fw-semibold">
                    <i class="bi bi-shield-lock-fill text-gold me-1"></i> Validasi Otomatis
                </span>
            </div>

            <!-- Tempat Render Dinamis Input Dokumen Upload -->
            <div id="requirementsUploadContainer">
                <!-- Di-generate oleh JavaScript sesuai requirements jenis surat terpilih -->
            </div>
        </div>

        <!-- Tombol Aksi Step 2 -->
        <div class="d-flex justify-content-between align-items-center">
            <button type="button" class="btn btn-outline-secondary" onclick="wizardGoToStep(1)">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Form
            </button>
            <button type="button" class="btn btn-primary-custom" onclick="wizardValidateAndNext(2)">
                Lanjut ke Konfirmasi <i class="bi bi-arrow-right ms-1"></i>
            </button>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- STEP 3: KONFIRMASI & KIRIM -->
    <!-- ========================================================================= -->
    <div class="wizard-pane" id="stepPane3">
        <div class="card-academic p-4 mb-4">
            <h5 class="fw-bold text-dark-green mb-1">
                <i class="bi bi-check2-circle text-teal me-2"></i>Konfirmasi Pengajuan Surat
            </h5>
            <p class="text-muted small mb-4">
                Silakan tinjau kembali data dan berkas yang akan dikirim sebelum melanjutkan.
            </p>

            <!-- Review Ringkasan Surat -->
            <div class="card border mb-3">
                <div class="card-header bg-light py-2 px-3 fw-bold text-dark-green small">
                    <i class="bi bi-file-text me-1 text-teal"></i> Ringkasan Pengajuan
                </div>
                <div class="card-body p-3">
                    <div class="row g-2 small">
                        <div class="col-sm-4 text-muted">Jenis Surat:</div>
                        <div class="col-sm-8 fw-bold text-dark-green" id="confirmLetterType">-</div>

                        <div class="col-sm-4 text-muted">Keperluan:</div>
                        <div class="col-sm-8 fw-semibold" id="confirmKeperluan">-</div>

                        <div class="col-sm-4 text-muted">Pemohon:</div>
                        <div class="col-sm-8"><?= htmlspecialchars($user['nama_lengkap']) ?> (NIM: <?= htmlspecialchars($user['nim_nip']) ?>)</div>
                    </div>
                </div>
            </div>

            <!-- Review Berkas yang Diunggah -->
            <div class="card border mb-3">
                <div class="card-header bg-light py-2 px-3 fw-bold text-dark-green small">
                    <i class="bi bi-paperclip me-1 text-teal"></i> Dokumen Berkas yang Diunggah
                </div>
                <div class="card-body p-3" id="confirmDocsList">
                    <!-- Diisi via JavaScript -->
                </div>
            </div>

            <!-- Pakta Integritas / Pernyataan -->
            <div class="p-3 bg-light-green rounded border border-success-subtle mb-3">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="pernyataanKeaslian" required>
                    <label class="form-check-label small fw-medium text-dark-green" for="pernyataanKeaslian">
                        Saya menyatakan dengan sebenarnya bahwa seluruh data yang diisi dan berkas yang diunggah adalah sah, asli, dan dapat dipertanggungjawabkan sesuai peraturan akademik FUAD UINSI Samarinda.
                    </label>
                </div>
            </div>
        </div>

        <!-- Tombol Aksi Step 3 -->
        <div class="d-flex justify-content-between align-items-center">
            <button type="button" class="btn btn-outline-secondary" onclick="wizardGoToStep(2)">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Upload
            </button>
            <button type="submit" class="btn btn-warning fw-bold px-4 py-2" id="btnSubmitPengajuan" style="background-color: #D6B875; border-color: #D6B875; color: #173B35;">
                <i class="bi bi-send-fill me-1"></i> Kirim Pengajuan Surat
            </button>
        </div>
    </div>
</form>

<!-- Data JSON Master Jenis Surat untuk Client-side Script -->
<script>
    window.LETTER_TYPES = <?= json_encode($letterTypes, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
</script>

<?php require_once BASE_PATH . '/views/layouts/footer.php'; ?>
