<?php
/**
 * Preview Dokumen Gaya Lembar A4 (Fase 5: Fitur Pejabat)
 * Layout menyerupai kertas A4 resmi dengan Kop Surat, Isi Dinamis, & Tanda Tangan Elektronik (QR Code)
 * Sistem Informasi Persuratan dan TTE FUAD UINSI Samarinda
 */

defined('APP_INIT') or die('Akses langsung ditolak');
require_once BASE_PATH . '/views/layouts/header.php';

$formData = json_decode($request['form_data'] ?? '{}', true) ?: [];
$code = $request['letter_type_code'];
$isSigned = !empty($signature) || $request['status'] === 'Selesai';
$status = $request['status'];

// Nomor surat
$refNumber = $request['reference_number'] ?: ('DRAF-B-' . str_pad((string)$request['id'], 3, '0', STR_PAD_LEFT) . '/Un.21/F.UAD/PP.00.9/' . date('Y'));

// Tanggal surat
$tanggalSurat = $signature ? date('d F Y', strtotime($signature['signed_at'])) : date('d F Y');
// Terjemahkan nama bulan ke bahasa Indonesia
$bulanIndo = [
    'January' => 'Januari', 'February' => 'Februari', 'March' => 'Maret',
    'April' => 'April', 'May' => 'Mei', 'June' => 'Juni',
    'July' => 'Juli', 'August' => 'Agustus', 'September' => 'September',
    'October' => 'Oktober', 'November' => 'November', 'December' => 'Desember'
];
foreach ($bulanIndo as $en => $id) {
    $tanggalSurat = str_replace($en, $id, $tanggalSurat);
}

// Nama pejabat penandatangan
$signerName = $signature['signer_name'] ?? 'Dr. H. Muhammad Ilyas, M.Ag.';
$signerNip = $signature['signer_nip'] ?? '197508152002121002';
$signerTitle = $signature['signer_title'] ?? 'Dekan Fakultas Ushuluddin, Adab dan Dakwah';

// URL Verifikasi untuk QR Code (Publik)
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https" : "http";
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$baseDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
$verifyUrl = "{$protocol}://{$host}{$baseDir}/index.php?page=verifikasi&hash=" . urlencode($signature['qr_code_hash'] ?? '');
$qrImgUrl = "https://api.qrserver.com/v1/create-qr-code/?size=130x130&data=" . urlencode($verifyUrl);
?>

<!-- Action Bar Atas -->
<div class="card-academic mb-4 p-3 d-print-none">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div class="d-flex align-items-center gap-3">
            <a href="index.php?page=persetujuan" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Antrean
            </a>
            <div>
                <span class="badge <?= $isSigned ? 'bg-success' : 'bg-warning text-dark' ?> px-3 py-1 small fw-semibold">
                    <i class="bi <?= $isSigned ? 'bi-patch-check-fill' : 'bi-hourglass-split' ?> me-1"></i>
                    Status: <?= htmlspecialchars($status) ?>
                </span>
                <span class="small text-muted ms-2">
                    #REQ-<?= str_pad((string)$request['id'], 4, '0', STR_PAD_LEFT) ?>
                </span>
            </div>
        </div>

        <div class="d-flex align-items-center gap-2">
            <!-- Tombol Cetak / PDF -->
            <button type="button" class="btn btn-outline-dark btn-sm" onclick="window.print()">
                <i class="bi bi-printer-fill me-1"></i> Cetak / Simpan PDF
            </button>

            <!-- Tombol Tanda Tangan Jika Belum Ditandatangani -->
            <?php if (!$isSigned && hasRole('pejabat', 'admin')): ?>
                <button type="button" class="btn btn-warning fw-bold btn-sm text-dark px-3 shadow-sm" 
                        style="background-color: #D6B875; border-color: #D6B875;"
                        data-bs-toggle="modal" data-bs-target="#modalConfirmTTE">
                    <i class="bi bi-pen-fill me-1"></i> Setujui & Tanda Tangani (TTE)
                </button>
            <?php elseif ($isSigned): ?>
                <a href="index.php?page=verifikasi&hash=<?= htmlspecialchars($signature['qr_code_hash'] ?? '') ?>" class="btn btn-teal-custom btn-sm">
                    <i class="bi bi-qr-code-scan me-1"></i> Cek Verifikasi QR
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Flash Notifications -->
<?php if ($flashSuccess = getFlash('success')): ?>
    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 mb-4 shadow-sm d-print-none" role="alert">
        <i class="bi bi-check-circle-fill fs-5"></i>
        <div><?= $flashSuccess ?></div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<?php if ($flashDanger = getFlash('danger')): ?>
    <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 mb-4 shadow-sm d-print-none" role="alert">
        <i class="bi bi-x-octagon-fill fs-5"></i>
        <div><?= $flashDanger ?></div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<!-- ========================================================================= -->
