<?php
$page = $_GET['page'] ?? 'dashboard';
$action = $_GET['action'] ?? 'index';
?>
<div class="sidebar">
    <div class="d-flex justify-content-end p-3 d-lg-none">
        <button type="button" class="btn-close btn-close-white" onclick="toggleSidebar()"></button>
    </div>
    <div class="text-center mb-4">
        <div class="d-inline-flex align-items-center justify-content-center bg-white text-primary rounded-circle mb-2"
            style="width: 50px; height: 50px;">
            <i class="fas fa-heartbeat fa-lg"></i>
        </div>
        <h4 class="m-0 text-white" style="font-size: 1.5rem;">SIMPUS</h4>
    </div>

    <a href="<?= base_url('?page=dashboard') ?>" class="<?= $page == 'dashboard' ? 'active' : '' ?>">
        <i class="fas fa-tachometer-alt me-3" style="width: 20px; text-align: center;"></i> Dashboard
    </a>

    <?php $role = trim($_SESSION['role'] ?? ''); ?>

    <?php if (in_array($role, ['admin', 'loket', 'poli'])): ?>
        <!-- Data Pasien: Admin needs full CRUD including Trash. Loket needs it for search/edit. Poli needs read? -->
        <a href="<?= base_url('?page=pasien') ?>" class="<?= $page == 'pasien' && $action != 'scan' ? 'active' : '' ?>">
            <i class="fas fa-users me-3" style="width: 20px; text-align: center;"></i> Data Pasien
        </a>
    <?php endif; ?>



    <?php if (in_array($role, ['poli'])): ?>
        <a href="<?= base_url('?page=poli') ?>" class="<?= $page == 'poli' ? 'active' : '' ?>">
            <i class="fas fa-stethoscope me-3" style="width: 20px; text-align: center;"></i> Daftar Antrian
        </a>
    <?php endif; ?>

    <?php if (in_array($role, ['loket'])): ?>
        <a href="<?= base_url('?page=poli') ?>" class="<?= ($page == 'poli' && $action != 'scan') ? 'active' : '' ?>">
            <i class="fas fa-file-medical me-3" style="width: 20px; text-align: center;"></i> Pendaftaran & Antrian
        </a>
    <?php endif; ?>

    <?php if (in_array($role, ['apoteker', 'farmasi'])): ?>
        <a href="<?= base_url('?page=apotek') ?>" class="<?= $page == 'apotek' ? 'active' : '' ?>">
            <i class="fas fa-prescription-bottle-alt me-3" style="width: 20px; text-align: center;"></i> Antrian Resep
        </a>
    <?php endif; ?>

    <?php if (in_array($role, ['apoteker'])): ?>
        <!-- Apotek: Apoteker manages stock and transactions -->
        <a href="<?= base_url('?page=obat') ?>" class="<?= $page == 'obat' ? 'active' : '' ?>">
            <i class="fas fa-pills me-3" style="width: 20px; text-align: center;"></i> Apotek & Obat
        </a>
    <?php endif; ?>

    <?php if (in_array($role, ['apoteker'])): ?>
        <a href="<?= base_url('?page=pembayaran') ?>" class="<?= $page == 'pembayaran' ? 'active' : '' ?>">
            <i class="fas fa-cash-register me-3" style="width: 20px; text-align: center;"></i> Kasir / Pembayaran
        </a>
    <?php endif; ?>

    <?php if (in_array($role, ['perawat'])): ?>
        <a href="<?= base_url('?page=screening') ?>" class="<?= $page == 'screening' ? 'active' : '' ?>">
            <i class="fas fa-notes-medical me-3" style="width: 20px; text-align: center;"></i> Screening Pasien
        </a>
    <?php endif; ?>

    <?php if ($role == 'admin'): ?>
        <a href="<?= base_url('?page=laporan') ?>" class="<?= $page == 'laporan' ? 'active' : '' ?>">
            <i class="fas fa-file-alt me-3" style="width: 20px; text-align: center;"></i> Laporan
        </a>
        <a href="<?= base_url('?page=poli_master') ?>" class="<?= $page == 'poli_master' ? 'active' : '' ?>">
            <i class="fas fa-clinic-medical me-3" style="width: 20px; text-align: center;"></i> Manajemen Poli
        </a>
    <?php endif; ?>

    <hr class="mx-3 my-4">

    <?php if ($role == 'admin'): ?>
        <div class="px-4 mb-2 text-white-50 small text-uppercase fw-bold">User Menu</div>
        <a href="<?= base_url('?page=user') ?>" class="<?= $page == 'user' ? 'active' : '' ?>">
            <i class="fas fa-users-cog me-3" style="width: 20px; text-align: center;"></i> Manajemen User
        </a>
        <a href="<?= base_url('?page=pasien&action=trash') ?>"
            class="<?= ($page == 'pasien' && $action == 'trash') ? 'active' : '' ?>">
            <i class="fas fa-trash-alt me-3" style="width: 20px; text-align: center;"></i> Tempat Sampah
        </a>
    <?php endif; ?>


</div>

<div class="sidebar-overlay" onclick="toggleSidebar()"></div>

<div class="main-content">
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <span class="navbar-brand mb-0 h1 d-flex align-items-center text-truncate"
                style="cursor: pointer; max-width: 70%;" onclick="toggleSidebar()">
                <i class="fas fa-bars me-3 text-muted flex-shrink-0"></i>
                <span class="text-truncate"><?= $title ?? 'Dashboard' ?></span>
            </span>

            <div class="d-flex align-items-center">
                <div class="dropdown">
                    <a href="#"
                        class="d-flex align-items-center text-decoration-none text-dark profile-link dropdown-toggle"
                        id="dropdownUser1" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="me-3 text-end d-none d-md-block">
                            <div class="fw-bold small"><?= $_SESSION['fullname'] ?? 'User' ?></div>
                            <div class="text-muted small" style="font-size: 0.75rem;">
                                <?= ucfirst($_SESSION['role'] ?? 'Guest') ?>
                            </div>
                        </div>
                        <div class="bg-light rounded-circle d-flex align-items-center justify-content-center text-primary fw-bold"
                            style="width: 40px; height: 40px; border: 2px solid #e9ecef;">
                            <?= substr($_SESSION['username'] ?? 'U', 0, 1) ?>
                        </div>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0" aria-labelledby="dropdownUser1"
                        style="border-radius: 12px; margin-top: 10px;">
                        <li><a class="dropdown-item py-2" href="<?= base_url('?page=profile') ?>"><i
                                    class="fas fa-user-circle me-2 text-primary"></i> Profile Settings</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item py-2 text-danger" href="#" onclick="confirmLogout(event)"><i
                                    class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
                    </ul>

                    <script>
                        function confirmLogout(e) {
                            e.preventDefault();
                            Swal.fire({
                                title: 'Keluar Aplikasi?',
                                text: "Anda harus login ulang untuk masuk kembali.",
                                icon: 'warning',
                                showCancelButton: true,
                                confirmButtonColor: '#d33',
                                cancelButtonColor: '#3085d6',
                                confirmButtonText: 'Ya, Keluar!',
                                cancelButtonText: 'Batal'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    window.location.href = '<?= base_url('?page=auth&action=logout') ?>';
                                }
                            })
                        }
                    </script>
                </div>
            </div>
        </div>
    </nav>