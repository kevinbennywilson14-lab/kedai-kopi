<footer class="footer">
    <p>&copy; <?= date('Y') ?> Kedai Kopi Mantap - All Rights Reserved</p>
    <small>Admin Panel v1.0</small>
</footer>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php if(isset($_SESSION['swal_success'])): ?>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        Swal.fire({
            title: 'Berhasil!',
            text: '<?= $_SESSION['swal_success'] ?>',
            icon: 'success',
            confirmButtonColor: '#6b4e31',
            confirmButtonText: 'OK'
        });
    });
</script>
<?php unset($_SESSION['swal_success']); endif; ?>

</body>
</html>