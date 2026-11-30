<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Auto-tutup alert setelah 4 detik
document.addEventListener('DOMContentLoaded', function () {
    const alerts = document.querySelectorAll('.alert-sukses, .alert-gagal, .alert-warning-spk');
    alerts.forEach(function (el) {
        setTimeout(function () {
            el.style.transition = 'opacity 0.5s ease';
            el.style.opacity = '0';
            setTimeout(function () { el.style.display = 'none'; }, 500);
        }, 4000);
    });
});
</script>
</body>
</html>