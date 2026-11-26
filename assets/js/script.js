/**
 * Application Helper Scripts
 * Sistem Informasi Persuratan & TTE FUAD UINSI Samarinda
 */

document.addEventListener('DOMContentLoaded', function () {
    // 1. Sidebar Toggle untuk Tampilan Mobile/Tablet
    const sidebarToggleBtn = document.getElementById('sidebarToggleBtn');
    const appSidebar = document.getElementById('appSidebar');

    if (sidebarToggleBtn && appSidebar) {
        sidebarToggleBtn.addEventListener('click', function () {
            appSidebar.classList.toggle('show');
        });

        // Klik di luar sidebar untuk menutup pada mobile
        document.addEventListener('click', function (e) {
            if (window.innerWidth < 992) {
                if (!appSidebar.contains(e.target) && !sidebarToggleBtn.contains(e.target) && appSidebar.classList.contains('show')) {
                    appSidebar.classList.remove('show');
                }
            }
        });
    }

    // 2. Inisialisasi Tooltip Bootstrap (jika ada)
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});

/**
 * Helper global untuk menampilkan notifikasi Toast
 * @param {string} message Pesan yang ditampilkan
 * @param {string} type 'success' | 'danger' | 'warning' | 'info'
 */
function showToast(message, type = 'success') {
    const toastEl = document.getElementById('appToast');
    const toastMsgEl = document.getElementById('toastMessage');
    if (!toastEl || !toastMsgEl) return;

    // Reset kelas warna
    toastEl.className = 'toast align-items-center border-0 shadow-lg text-white';

    let icon = 'bi-check-circle-fill';
    let bgClass = 'bg-success';

    if (type === 'danger') {
        bgClass = 'bg-danger';
        icon = 'bi-exclamation-triangle-fill';
    } else if (type === 'warning') {
        bgClass = 'bg-warning text-dark';
        icon = 'bi-exclamation-circle-fill';
    } else if (type === 'info') {
        bgClass = 'bg-info text-dark';
        icon = 'bi-info-circle-fill';
    }

    toastEl.classList.add(bgClass);
    toastMsgEl.innerHTML = `<i class="bi ${icon} fs-5"></i> <span>${message}</span>`;

    const bsToast = new bootstrap.Toast(toastEl, { delay: 4000 });
    bsToast.show();
}


/* ----------------------------------------------------
   MULTI-STEP WIZARD LOGIC (Fase 3: Pengajuan Surat)
---------------------------------------------------- */
let currentWizardStep = 1;

function wizardGoToStep(step) {
    if (step < 1 || step > 3) return;

    // Sembunyikan seluruh wizard pane
    document.querySelectorAll('.wizard-pane').forEach(function (el) {
        el.classList.remove('active');
    });

    // Aktifkan pane target
    const targetPane = document.getElementById('stepPane' + step);
    if (targetPane) {
        targetPane.classList.add('active');
    }

    // Perbarui indikator step
    for (let i = 1; i <= 3; i++) {
        const ind = document.getElementById('stepIndicator' + i);
        if (!ind) continue;
        ind.classList.remove('active', 'completed');
        if (i < step) {
            ind.classList.add('completed');
        } else if (i === step) {
            ind.classList.add('active');
        }
    }

    currentWizardStep = step;
    window.scrollTo({ top: 120, behavior: 'smooth' });
}

