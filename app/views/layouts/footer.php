</div> <!-- End Main Content -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function toggleSidebar() {
        document.querySelector('.sidebar').classList.toggle('show');
        document.querySelector('.sidebar-overlay').classList.toggle('show');
    }

    <?php
    // Check for Flash Messages
    // We need to ensure App\Core\Flasher is loaded or available. 
    // Since this is a view included by controller, use fully qualified name or ensure loaded.
    $flash = App\Core\Flasher::flash();
    if ($flash): ?>
            Swal.fire({
                icon: '<?= $flash['status'] ?>', // success, error, warning, info, question
                title: '<?= $flash['title'] ?: ucfirst($flash['status']) ?>',
                text: '<?= $flash['message'] ?>',
                timer: 3000,
                showConfirmButton: false
            });
    <?php endif; ?>
</script>
</body>

</html>