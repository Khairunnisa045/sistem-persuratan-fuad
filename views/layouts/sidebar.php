<?php
/**
 * Komponen Sidebar Dinamis
 * Menyesuaikan menu navigasi berdasarkan role pengguna yang sedang login
 * Sistem Informasi Persuratan dan TTE FUAD UINSI Samarinda
 */

defined('APP_INIT') or die('Akses langsung ditolak');

$user = currentUser();
$roleName = strtolower($user['role_name'] ?? '');
$currentPage = $page ?? 'dashboard';

// Inisial Nama untuk Avatar
$initials = '';
if (!empty($user['nama_lengkap'])) {
    $words = explode(' ', trim($user['nama_lengkap']));
    $initials = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
}
?>

<aside class="app-sidebar" id="appSidebar">
    <!-- Brand / Logo Sistem -->
    <div class="sidebar-brand">
        <div class="brand-icon-box">
            <i class="bi bi-file-earmark-check-fill"></i>
        </div>
        <div class="brand-text">
            <h6>FUAD PERSURATAN</h6>
            <span>UINSI SAMARINDA</span>
        </div>
    </div>

    <!-- Profil Singkat Pengguna -->
    <div class="sidebar-profile">
        <div class="d-flex align-items-center gap-3">
            <div class="avatar-circle">
                <?= htmlspecialchars($initials ?: 'U') ?>
            </div>
            <div class="overflow-hidden">
                <div class="text-truncate fw-semibold text-white small" title="<?= htmlspecialchars($user['nama_lengkap'] ?? '') ?>">
                    <?= htmlspecialchars($user['nama_lengkap'] ?? 'Pengguna') ?>
                </div>
                <div class="badge bg-teal text-white small" style="font-size: 0.68rem; font-weight: 500;">
                    <?= htmlspecialchars($user['role_display'] ?? ucfirst($roleName)) ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Menu Navigasi Sesuai Role -->
    <div class="sidebar-menu">
        <div class="menu-category">MENU UTAMA</div>

        <!-- 1. MENU PEMOHON (MAHASISWA) -->
        <?php if ($roleName === 'pemohon'): ?>
            <a href="index.php?page=dashboard" class="nav-link-custom <?= $currentPage === 'dashboard' ? 'active' : '' ?>">
                <i class="bi bi-grid-1x2-fill"></i>
                <span>Dashboard</span>
            </a>
            <a href="index.php?page=jenis-surat" class="nav-link-custom <?= in_array($currentPage, ['jenis-surat', 'jenis_surat']) ? 'active' : '' ?>">
                <i class="bi bi-collection-fill"></i>
                <span>Daftar Jenis Surat</span>
            </a>
            <a href="index.php?page=form-pengajuan" class="nav-link-custom <?= in_array($currentPage, ['form-pengajuan', 'form_pengajuan', 'pengajuan']) ? 'active' : '' ?>">
                <i class="bi bi-file-earmark-plus-fill"></i>
                <span>Pengajuan Surat</span>
            </a>
            <a href="index.php?page=riwayat" class="nav-link-custom <?= in_array($currentPage, ['riwayat', 'tracking']) ? 'active' : '' ?>">
                <i class="bi bi-clock-history"></i>
                <span>Riwayat & Tracking</span>
            </a>
            <a href="index.php?page=profil" class="nav-link-custom <?= $currentPage === 'profil' ? 'active' : '' ?>">
                <i class="bi bi-person-lines-fill"></i>
                <span>Profil Mahasiswa</span>
            </a>
        <?php endif; ?>

        <!-- 2. MENU STAF AKADEMIK -->
        <?php if ($roleName === 'staf'): ?>
            <a href="index.php?page=dashboard" class="nav-link-custom <?= $currentPage === 'dashboard' ? 'active' : '' ?>">
                <i class="bi bi-grid-1x2-fill"></i>
                <span>Dashboard Staf</span>
            </a>
            <a href="index.php?page=pemeriksaan" class="nav-link-custom <?= in_array($currentPage, ['pemeriksaan', 'detail-pemeriksaan', 'detail_pemeriksaan']) ? 'active' : '' ?>">
                <i class="bi bi-inbox-fill"></i>
                <span>Pemeriksaan Surat</span>
            </a>
            <a href="index.php?page=proses_surat" class="nav-link-custom <?= $currentPage === 'proses_surat' ? 'active' : '' ?>">
                <i class="bi bi-file-earmark-text-fill"></i>
                <span>Proses & Draf</span>
            </a>
            <a href="index.php?page=arsip" class="nav-link-custom <?= $currentPage === 'arsip' ? 'active' : '' ?>">
                <i class="bi bi-archive-fill"></i>
                <span>Arsip Surat Selesai</span>
            </a>
            <a href="index.php?page=log_aktivitas" class="nav-link-custom <?= $currentPage === 'log_aktivitas' ? 'active' : '' ?>">
                <i class="bi bi-activity"></i>
                <span>Riwayat Aktivitas</span>
            </a>
        <?php endif; ?>

        <!-- 3. MENU PEJABAT / DOSEN PENYETUJU -->
        <?php if ($roleName === 'pejabat'): ?>
            <a href="index.php?page=dashboard" class="nav-link-custom <?= $currentPage === 'dashboard' ? 'active' : '' ?>">
                <i class="bi bi-grid-1x2-fill"></i>
                <span>Dashboard Dekanat</span>
            </a>
            <a href="index.php?page=persetujuan" class="nav-link-custom <?= in_array($currentPage, ['persetujuan', 'preview-dokumen', 'preview_dokumen']) ? 'active' : '' ?>">
                <i class="bi bi-pen-fill"></i>
                <span>Menunggu TTE</span>
            </a>
            <a href="index.php?page=riwayat_persetujuan" class="nav-link-custom <?= in_array($currentPage, ['riwayat_persetujuan', 'riwayat-persetujuan']) ? 'active' : '' ?>">
                <i class="bi bi-journal-check"></i>
                <span>Riwayat Disetujui</span>
            </a>
        <?php endif; ?>

        <!-- 4. MENU ADMINISTRATOR -->
        <?php if ($roleName === 'admin'): ?>
            <a href="index.php?page=dashboard" class="nav-link-custom <?= $currentPage === 'dashboard' ? 'active' : '' ?>">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard Admin</span>
            </a>
            <a href="index.php?page=users" class="nav-link-custom <?= $currentPage === 'users' ? 'active' : '' ?>">
                <i class="bi bi-people-fill"></i>
                <span>Manajemen Pengguna</span>
            </a>
            <a href="index.php?page=jenis_surat" class="nav-link-custom <?= $currentPage === 'jenis_surat' ? 'active' : '' ?>">
                <i class="bi bi-folder-fill"></i>
                <span>Master Jenis Surat</span>
            </a>
            <a href="index.php?page=audit_log" class="nav-link-custom <?= $currentPage === 'audit_log' ? 'active' : '' ?>">
                <i class="bi bi-shield-shaded"></i>
                <span>Audit Log Sistem</span>
            </a>
            <a href="index.php?page=pengaturan" class="nav-link-custom <?= $currentPage === 'pengaturan' ? 'active' : '' ?>">
                <i class="bi bi-gear-fill"></i>
                <span>Pengaturan Sistem</span>
            </a>
        <?php endif; ?>

        <div class="menu-category mt-3">UTILITAS</div>
        <a href="index.php?page=verifikasi" class="nav-link-custom <?= $currentPage === 'verifikasi' ? 'active' : '' ?>">
            <i class="bi bi-qr-code-scan"></i>
            <span>Verifikasi QR</span>
        </a>
    </div>

    <!-- Sidebar Footer / Logout -->
    <div class="sidebar-footer">
        <a href="index.php?page=logout" class="nav-link-custom text-danger-emphasis" onclick="return confirm('Apakah Anda yakin ingin keluar dari sistem?');">
            <i class="bi bi-box-arrow-left text-danger"></i>
            <span class="text-white">Keluar (Logout)</span>
        </a>
    </div>
</aside>
