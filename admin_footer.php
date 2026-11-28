        </main>

        <footer class="admin-footer">
            <div>&copy; <?php echo date('Y'); ?> GSRTC Bus Booking System &bull; Administrator Panel</div>
            <div>Operations &amp; Fleet Console</div>
        </footer>
    </div>
</div>

<?php echo render_toast_payload(); ?>

<script src="js/jquery.min.js"></script>
<script src="js/popper.min.js"></script>
<script src="js/bootstrap.bundle.min.js"></script>
<script src="js/gsrtc-ui.js?v=<?php echo (int)@filemtime(__DIR__ . '/js/gsrtc-ui.js'); ?>"></script>
<script>
(function () {
    var shell = document.getElementById('adminShell');
    var toggleBtn = document.getElementById('adminSidebarToggle');
    var backdrop = document.getElementById('adminBackdrop');

    if (toggleBtn && shell) {
        toggleBtn.addEventListener('click', function () {
            if (window.innerWidth <= 991) {
                shell.classList.toggle('is-mobile-open');
                if (backdrop) {
                    backdrop.classList.toggle('is-open', shell.classList.contains('is-mobile-open'));
                }
            } else {
                shell.classList.toggle('is-collapsed');
            }
        });
    }

    if (backdrop && shell) {
        backdrop.addEventListener('click', function () {
            shell.classList.remove('is-mobile-open');
            backdrop.classList.remove('is-open');
        });
    }
})();
</script>
</body>
</html>
