<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold text-dark mb-0">Pengaturan Profil</h3>
        <p class="text-muted small mb-0">Kelola informasi akun dan keamanan</p>
    </div>
    <a href="<?= base_url('?page=dashboard') ?>" class="btn btn-outline-secondary rounded-pill px-4">
        <i class="fas fa-arrow-left me-2"></i> Kembali
    </a>
</div>

<?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show shadow-sm rounded-3 border-0" role="alert">
        <div class="d-flex align-items-center">
            <i class="fas fa-check-circle me-2 fs-4"></i>
            <div>
                <strong>Berhasil!</strong> Profil Anda telah diperbarui.
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<div class="row">
    <!-- Left Column: Profile Card -->
    <div class="col-lg-4 mb-4">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body text-center p-5">
                <div class="mb-4">
                    <div class="d-inline-flex align-items-center justify-content-center bg-primary-subtle text-primary rounded-circle shadow-sm"
                        style="width: 120px; height: 120px; font-size: 48px;">
                        <?= substr(strtoupper($user['username']), 0, 1) ?>
                    </div>
                </div>

                <h4 class="fw-bold text-dark mb-1"><?= $user['fullname'] ?></h4>
                <p class="text-muted mb-3"><?= strtoupper($user['role']) ?></p>

                <div class="d-flex justify-content-center gap-2 mb-4">
                    <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2">
                        <i class="fas fa-circle me-1 small"></i> Akun Aktif
                    </span>
                </div>

                <hr class="text-muted opacity-25">

                <div class="row text-start mt-4">
                    <div class="col-6 mb-3">
                        <small class="text-muted d-block small fw-bold text-uppercase">Username</small>
                        <span class="text-dark fw-medium"><?= $user['username'] ?></span>
                    </div>
                    <div class="col-6 mb-3">
                        <small class="text-muted d-block small fw-bold text-uppercase">Bergabung</small>
                        <span class="text-dark fw-medium">
                            <?= isset($user['created_at']) ? date('M Y', strtotime($user['created_at'])) : '-' ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Edit Form -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-0 pt-4 pb-0 px-4">
                <h5 class="fw-bold mb-1">Edit Informasi</h5>
                <p class="text-muted small mb-0">Perbarui detail pribadi Anda di bawah ini.</p>
            </div>
            <div class="card-body p-4">
                <form action="<?= base_url('?page=profile&action=update') ?>" method="POST">

                    <div class="mb-4">
                        <label for="fullname" class="form-label fw-bold small text-muted text-uppercase">Nama
                            Lengkap</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i
                                    class="fas fa-user-edit"></i></span>
                            <input type="text" class="form-control bg-light border-start-0 ps-0" name="fullname"
                                id="fullname" value="<?= $user['fullname'] ?>" required
                                placeholder="Masukkan nama lengkap Anda">
                        </div>
                    </div>

                    <div class="card bg-light border-0 rounded-3 p-3 mb-4">
                        <div class="d-flex align-items-center mb-3">
                            <div class="text-primary me-3">
                                <i class="fas fa-shield-alt fa-2x"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0">Keamanan Akun</h6>
                                <small class="text-muted">Ubah password jika diperlukan.</small>
                            </div>
                        </div>

                        <div class="mb-2">
                            <label for="password" class="form-label fw-bold small text-muted text-uppercase">Password
                                Baru</label>
                            <input type="password" class="form-control" name="password" id="password"
                                placeholder="Biarkan kosong jika tidak ingin mengubah">
                            <small class="text-muted d-block mt-2">
                                <i class="fas fa-info-circle me-1"></i> Minimal 8 karakter, kombinasi huruf & angka.
                            </small>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end pt-2">
                        <button type="submit" class="btn btn-primary rounded-pill px-5 shadow-sm">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>