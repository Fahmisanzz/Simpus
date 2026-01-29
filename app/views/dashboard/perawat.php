<div class="row mb-4 align-items-center">
    <div class="col-md-6">
        <h2 class="fw-bold text-dark mb-0">Dashboard Perawat</h2>
        <p class="text-muted small mb-0">Selamat datang,
            <?= $_SESSION['fullname'] ?>
        </p>
    </div>
    <div class="col-md-6 text-md-end">
        <span class="badge bg-white text-primary shadow-sm p-2 px-3 rounded-pill">
            <i class="fas fa-calendar-alt me-1"></i>
            <?= date('d M Y') ?>
        </span>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Stat Card: Menunggu Screening -->
    <div class="col-md-6 col-lg-4">
        <div class="card border-0 shadow-sm overflow-hidden h-100" style="border-radius: 15px;">
            <div class="card-body p-4 position-relative">
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-warning bg-opacity-10 text-warning rounded-circle p-3 me-3">
                        <i class="fas fa-user-clock fa-2x"></i>
                    </div>
                    <div>
                        <h6 class="text-muted text-uppercase small fw-bold mb-1">Menunggu Screening</h6>
                        <h2 class="fw-bold mb-0 text-dark">
                            <?= $countMenunggu ?>
                        </h2>
                    </div>
                </div>
                <div class="progress" style="height: 5px;">
                    <div class="progress-bar bg-warning" role="progressbar" style="width: 75%"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stat Card: Selesai Screening (Today) -->
    <div class="col-md-6 col-lg-4">
        <div class="card border-0 shadow-sm overflow-hidden h-100" style="border-radius: 15px;">
            <div class="card-body p-4 position-relative">
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-success bg-opacity-10 text-success rounded-circle p-3 me-3">
                        <i class="fas fa-check-circle fa-2x"></i>
                    </div>
                    <div>
                        <h6 class="text-muted text-uppercase small fw-bold mb-1">Sudah Screening</h6>
                        <h2 class="fw-bold mb-0 text-dark">
                            <?= $countSelesai ?>
                        </h2>
                    </div>
                </div>
                <div class="progress" style="height: 5px;">
                    <div class="progress-bar bg-success" role="progressbar" style="width: 100%"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Queue Table -->
<div class="card border-0 shadow-sm" style="border-radius: 20px;">
    <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
        <h5 class="fw-bold mb-0 text-dark"><i class="fas fa-list-ul me-2 text-primary"></i> Antrian Perlu Screening</h5>
        <a href="<?= base_url('?page=screening') ?>" class="btn btn-primary btn-sm rounded-pill px-3">
            Lihat Semua <i class="fas fa-arrow-right ms-1"></i>
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light text-secondary text-uppercase small fw-bold">
                    <tr>
                        <th class="px-4 py-3 border-0">No Antrian</th>
                        <th class="py-3 border-0">Pasien</th>
                        <th class="py-3 border-0">Poli Tujuan</th>
                        <th class="py-3 border-0 text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($listMenunggu)): ?>
                        <tr>
                            <td colspan="4" class="text-center py-5">
                                <p class="text-muted fw-bold mb-0">Tidak ada antrian waiting screening saat ini</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($listMenunggu as $row): ?>
                            <tr>
                                <td class="px-4 fw-bold text-primary">
                                    <?= $row['no_antrian'] ?>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">
                                        <?= $row['nama'] ?>
                                    </div>
                                    <small class="text-muted">
                                        <?= $row['no_rm'] ?>
                                    </small>
                                </td>
                                <td>
                                    <span class="badge bg-info bg-opacity-10 text-info border border-info rounded-pill px-3">
                                        <?= $row['nama_poli'] ?>
                                    </span>
                                </td>
                                <td class="text-end pe-4">
                                    <a href="<?= base_url('?page=screening&action=create&id=' . $row['id']) ?>"
                                        class="btn btn-warning btn-sm fw-bold shadow-sm text-dark">
                                        <i class="fas fa-stethoscope me-1"></i> Input Screening
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    // Auto Refresh every 30 seconds
    setTimeout(function () {
        window.location.reload(1);
    }, 30000);
</script>