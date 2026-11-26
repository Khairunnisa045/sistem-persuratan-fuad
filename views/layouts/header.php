<?php
/**
 * Komponen Header & Navbar Atas
 * Sistem Informasi Persuratan dan TTE FUAD UINSI Samarinda
 */

defined('APP_INIT') or die('Akses langsung ditolak');

$user = currentUser();
$pageTitle = $pageTitle ?? 'Dashboard Persuratan';
$breadcrumb = $breadcrumb ?? ['Dashboard' => 'index.php?page=dashboard'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> - SI Persuratan & TTE FUAD UINSI</title>
    
    <!-- Google Font: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5.3.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    
    <!-- Custom Theme Stylesheet -->
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>

<div class="app-wrapper">
    <!-- Komponen Sidebar Kiri -->
    <?php require_once BASE_PATH . '/views/layouts/sidebar.php'; ?>

    <!-- Area Utama Aplikasi -->
    <div class="app-main">
        <!-- Top Navbar -->
        <header class="top-navbar">
            <div class="d-flex align-items-center gap-3">
                <!-- Hamburger Button untuk Mobile / Tablet -->
                <button class="btn btn-sm btn-light border-0 d-lg-none" id="sidebarToggleBtn" type="button" aria-label="Toggle Sidebar">
                    <i class="bi bi-list fs-5"></i>
                </button>

                <!-- Breadcrumb Navigasi -->
                <nav aria-label="breadcrumb" class="d-none d-sm-block">
                    <ol class="breadcrumb mb-0 small">
                        <li class="breadcrumb-item">
                            <a href="index.php?page=dashboard" class="text-decoration-none text-muted">
                                <i class="bi bi-house-door-fill text-teal"></i>
                            </a>
                        </li>
                        <?php 
                        $totalCrumbs = count($breadcrumb);
                        $i = 0;
                        foreach ($breadcrumb as $name => $url): 
                            $i++;
                            if ($i === $totalCrumbs): ?>
                                <li class="breadcrumb-item active fw-semibold text-dark-green" aria-current="page">
                                    <?= htmlspecialchars($name) ?>
                                </li>
                            <?php else: ?>
                                <li class="breadcrumb-item">
                                    <a href="<?= htmlspecialchars($url) ?>" class="text-decoration-none text-muted">
                                        <?= htmlspecialchars($name) ?>
                                    </a>
                                </li>
                            <?php endif; 
                        endforeach; ?>
                    </ol>
                </nav>
            </div>

            <!-- Bagian Kanan Navbar: Indikator Akademik & Profil -->
            <div class="d-flex align-items-center gap-3">
                <span class="badge bg-light-green text-dark-green border d-none d-md-inline-flex align-items-center gap-1 small py-2 px-3">
                    <i class="bi bi-calendar-check text-teal"></i> Semester Ganjil 2026/2027
                </span>

                <!-- Dropdown Profil Pengguna -->
                <div class="dropdown">
                    <button class="btn btn-light bg-transparent border-0 d-flex align-items-center gap-2 p-1" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="avatar-circle" style="width: 38px; height: 38px; border-radius: 50%; background-color: var(--color-teal); color: #fff; font-weight: 600; display: flex; align-items: center; justify-content: center; font-size: 0.9rem;">
                            <?= htmlspecialchars(substr($user['nama_lengkap'] ?? 'U', 0, 1)) ?>
                        </div>
                        <div class="text-start d-none d-md-block">
                            <div class="fw-semibold small text-dark-green leading-tight">
                                <?= htmlspecialchars($user['nama_lengkap'] ?? 'User') ?>
                            </div>
                            <div class="text-muted" style="font-size: 0.72rem;">
                                <?= htmlspecialchars($user['nim_nip'] ?? '') ?>
                            </div>
                        </div>
                        <i class="bi bi-chevron-down text-muted small ms-1"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 py-2 mt-2" style="border-radius: 10px; min-width: 200px;">
                        <li class="px-3 py-2 border-bottom">
                            <div class="fw-bold small text-dark-green"><?= htmlspecialchars($user['nama_lengkap'] ?? '') ?></div>
                            <div class="text-muted small" style="font-size: 0.75rem;"><?= htmlspecialchars($user['role_display'] ?? '') ?></div>
                            <?php if (!empty($user['prodi'])): ?>
                                <div class="text-secondary small mt-1" style="font-size: 0.7rem;"><?= htmlspecialchars($user['prodi']) ?></div>
                            <?php endif; ?>
                        </li>
                        <li>
                            <a class="dropdown-item small py-2" href="index.php?page=profil">
                                <i class="bi bi-person me-2 text-teal"></i> Profil Akun
                            </a>
                        </li>
                        <li><hr class="dropdown-divider my-1"></li>
                        <li>
                            <a class="dropdown-item small py-2 text-danger" href="index.php?page=logout" onclick="return confirm('Keluar dari sistem persuratan?');">
                                <i class="bi bi-box-arrow-right me-2"></i> Keluar (Logout)
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <!-- Container Isi Halaman -->
        <main class="content-body">
