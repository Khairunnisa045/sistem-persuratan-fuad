<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Informasi Persuratan & TTE FUAD UINSI</title>
    <!-- Google Font: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="assets/css/style.css" rel="stylesheet">
    <style>
        body {
            background-color: #F7F8F6;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }
        .login-card-wrapper {
            max-width: 960px;
            width: 100%;
            background: #FFFFFF;
            border-radius: 16px;
            box-shadow: 0 15px 40px rgba(23, 59, 53, 0.08);
            border: 1px solid #E7F0EC;
            overflow: hidden;
        }
        .login-banner {
            background: linear-gradient(145deg, #173B35 0%, #2E7465 100%);
            color: #FFFFFF;
            padding: 3rem 2.5rem;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .login-banner::after {
            content: '';
            position: absolute;
            top: -50px;
            right: -50px;
            width: 200px;
            height: 200px;
            background: rgba(214, 184, 117, 0.12);
            border-radius: 50%;
            pointer-events: none;
        }
        .login-form-area {
            padding: 3rem 2.5rem;
        }
        .form-floating > .form-control:focus ~ label {
            color: #2E7465;
        }
        .form-control:focus {
            border-color: #2E7465;
            box-shadow: 0 0 0 0.25rem rgba(46, 116, 101, 0.15);
        }
        .badge-role-demo {
            cursor: pointer;
            transition: all 0.2s ease;
            font-size: 0.78rem;
            padding: 0.4rem 0.75rem;
            border: 1px solid #D2E4DC;
            background-color: #F7F8F6;
            color: #173B35;
            border-radius: 8px;
            font-weight: 500;
        }
        .badge-role-demo:hover {
            background-color: #E7F0EC;
            border-color: #2E7465;
            transform: translateY(-1px);
        }
    </style>
</head>
<body>

<div class="login-card-wrapper">
    <div class="row g-0">
        <!-- Banner Sisi Kiri -->
        <div class="col-lg-5 login-banner d-none d-lg-flex">
            <div>
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="brand-icon-box">
                        <i class="bi bi-file-earmark-check-fill"></i>
                    </div>
                    <div>
                        <div class="fw-bold text-white fs-6">PERSURATAN & TTE</div>
                        <div class="small text-white-50">UAS MPSI 2026</div>
                    </div>
                </div>

                <div class="badge bg-white text-dark-green fw-semibold px-3 py-2 mb-3 rounded-pill">
                    <i class="bi bi-shield-check text-teal me-1"></i> Prototype Akademik
                </div>

                <h3 class="fw-bold text-white mb-3">Pelayanan Persuratan Akademik Terpadu</h3>
                <p class="text-white-50 small mb-4" style="line-height: 1.6;">
                    Sistem informasi persuratan dan simulasi tanda tangan elektronik internal Bagian Akademik Fakultas Ushuluddin, Adab dan Dakwah (FUAD) UINSI Samarinda.
                </p>

                <div class="border-top border-white border-opacity-10 pt-3">
                    <div class="d-flex align-items-center gap-2 small text-white-50 mb-2">
                        <i class="bi bi-check-circle-fill text-gold"></i> Pengajuan Berkas Multi-Step
                    </div>
                    <div class="d-flex align-items-center gap-2 small text-white-50 mb-2">
                        <i class="bi bi-check-circle-fill text-gold"></i> Verifikasi Dokumen & Catatan Revisi
                    </div>
                    <div class="d-flex align-items-center gap-2 small text-white-50">
                        <i class="bi bi-check-circle-fill text-gold"></i> Simulasi TTE & Validasi QR Code
                    </div>
                </div>
            </div>

            <div class="text-white-50 small mt-4 pt-3 border-top border-white border-opacity-10">
                &copy; 2026 FUAD UINSI Samarinda. All rights reserved.
            </div>
        </div>

        <!-- Form Login Sisi Kanan -->
        <div class="col-lg-7 login-form-area d-flex flex-column justify-content-center">
            <div class="mb-4">
                <span class="text-teal text-uppercase fw-semibold small tracking-wide">Selamat Datang</span>
                <h4 class="fw-bold text-dark-green mt-1">Masuk ke Portal Persuratan</h4>
                <p class="text-muted small">Gunakan akun universitas Anda untuk mengakses layanan surat.</p>
            </div>

            <!-- Pesan Notifikasi Flash -->
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger d-flex align-items-center py-2 px-3 small rounded-3 mb-3 border-0 shadow-sm" role="alert">
                    <i class="bi bi-exclamation-triangle-fill fs-5 me-2 flex-shrink-0"></i>
                    <div><?= htmlspecialchars($error) ?></div>
                </div>
            <?php endif; ?>

            <?php if (!empty($success)): ?>
                <div class="alert alert-success d-flex align-items-center py-2 px-3 small rounded-3 mb-3 border-0 shadow-sm" role="alert">
                    <i class="bi bi-check-circle-fill fs-5 me-2 flex-shrink-0"></i>
                    <div><?= htmlspecialchars($success) ?></div>
                </div>
            <?php endif; ?>

            <form action="index.php?page=login" method="POST" id="formLogin" class="needs-validation" novalidate>
                <div class="form-floating mb-3">
                    <input type="text" class="form-control rounded-3" id="username" name="username" placeholder="Username / NIM / NIP" required autocomplete="username">
                    <label for="username"><i class="bi bi-person me-1"></i> Username / NIM / NIP</label>
                </div>

                <div class="form-floating mb-3 position-relative">
                    <input type="password" class="form-control rounded-3" id="password" name="password" placeholder="Password" required autocomplete="current-password">
                    <label for="password"><i class="bi bi-lock me-1"></i> Password</label>
                    <button type="button" class="btn btn-link position-absolute end-0 top-50 translate-middle-y text-secondary text-decoration-none me-2" onclick="togglePasswordVisibility()" style="z-index: 5;" aria-label="Lihat Password">
                        <i class="bi bi-eye" id="togglePasswordIcon"></i>
                    </button>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="rememberMe">
                        <label class="form-check-label small text-muted" for="rememberMe">
                            Ingat saya di perangkat ini
                        </label>
                    </div>
                    <a href="index.php?page=verifikasi" class="small text-teal text-decoration-none fw-medium">
                        <i class="bi bi-qr-code-scan me-1"></i> Verifikasi Dokumen
                    </a>
                </div>

                <button type="submit" class="btn btn-primary-custom w-100 py-2 justify-content-center">
                    <i class="bi bi-box-arrow-in-right"></i> Masuk Sekarang
                </button>
            </form>

            <!-- Akun Demonstrasi Cepat (Quick Demo Switcher) -->
            <div class="mt-4 pt-3 border-top">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="small fw-semibold text-secondary">
                        <i class="bi bi-key-fill text-gold me-1"></i> Akun Cepat Pengujian (Klik untuk isi):
                    </span>
                    <span class="badge bg-light text-muted fw-normal" style="font-size: 0.72rem;">Pass: password123</span>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <button type="button" class="badge-role-demo" onclick="fillLogin('mahasiswa', 'password123')">
                        <i class="bi bi-mortarboard-fill text-teal me-1"></i> Mahasiswa (Pemohon)
                    </button>
                    <button type="button" class="badge-role-demo" onclick="fillLogin('staf', 'password123')">
                        <i class="bi bi-person-badge-fill text-teal me-1"></i> Staf Akademik
                    </button>
                    <button type="button" class="badge-role-demo" onclick="fillLogin('pejabat', 'password123')">
                        <i class="bi bi-pen-fill text-teal me-1"></i> Pejabat (Dekan)
                    </button>
                    <button type="button" class="badge-role-demo" onclick="fillLogin('admin', 'password123')">
                        <i class="bi bi-shield-lock-fill text-teal me-1"></i> Administrator
                    </button>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Bootstrap Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function togglePasswordVisibility() {
    const passwordInput = document.getElementById('password');
    const icon = document.getElementById('togglePasswordIcon');
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        icon.classList.replace('bi-eye', 'bi-eye-slash');
    } else {
        passwordInput.type = 'password';
        icon.classList.replace('bi-eye-slash', 'bi-eye');
    }
}

function fillLogin(username, password) {
    document.getElementById('username').value = username;
    document.getElementById('password').value = password;
}
</script>
</body>
</html>
