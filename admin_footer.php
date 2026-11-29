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
</body>
</html>