function wizardValidateAndNext(currentStep) {
    if (currentStep === 1) {
        const typeSelect = document.getElementById('letter_type_id');
        const keperluan = document.getElementById('keperluan');

        if (!typeSelect || !typeSelect.value) {
            showToast('Silakan pilih jenis surat terlebih dahulu.', 'warning');
            return;
        }

        if (!keperluan || !keperluan.value.trim()) {
            showToast('Keperluan pengajuan surat wajib diisi.', 'warning');
            if (keperluan) keperluan.focus();
            return;
        }

        // Validasi input dinamis yang bertanda required
        const dynamicInputs = document.querySelectorAll('#dynamicFieldsContainer [required]');
        for (let i = 0; i < dynamicInputs.length; i++) {
            const input = dynamicInputs[i];
            if (!input.value.trim()) {
                const label = input.previousElementSibling ? input.previousElementSibling.innerText : 'Field';
                showToast(`Harap lengkapi: ${label}`, 'warning');
                input.focus();
                return;
            }
        }

        wizardGoToStep(2);

    } else if (currentStep === 2) {
        const fileInputs = document.querySelectorAll('#requirementsUploadContainer input[type="file"]');
        if (fileInputs.length === 0) {
            populateConfirmationStep();
            wizardGoToStep(3);
            return;
        }

        const allowedExtensions = ['pdf', 'jpg', 'jpeg', 'png'];
        const maxSize = 2 * 1024 * 1024; // 2MB

        for (let i = 0; i < fileInputs.length; i++) {
            const fileInput = fileInputs[i];
            const reqName = fileInput.getAttribute('data-req-name') || 'Berkas';

            if (!fileInput.files || fileInput.files.length === 0) {
                showToast(`Berkas "${reqName}" wajib diunggah.`, 'warning');
                fileInput.focus();
                return;
            }

            const file = fileInput.files[0];
            const ext = file.name.split('.').pop().toLowerCase();

            if (!allowedExtensions.includes(ext)) {
                showToast(`Berkas "${reqName}" harus berformat PDF, JPG, atau PNG.`, 'danger');
                return;
            }

            if (file.size > maxSize) {
                showToast(`Ukuran berkas "${reqName}" melebihi batas 2MB.`, 'danger');
                return;
            }
        }

        populateConfirmationStep();
        wizardGoToStep(3);
    }
}

function populateConfirmationStep() {
    const typeSelect = document.getElementById('letter_type_id');
    const keperluan = document.getElementById('keperluan');
    const confirmLetterType = document.getElementById('confirmLetterType');
    const confirmKeperluan = document.getElementById('confirmKeperluan');
    const confirmDocsList = document.getElementById('confirmDocsList');

    if (typeSelect && confirmLetterType) {
        const opt = typeSelect.options[typeSelect.selectedIndex];
        confirmLetterType.innerText = opt ? opt.text : '-';
    }

    if (keperluan && confirmKeperluan) {
        confirmKeperluan.innerText = keperluan.value.trim() || '-';
    }

    if (confirmDocsList) {
        const fileInputs = document.querySelectorAll('#requirementsUploadContainer input[type="file"]');
        let html = '<ul class="list-unstyled mb-0 small">';
        fileInputs.forEach(function (input) {
            const reqName = input.getAttribute('data-req-name') || 'Berkas';
            if (input.files && input.files.length > 0) {
                const f = input.files[0];
                const sizeKb = (f.size / 1024).toFixed(1);
                html += `<li class="d-flex align-items-center justify-content-between py-1 border-bottom">
                    <span><i class="bi bi-file-earmark-check-fill text-success me-1"></i> <strong>${reqName}</strong></span>
                    <span class="text-muted font-monospace">${f.name} (${sizeKb} KB)</span>
                </li>`;
            } else {
                html += `<li class="text-danger py-1"><i class="bi bi-x-circle me-1"></i> ${reqName} (Belum dipilih)</li>`;
            }
        });
        html += '</ul>';
        confirmDocsList.innerHTML = html;
    }
}

function handleLetterTypeChange() {
    const typeSelect = document.getElementById('letter_type_id');
    if (!typeSelect) return;

    const opt = typeSelect.options[typeSelect.selectedIndex];
    if (!opt) return;

    const code = opt.getAttribute('data-code') || '';
    const desc = opt.getAttribute('data-desc') || '';
    let reqs = [];
    try {
        reqs = JSON.parse(opt.getAttribute('data-reqs') || '[]');
    } catch (e) {
        reqs = [];
    }

    const descBox = document.getElementById('letterTypeDescText');
    if (descBox) {
        descBox.innerText = desc || 'Tidak ada deskripsi.';
    }

    renderDynamicFormFields(code);
    renderRequirementsUpload(reqs);
}

