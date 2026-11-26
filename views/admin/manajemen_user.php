<?php
/**
 * Manajemen Pengguna (Fase 6: Fitur Administrator)
 * Menampilkan daftar seluruh user sistem, penambahan user baru, & reset password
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
                <i class="bi bi-people-fill text-teal me-1"></i> Pengelolaan Akun & Hak Akses
            </span>
            <h4 class="fw-bold text-white mb-1">Manajemen Pengguna Sistem</h4>
            <p class="text-white-50 small mb-0">
                Kelola akun pengguna, peran otorisasi (RBAC), dan pemulihan kredensial login persuratan akademik.
            </p>
        </div>
        <div>
            <button type="button" class="btn btn-warning fw-bold px-3 py-2 btn-sm text-dark shadow-sm d-inline-flex align-items-center gap-2" 
                    style="background-color: #D6B875; border-color: #D6B875;"
                    data-bs-toggle="modal" data-bs-target="#modalTambahUser">
                <i class="bi bi-person-plus-fill"></i> Tambah User Baru
            </button>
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

<?php if ($flashDanger = getFlash('danger')): ?>
    <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 mb-4 shadow-sm" role="alert">
        <i class="bi bi-x-octagon-fill fs-5"></i>
        <div><?= $flashDanger ?></div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<!-- Tabel Daftar Pengguna -->
<div class="card-academic">
    <div class="p-3 px-4 border-bottom d-flex justify-content-between align-items-center">
        <div>
            <h6 class="fw-bold mb-0 text-dark-green">
                <i class="bi bi-person-vcard text-teal me-2"></i>Daftar Pengguna Terdaftar
            </h6>
            <span class="text-muted small">Total <strong><?= count($usersList) ?></strong> pengguna terdaftar di sistem</span>
        </div>
        <span class="badge bg-light-green text-dark-green border px-3 py-1 small fw-bold">
            4 Level Peran (RBAC)
        </span>
    </div>

    <div class="table-responsive">
        <table class="table-academic">
            <thead>
                <tr>
                    <th style="width: 70px;">ID</th>
                    <th>Nama Pengguna & Akun</th>
                    <th>NIM / NIP</th>
                    <th>Program Studi / Unit Kerja</th>
                    <th>Peran (Role)</th>
                    <th>Waktu Dibuat</th>
                    <th style="width: 150px;" class="text-end">Aksi Kredensial</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($usersList as $u): 
                    $roleClass = 'bg-secondary';
                    if ($u['role_name'] === 'admin') $roleClass = 'bg-danger';
                    elseif ($u['role_name'] === 'pejabat') $roleClass = 'bg-dark-green';
                    elseif ($u['role_name'] === 'staf') $roleClass = 'bg-teal';
                    elseif ($u['role_name'] === 'pemohon') $roleClass = 'bg-primary';
                ?>
                    <tr>
                        <td class="text-muted fw-bold">#<?= $u['id'] ?></td>
                        <td>
                            <div class="fw-bold text-dark-green"><?= htmlspecialchars($u['nama_lengkap']) ?></div>
                            <div class="small text-muted font-monospace">@<?= htmlspecialchars($u['username']) ?> <?= !empty($u['email']) ? ' &bull; ' . htmlspecialchars($u['email']) : '' ?></div>
                        </td>
                        <td>
                            <span class="fw-semibold text-secondary small"><?= htmlspecialchars($u['nim_nip'] ?: '-') ?></span>
                        </td>
                        <td>
                            <span class="small text-dark"><?= htmlspecialchars($u['prodi'] ?: 'Fakultas Ushuluddin, Adab dan Dakwah') ?></span>
                        </td>
                        <td>
                            <span class="badge <?= $roleClass ?> px-3 py-1 small fw-semibold">
                                <?= htmlspecialchars($u['role_display'] ?? ucfirst($u['role_name'])) ?>
                            </span>
                        </td>
                        <td class="text-muted small">
                            <?= date('d M Y', strtotime($u['created_at'])) ?>
                        </td>
                        <td class="text-end">
                            <button type="button" class="btn btn-sm btn-outline-secondary py-1 px-2" 
                                    title="Reset Password Pengguna"
                                    onclick="openModalResetPassword(<?= $u['id'] ?>, '<?= htmlspecialchars(addslashes($u['nama_lengkap'])) ?>', '<?= htmlspecialchars(addslashes($u['username'])) ?>')">
                                <i class="bi bi-key-fill text-warning me-1"></i> Reset Password
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL 1: TAMBAH USER BARU -->
<!-- ========================================================================= -->
<div class="modal fade" id="modalTambahUser" tabindex="-1" aria-labelledby="modalTambahUserLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-dark-green text-white" style="background-color: #173B35;">
                <h6 class="modal-title fw-bold" id="modalTambahUserLabel">
                    <i class="bi bi-person-plus-fill text-gold me-2"></i>Tambah Pengguna Baru
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="index.php?page=users&action=add" method="POST">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">

                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small text-dark-green">Username <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="username" placeholder="Contoh: dosen_taufiq" required>
                            <div class="form-text small">Digunakan untuk login (huruf kecil, angka, atau garis bawah).</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small text-dark-green">Password Awal <span class="text-danger">*</span></label>
                            <input type="password" class="form-control" name="password" placeholder="Minimal 6 karakter" required minlength="6">
                            <div class="form-text small">Password dienkripsi aman dengan BCRYPT di database.</div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold small text-dark-green">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="nama_lengkap" placeholder="Nama lengkap beserta gelar jika ada" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small text-dark-green">NIM / NIP</label>
                            <input type="text" class="form-control" name="nim_nip" placeholder="Contoh: 2111100123 / 19750815...">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold small text-dark-green">Peran / Hak Akses (Role) <span class="text-danger">*</span></label>
                            <select class="form-select" name="role_id" required>
                                <option value="">-- Pilih Peran Pengguna --</option>
                                <?php foreach ($roles as $r): ?>
                                    <option value="<?= $r['id'] ?>"><?= htmlspecialchars($r['display_name']) ?> (<?= htmlspecialchars($r['name']) ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small text-dark-green">Email</label>
                            <input type="email" class="form-control" name="email" placeholder="nama@uinsi.ac.id">
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold small text-dark-green">Program Studi / Unit Kerja</label>
                            <input type="text" class="form-control" name="prodi" placeholder="Contoh: Komunikasi dan Penyiaran Islam / Bagian Akademik">
                        </div>
                    </div>
                </div>

                <div class="modal-footer bg-light justify-content-between">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary-custom btn-sm px-4">
                        <i class="bi bi-save me-1"></i> Simpan Pengguna Baru
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL 2: RESET PASSWORD PENGGUNA -->
<!-- ========================================================================= -->
<div class="modal fade" id="modalResetPassword" tabindex="-1" aria-labelledby="modalResetPasswordLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-warning text-dark" style="background-color: #D6B875 !important;">
                <h6 class="modal-title fw-bold" id="modalResetPasswordLabel">
                    <i class="bi bi-key-fill me-2"></i>Reset Password Pengguna
                </h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="index.php?page=users&action=reset_password" method="POST">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                <input type="hidden" name="user_id" id="resetUserId" value="">

                <div class="modal-body p-4">
                    <div class="p-3 bg-light rounded mb-3 border">
                        <div class="small text-muted">Akun yang akan direset:</div>
                        <div class="fw-bold text-dark-green fs-6" id="resetUserNama">-</div>
                        <div class="small text-secondary font-monospace" id="resetUserUsername">-</div>
                    </div>

                    <div class="mb-3">
                        <label for="new_password" class="form-label fw-semibold small text-dark-green">Password Baru <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" id="new_password" name="new_password" placeholder="Masukkan password baru (min. 6 karakter)" required minlength="6">
                        <div class="form-text small">Password lama akan digantikan dengan password baru yang di-hash dengan aman.</div>
                    </div>
                </div>

                <div class="modal-footer bg-light justify-content-between">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning btn-sm fw-bold px-4 text-dark" style="background-color: #D6B875; border-color: #D6B875;">
                        <i class="bi bi-shield-check me-1"></i> Perbarui Password
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openModalResetPassword(userId, namaLengkap, username) {
    document.getElementById('resetUserId').value = userId;
    document.getElementById('resetUserNama').innerText = namaLengkap;
    document.getElementById('resetUserUsername').innerText = '@' + username;
    const modal = new bootstrap.Modal(document.getElementById('modalResetPassword'));
    modal.show();
}
</script>

<?php require_once BASE_PATH . '/views/layouts/footer.php'; ?>
