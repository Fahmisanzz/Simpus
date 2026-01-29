<!-- Welcome Header -->
<div class="row mb-4 align-items-center">
    <div class="col-md-6">
        <h2 class="fw-bold text-dark mb-0">Dashboard Poliklinik</h2>
        <p class="text-muted small mb-0">Statistik antrian & pasien hari ini</p>
    </div>
    <div class="col-md-6 text-md-end">
        <a href="<?= base_url('?page=poli') ?>" class="btn btn-primary shadow-sm rounded-pill px-4 fw-bold">
            <i class="fas fa-list-ul me-2"></i> Lihat Semua Antrian
        </a>
    </div>
</div>

<!-- Stats Cards -->
<!-- Stats Cards (Compact) -->
<div class="row g-3 mb-4">
    <!-- Waiting Card -->
    <div class="col-md-6 col-xl-4">
        <div class="card border-0 shadow-sm rounded-4 h-100 bg-primary-subtle overflow-hidden">
            <div class="card-body p-3 d-flex align-items-center">
                <div class="bg-primary text-white rounded-4 p-3 me-3 d-flex align-items-center justify-content-center"
                    style="width: 50px; height: 50px;">
                    <i class="fas fa-user-clock fa-lg"></i>
                </div>
                <div>
                    <h6 class="text-primary-emphasis small text-uppercase fw-bold mb-0">Pasien Menunggu</h6>
                    <h3 class="fw-bold text-primary mb-0"><?= $queueCount ?? 0 ?></h3>
                </div>
                <div class="ms-auto">
                    <span class="badge bg-primary bg-opacity-25 text-primary rounded-pill"><i
                            class="fas fa-hourglass-half"></i></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Done Card -->
    <div class="col-md-6 col-xl-4">
        <div class="card border-0 shadow-sm rounded-4 h-100 bg-success-subtle overflow-hidden">
            <div class="card-body p-3 d-flex align-items-center">
                <div class="bg-success text-white rounded-4 p-3 me-3 d-flex align-items-center justify-content-center"
                    style="width: 50px; height: 50px;">
                    <i class="fas fa-check-circle fa-lg"></i>
                </div>
                <div>
                    <h6 class="text-success-emphasis small text-uppercase fw-bold mb-0">Selesai Diperiksa</h6>
                    <h3 class="fw-bold text-success mb-0"><?= $done ?? 0 ?></h3>
                </div>
                <div class="ms-auto">
                    <span class="badge bg-success bg-opacity-25 text-success rounded-pill"><i
                            class="fas fa-thumbs-up"></i></span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Priority Waiting List -->
<div class="card border-0 shadow-lg" style="border-radius: 20px;">
    <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
        <h5 class="fw-bold mb-0 text-dark">
            <i class="fas fa-stopwatch me-2 text-warning"></i> Daftar Tunggu (Prioritas)
        </h5>
        <span class="badge bg-light text-dark border px-3 py-2 rounded-pill small">5 Teratas</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="border-collapse: separate; border-spacing: 0;">
                <thead class="bg-light text-secondary text-uppercase small fw-bold">
                    <tr>
                        <th class="px-4 py-3 border-0">Waktu</th>
                        <th class="py-3 border-0">Pasien</th>
                        <th class="py-3 border-0">Poli</th>
                        <th class="px-4 py-3 border-0 text-end">Aksi Cepat</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($waitingList)): ?>
                        <tr>
                            <td colspan="4" class="text-center py-5">
                                <img src="https://cdni.iconscout.com/illustration/premium/thumb/sleeping-doctor-2130357-1800922.png"
                                    alt="Relax" style="max-height: 120px; opacity: 0.7;">
                                <p class="text-muted mt-3 fw-bold">Semua aman! Tidak ada antrian.</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($waitingList as $row): ?>
                            <tr class="border-bottom border-light">
                                <td class="px-4">
                                    <div class="fw-bold text-dark"><?= date('H:i', strtotime($row['created_at'])) ?></div>
                                    <small class="text-muted">WIB</small>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-initial rounded-circle bg-warning text-dark fw-bold d-flex justify-content-center align-items-center me-3 shadow-sm"
                                            style="width: 40px; height: 40px;">
                                            <?= strtoupper(substr($row['nama'], 0, 1)) ?>
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark"><?= $row['nama'] ?></div>
                                            <div class="d-flex gap-2 align-items-center mt-1">
                                                <small
                                                    class="text-muted bg-light px-2 py-0 rounded-pill border"><?= $row['no_rm'] ?></small>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span
                                        class="badge bg-light text-primary border border-primary shadow-sm px-3 py-2 rounded-pill">
                                        <?= $row['nama_poli'] ?>
                                    </span>
                                </td>
                                <td class="px-4 text-end">
                                    <a href="<?= base_url('?page=poli&action=panggil&id=' . $row['id']) ?>"
                                        class="btn btn-sm btn-outline-warning fw-bold me-2 shadow-sm rounded-pill px-3">
                                        <i class="fas fa-bullhorn me-1"></i> Panggil
                                    </a>
                                    <a href="<?= base_url('?page=poli&action=periksa&id=' . $row['id']) ?>"
                                        class="btn btn-sm btn-primary fw-bold shadow-sm rounded-pill px-3">
                                        Periksa <i class="fas fa-arrow-right ms-1"></i>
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