function renderDynamicFormFields(code) {
    const container = document.getElementById('dynamicFieldsContainer');
    if (!container) return;

    let html = '';

    if (code === 'SKAK') {
        html = `
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold text-dark-green small">Nama Lengkap Orang Tua / Wali <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="form_data[nama_orang_tua]" placeholder="Contoh: Drs. H. Sulaiman" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold text-dark-green small">Pekerjaan / Instansi Orang Tua <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="form_data[instansi_orang_tua]" placeholder="Contoh: Dinas Pendidikan Kota Samarinda / PNS" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold text-dark-green small">NIP / NRP (Jika PNS/TNI/Polri/BUMN)</label>
                    <input type="text" class="form-control" name="form_data[nip_orang_tua]" placeholder="Contoh: 19750815 200212 1 003">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold text-dark-green small">Pangkat / Golongan (Jika Ada)</label>
                    <input type="text" class="form-control" name="form_data[golongan_orang_tua]" placeholder="Contoh: Pembina / IV-a">
                </div>
            </div>
        `;
    } else if (code === 'SPP') {
        html = `
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label fw-semibold text-dark-green small">Judul Penelitian / Skripsi <span class="text-danger">*</span></label>
                    <textarea class="form-control" rows="2" name="form_data[judul_penelitian]" placeholder="Tuliskan judul penelitian lengkap" required></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold text-dark-green small">Instansi / Lembaga Tujuan Penelitian <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="form_data[instansi_tujuan]" placeholder="Contoh: Bagian Humas FUAD UINSI Samarinda" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold text-dark-green small">Dosen Pembimbing Skripsi <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="form_data[dosen_pembimbing]" placeholder="Contoh: Dr. Hj. Siti Marwiyah, M.Pd." required>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold text-dark-green small">Alamat Instansi Tujuan <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="form_data[alamat_tujuan]" placeholder="Contoh: Jl. H. A. M. Rifaddin, Samarinda" required>
                </div>
            </div>
        `;
    } else if (code === 'SPO') {
        html = `
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold text-dark-green small">Mata Kuliah <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="form_data[mata_kuliah]" placeholder="Contoh: Produksi Siaran Televisi" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold text-dark-green small">Dosen Pengampu Mata Kuliah <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="form_data[dosen_pengampu]" placeholder="Contoh: M. Ridwan, M.I.Kom." required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold text-dark-green small">Instansi Tempat Observasi <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="form_data[instansi_tujuan]" placeholder="Contoh: LPP TVRI Kalimantan Timur" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold text-dark-green small">Tanggal Mulai <span class="text-danger">*</span></label>
                    <input type="date" class="form-control" name="form_data[tanggal_mulai]" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold text-dark-green small">Tanggal Selesai <span class="text-danger">*</span></label>
                    <input type="date" class="form-control" name="form_data[tanggal_selesai]" required>
                </div>
            </div>
        `;
    } else if (code === 'SPCA') {
        html = `
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold text-dark-green small">Durasi Cuti Akademik <span class="text-danger">*</span></label>
                    <select class="form-select" name="form_data[durasi_cuti]" required>
                        <option value="1 Semester">1 (Satu) Semester</option>
                        <option value="2 Semester">2 (Dua) Semester</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold text-dark-green small">Alasan Permohonan Cuti <span class="text-danger">*</span></label>
                    <textarea class="form-control" rows="3" name="form_data[alasan_cuti]" placeholder="Jelaskan alasan pengajuan cuti secara rinci (kesehatan, kendala finansial, dll.)" required></textarea>
                </div>
            </div>
        `;
    } else if (code === 'SKL') {
        html = `
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold text-dark-green small">Tanggal Ujian Munaqasyah / Yudisium <span class="text-danger">*</span></label>
                    <input type="date" class="form-control" name="form_data[tanggal_munaqasyah]" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold text-dark-green small">Indeks Prestasi Kumulatif (IPK) <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="form_data[ipk]" placeholder="Contoh: 3.82" required>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold text-dark-green small">Judul Skripsi <span class="text-danger">*</span></label>
                    <textarea class="form-control" rows="2" name="form_data[judul_skripsi]" placeholder="Judul skripsi yang telah diujikan" required></textarea>
                </div>
            </div>
        `;
    } else {
        html = `
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label fw-semibold text-dark-green small">Keterangan Tambahan / Rincian Permohonan</label>
                    <textarea class="form-control" rows="2" name="form_data[keterangan_tambahan]" placeholder="Tuliskan keterangan pendukung pengajuan surat"></textarea>
                </div>
            </div>
        `;
    }

    container.innerHTML = html;
}