<!-- WRAPPER LEMBAR A4 DOKUMEN RESMI AKADEMIK -->
<!-- ========================================================================= -->
<div class="sheet-a4-wrapper">
    <div class="sheet-a4" id="lembarA4">
        
        <!-- 1. KOP SURAT RESMI FUAD UINSI SAMARINDA -->
        <div class="kop-surat">
            <div class="kop-header-text">
                <h5>KEMENTERIAN AGAMA REPUBLIK INDONESIA</h5>
                <h4>UNIVERSITAS ISLAM NEGERI SULTAN AJI MUHAMMAD IDRIS SAMARINDA</h4>
                <h3>FAKULTAS USHULUDDIN, ADAB DAN DAKWAH</h3>
                <div class="kop-address">
                    Jalan H. A. M. Rifaddin, Harapan Baru, Loa Janan Ilir, Samarinda 75131<br>
                    Telepon: (0541) 7270222 &bull; Faksimile: (0541) 7268933<br>
                    Website: fuad.uinsi.ac.id &bull; Pos-el: fuad@uinsi.ac.id
                </div>
            </div>
            <!-- Garis Ganda Standar Kop Surat Resmi -->
            <div class="kop-line-double"></div>
        </div>

        <!-- 2. JUDUL DAN NOMOR SURAT -->
        <div class="surat-title-section">
            <div class="surat-title"><?= htmlspecialchars($request['letter_type_name']) ?></div>
            <div class="surat-number">Nomor: <?= htmlspecialchars($refNumber) ?></div>
        </div>

        <!-- 3. ISI SURAT DINAMIS BERDASARKAN JENIS SURAT -->
        <div class="surat-content">
            <p>
                Yang bertanda tangan di bawah ini, Dekan Fakultas Ushuluddin, Adab dan Dakwah Universitas Islam Negeri Sultan Aji Muhammad Idris Samarinda, dengan ini menerangkan bahwa:
            </p>

            <!-- Tabel Identitas Mahasiswa -->
            <table class="surat-table-data">
                <tr>
                    <td class="field-label">Nama Lengkap</td>
                    <td class="field-sep">:</td>
                    <td><strong><?= htmlspecialchars($request['nama_lengkap']) ?></strong></td>
                </tr>
                <tr>
                    <td class="field-label">NIM</td>
                    <td class="field-sep">:</td>
                    <td><?= htmlspecialchars($request['nim_nip']) ?></td>
                </tr>
                <tr>
                    <td class="field-label">Program Studi</td>
                    <td class="field-sep">:</td>
                    <td><?= htmlspecialchars($request['prodi'] ?: 'Komunikasi dan Penyiaran Islam') ?></td>
                </tr>
                <tr>
                    <td class="field-label">Semester / Tahun Akademik</td>
                    <td class="field-sep">:</td>
                    <td>Semester <?= htmlspecialchars($formData['semester'] ?? '5') ?> (Tahun Akademik <?= htmlspecialchars($formData['tahun_akademik'] ?? '2026/2027 Ganjil') ?>)</td>
                </tr>
            </table>

            <!-- Narasi Khusus Sesuai Jenis Surat -->
            <?php if ($code === 'SKAK'): ?>
                <p>
                    Adalah benar yang bersangkutan tercatat sebagai mahasiswa aktif pada Program Studi <?= htmlspecialchars($request['prodi'] ?: 'Fakultas Ushuluddin, Adab dan Dakwah') ?>, UINSI Samarinda pada Tahun Akademik <?= htmlspecialchars($formData['tahun_akademik'] ?? '2026/2027 Ganjil') ?>.
                </p>
                <p>
                    Surat Keterangan ini diberikan untuk keperluan: <strong><?= htmlspecialchars($request['keperluan']) ?></strong>.
                </p>
                <?php if (!empty($formData['nama_orang_tua'])): ?>
                    <p class="mb-1">Adapun data orang tua / wali mahasiswa tersebut adalah:</p>
                    <table class="surat-table-data">
                        <tr>
                            <td class="field-label">Nama Orang Tua/Wali</td>
                            <td class="field-sep">:</td>
                            <td><?= htmlspecialchars($formData['nama_orang_tua']) ?></td>
                        </tr>
                        <tr>
                            <td class="field-label">Pekerjaan / Instansi</td>
                            <td class="field-sep">:</td>
                            <td><?= htmlspecialchars($formData['instansi_orang_tua'] ?? 'Pegawai Negeri Sipil') ?></td>
                        </tr>
                        <?php if (!empty($formData['nip_orang_tua'])): ?>
                            <tr>
                                <td class="field-label">NIP / NRP</td>
                                <td class="field-sep">:</td>
                                <td><?= htmlspecialchars($formData['nip_orang_tua']) ?></td>
                            </tr>
                        <?php endif; ?>
                    </table>
                <?php endif; ?>

            <?php elseif ($code === 'SPP'): ?>
                <p>
                    Dengan ini kami bermaksud menghadapkan mahasiswa tersebut di atas guna memperoleh izin melaksanakan penelitian dalam rangka penyusunan skripsi / tugas akhir, dengan rincian sebagai berikut:
                </p>
                <table class="surat-table-data">
                    <tr>
                        <td class="field-label">Judul Penelitian</td>
                        <td class="field-sep">:</td>
                        <td><em>"<?= htmlspecialchars($formData['judul_penelitian'] ?? $request['keperluan']) ?>"</em></td>
                    </tr>
                    <tr>
                        <td class="field-label">Instansi / Lembaga Tujuan</td>
                        <td class="field-sep">:</td>
                        <td><?= htmlspecialchars($formData['instansi_tujuan'] ?? 'Bagian Humas') ?></td>
                    </tr>
                    <tr>
                        <td class="field-label">Dosen Pembimbing</td>
                        <td class="field-sep">:</td>
                        <td><?= htmlspecialchars($formData['dosen_pembimbing'] ?? 'Dr. Hj. Siti Marwiyah, M.Pd.') ?></td>
                    </tr>
                    <?php if (!empty($formData['alamat_tujuan'])): ?>
                        <tr>
                            <td class="field-label">Alamat Instansi</td>
                            <td class="field-sep">:</td>
                            <td><?= htmlspecialchars($formData['alamat_tujuan']) ?></td>
                        </tr>
                    <?php endif; ?>
                </table>
                <p>
                    Sehubungan dengan hal tersebut, kami memohon kiranya Bapak/Ibu pimpinan instansi berkenan memberikan bantuan data dan informasi yang diperlukan oleh mahasiswa yang bersangkutan.
                </p>

            <?php elseif ($code === 'SPO'): ?>
                <p>
                    Dengan ini kami sampaikan permohonan izin observasi lapangan bagi mahasiswa tersebut dalam rangka memenuhi tugas terstruktur mata kuliah:
                </p>
                <table class="surat-table-data">
                    <tr>
                        <td class="field-label">Mata Kuliah</td>
                        <td class="field-sep">:</td>
                        <td><strong><?= htmlspecialchars($formData['mata_kuliah'] ?? 'Mata Kuliah Perkuliahan') ?></strong></td>
                    </tr>
                    <tr>
                        <td class="field-label">Dosen Pengampu</td>
                        <td class="field-sep">:</td>
                        <td><?= htmlspecialchars($formData['dosen_pengampu'] ?? 'Dosen FUAD UINSI') ?></td>
                    </tr>
                    <tr>
                        <td class="field-label">Lokasi Observasi</td>
                        <td class="field-sep">:</td>
                        <td><?= htmlspecialchars($formData['instansi_tujuan'] ?? 'Instansi Terkait') ?></td>
                    </tr>
                    <tr>
                        <td class="field-label">Waktu Pelaksanaan</td>
                        <td class="field-sep">:</td>
                        <td><?= htmlspecialchars($formData['tanggal_mulai'] ?? '-') ?> s.d. <?= htmlspecialchars($formData['tanggal_selesai'] ?? '-') ?></td>
                    </tr>
                </table>

            <?php elseif ($code === 'SPCA'): ?>
                <p>
                    Berdasarkan permohonan yang diajukan dan pertimbangan pimpinan fakultas, dengan ini memberikan izin <strong>Cuti Akademik (Penghentian Studi Sementara)</strong> kepada mahasiswa yang bersangkutan untuk durasi <strong><?= htmlspecialchars($formData['durasi_cuti'] ?? '1 Semester') ?></strong>, dikarenakan: <?= htmlspecialchars($formData['alasan_cuti'] ?? $request['keperluan']) ?>.
                </p>

            <?php elseif ($code === 'SKL'): ?>
                <p>
                    Menerangkan bahwa mahasiswa tersebut di atas telah menyelesaikan seluruh beban studi dan dinyatakan <strong>LULUS</strong> pada Ujian Munaqasyah / Yudisium Fakultas Ushuluddin, Adab dan Dakwah UINSI Samarinda yang diselenggarakan pada tanggal <?= htmlspecialchars($formData['tanggal_munaqasyah'] ?? date('d F Y')) ?> dengan Indeks Prestasi Kumulatif (IPK): <strong><?= htmlspecialchars($formData['ipk'] ?? '3.80') ?></strong>.
                </p>
                <p>
                    Judul Skripsi: <em>"<?= htmlspecialchars($formData['judul_skripsi'] ?? $request['keperluan']) ?>"</em>.
                </p>
                <p>
                    Surat Keterangan Lulus ini berlaku sebagai ijazah sementara sampai dengan diterbitkannya ijazah asli.
                </p>

            <?php else: ?>
                <p>
                    Menerangkan bahwa yang bersangkutan adalah benar mahasiswa aktif pada Fakultas Ushuluddin, Adab dan Dakwah UINSI Samarinda yang mengajukan permohonan surat untuk keperluan: <strong><?= htmlspecialchars($request['keperluan']) ?></strong>.
                </p>
            <?php endif; ?>

            <!-- Kalimat Penutup Surat -->
            <p style="margin-top: 25px;">
                Demikian surat keterangan ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.
            </p>
        </div>

        <!-- 4. AREA TANDA TANGAN PEJABAT (TTE & QR CODE) -->
        <div class="surat-ttd-container">
            <div class="surat-ttd-box">
                <div>Samarinda, <?= $tanggalSurat ?></div>
                <div class="fw-bold"><?= htmlspecialchars($signerTitle) ?>,</div>

                <!-- Blok QR Code / Simulasi TTE -->
                <div class="surat-qr-box">
                    <?php if ($isSigned): ?>
                        <!-- QR Code Image & Cap Digital -->
                        <div class="text-center">
                            <a href="<?= htmlspecialchars($verifyUrl) ?>" target="_blank" title="Klik untuk memverifikasi keabsahan dokumen di portal publik">
                                <img src="<?= $qrImgUrl ?>" alt="QR Code TTE" class="surat-qr-img shadow-xs" 
                                     onerror="this.src='data:image/svg+xml;utf8,<svg xmlns=\'http://www.w3.org/2000/svg\' width=\'100\' height=\'100\'><rect width=\'100\' height=\'100\' fill=\'%23e7f0ec\'/><text x=\'50\' y=\'55\' font-size=\'11\' text-anchor=\'middle\' fill=\'%232e7465\' font-family=\'sans-serif\'>QR TTE VALID</text></svg>'">
                            </a>
                        </div>
                        <div class="surat-qr-meta">
                            <div class="fw-bold text-success mb-1">
                                <i class="bi bi-shield-check"></i> DITANDATANGANI ELEKTRONIK
                            </div>
                            <div class="text-muted small">
                                Dokumen ini sah dan terdaftar pada sistem persuratan FUAD UINSI Samarinda.
                            </div>
                            <div class="text-dark font-monospace" style="font-size: 0.65rem; word-break: break-all;">
                                Hash: <?= substr($signature['qr_code_hash'] ?? '', 0, 24) ?>...
                            </div>
                        </div>
                    <?php else: ?>
                        <!-- Placeholder Belum TTE -->
                        <div class="p-3 border border-2 border-dashed rounded text-center w-100 bg-light">
                            <i class="bi bi-pen-fill text-warning fs-3 d-block mb-1"></i>
                            <span class="small text-muted fw-bold">[Area Tanda Tangan Elektronik Dekan]</span>
                            <div class="text-secondary" style="font-size: 0.72rem;">Menunggu otorisasi pimpinan dekanat</div>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="fw-bold text-decoration-underline" style="margin-top: 8px;">
                    <?= htmlspecialchars($signerName) ?>
                </div>
                <div>NIP. <?= htmlspecialchars($signerNip) ?></div>
            </div>
        </div>

    </div> <!-- End of sheet-a4 -->
