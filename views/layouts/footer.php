<?php
/**
 * Komponen Footer Layout
 * Sistem Informasi Persuratan dan TTE FUAD UINSI Samarinda
 */

defined('APP_INIT') or die('Akses langsung ditolak');
?>
        </main> <!-- End of content-body -->

        <!-- Footer Copyright -->
        <footer class="py-3 px-4 bg-white border-top text-secondary small d-flex flex-column flex-md-row justify-content-between align-items-center">
            <div>
                &copy; <?= date('Y') ?> <strong>Bagian Akademik FUAD</strong> — UINSI Samarinda. Hak Cipta Dilindungi
            </div>
            <div class="mt-2 mt-md-0 d-flex align-items-center gap-3">
                <span class="badge bg-light text-muted border">Prototype UAS MPSI</span>
                <span class="text-muted">v2.0</span>
            </div>
        </footer>
    </div> <!-- End of app-main -->
</div> <!-- End of app-wrapper -->

<!-- Toast Notification Container -->
<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1090;">
    <div id="appToast" class="toast align-items-center border-0 shadow-lg" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body d-flex align-items-center gap-2" id="toastMessage">
                <!-- Diisi via JavaScript showToast() -->
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>

<!-- Bootstrap 5.3.3 Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Custom Application Script -->
<script src="assets/js/script.js"></script>
</body>
</html>