function renderRequirementsUpload(reqs) {
    const container = document.getElementById('requirementsUploadContainer');
    if (!container) return;

    if (!reqs || reqs.length === 0) {
        container.innerHTML = '<div class="text-muted small">Tidak ada persyaratan berkas khusus untuk jenis surat ini.</div>';
        return;
    }

    let html = '';
    reqs.forEach(function (req, idx) {
        html += `
            <div class="upload-card" id="uploadCard_${idx}">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-2">
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-teal text-white rounded-circle p-2" style="width: 24px; height: 24px; display: inline-flex; align-items: center; justify-content: center; font-size: 0.75rem;">${idx + 1}</span>
                        <strong class="text-dark-green small">${req} <span class="text-danger">*</span></strong>
                    </div>
                    <span class="text-muted small" id="uploadStatus_${idx}" style="font-size: 0.75rem;">
                        <i class="bi bi-file-earmark-arrow-up"></i> Format: PDF / JPG / PNG (Maks 2MB)
                    </span>
                </div>
                <input type="file" class="form-control form-control-sm" name="doc_${idx}" id="docInput_${idx}" 
                       data-req-name="${req}" accept=".pdf,.jpg,.jpeg,.png" required onchange="handleFileSelected(${idx}, this)">
            </div>
        `;
    });

    container.innerHTML = html;
}

function handleFileSelected(idx, input) {
    const card = document.getElementById('uploadCard_' + idx);
    const status = document.getElementById('uploadStatus_' + idx);
    if (!card || !status) return;

    if (input.files && input.files.length > 0) {
        const file = input.files[0];
        const sizeKb = (file.size / 1024).toFixed(1);
        const ext = file.name.split('.').pop().toLowerCase();
        const allowed = ['pdf', 'jpg', 'jpeg', 'png'];

        if (!allowed.includes(ext)) {
            showToast('Format berkas harus PDF, JPG, atau PNG.', 'danger');
            input.value = '';
            card.classList.remove('has-file');
            status.innerHTML = `<span class="text-danger"><i class="bi bi-x-circle-fill"></i> Format tidak didukung (.${ext})</span>`;
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            showToast('Ukuran berkas melebihi 2MB.', 'danger');
            input.value = '';
            card.classList.remove('has-file');
            status.innerHTML = `<span class="text-danger"><i class="bi bi-x-circle-fill"></i> File terlalu besar (${sizeKb} KB)</span>`;
            return;
        }

        card.classList.add('has-file');
        status.innerHTML = `<span class="text-success fw-semibold"><i class="bi bi-check-circle-fill"></i> ${file.name} (${sizeKb} KB)</span>`;
    } else {
        card.classList.remove('has-file');
        status.innerHTML = '<i class="bi bi-file-earmark-arrow-up"></i> Format: PDF / JPG / PNG (Maks 2MB)';
    }
}

// Inisialisasi otomatis jika halaman form pengajuan dibuka
document.addEventListener('DOMContentLoaded', function () {
    const typeSelect = document.getElementById('letter_type_id');
    if (typeSelect) {
        handleLetterTypeChange();
    }

    const formPengajuan = document.getElementById('formPengajuanSurat');
    if (formPengajuan) {
        formPengajuan.addEventListener('submit', function (e) {
            const checkbox = document.getElementById('pernyataanKeaslian');
            if (checkbox && !checkbox.checked) {
                e.preventDefault();
                showToast('Anda wajib menyetujui pernyataan keabsahan berkas terlebih dahulu.', 'warning');
                checkbox.focus();
                return;
            }

            const btnSubmit = document.getElementById('btnSubmitPengajuan');
            if (btnSubmit) {
                btnSubmit.disabled = true;
                btnSubmit.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Mengirim Berkas...';
            }
        });
    }
});