</div>

<!-- ========================================================================= -->
<!-- MODAL KONFIRMASI TTE DEKANAT (SESUAI INSTRUKSI USER & PRD) -->
<!-- ========================================================================= -->
<div class="modal fade" id="modalConfirmTTE" tabindex="-1" aria-labelledby="modalTTELabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-dark-green text-white" style="background-color: #173B35;">
                <h6 class="modal-title fw-bold" id="modalTTELabel">
                    <i class="bi bi-shield-lock-fill text-gold me-2"></i>Otorisasi Tanda Tangan Elektronik
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 text-center">
                <div class="mx-auto mb-3" style="width: 65px; height: 65px; border-radius: 50%; background-color: #FAF4E5; color: #D6B875; display: flex; align-items: center; justify-content: center; font-size: 2rem;">
                    <i class="bi bi-pen-fill text-dark-green"></i>
                </div>
                <h5 class="fw-bold text-dark-green mb-2">Setujui & Bubuhkan Tanda Tangan?</h5>
                <p class="text-muted small mb-3">
                    Anda akan menyetujui permohonan surat <strong>#REQ-<?= str_pad((string)$request['id'], 4, '0', STR_PAD_LEFT) ?></strong> untuk mahasiswa <strong><?= htmlspecialchars($request['nama_lengkap']) ?></strong>.
                </p>

                <!-- Box Instruksi Wajib dari Prompt User -->
                <div class="alert alert-warning text-start small border-warning py-2 px-3 mb-3">
                    <i class="bi bi-info-circle-fill me-1"></i>
                    <strong>Perhatian:</strong> QR Code ini hanya simulasi verifikasi, bukan sertifikasi e-sign resmi (BSrE/BSSN).
                </div>

                <div class="p-2 bg-light rounded text-start small border">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Nomor Surat Baru:</span>
                        <span class="fw-bold text-dark font-monospace"><?= htmlspecialchars($refNumber) ?></span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Status Akhir:</span>
                        <span class="badge bg-success">Selesai / Terbit</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light justify-content-between">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                <form action="index.php?page=preview-dokumen" method="POST">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                    <input type="hidden" name="request_id" value="<?= (int)$request['id'] ?>">
                    <button type="submit" class="btn btn-warning btn-sm fw-bold px-4 text-dark shadow-sm" style="background-color: #D6B875; border-color: #D6B875;">
                        <i class="bi bi-check-lg me-1"></i> Ya, Setujui & Tanda Tangani
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once BASE_PATH . '/views/layouts/footer.php'; ?>
