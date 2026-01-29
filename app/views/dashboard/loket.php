<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold text-dark mb-0">Dashboard Loket</h3>
        <p class="text-muted small mb-0">Overview pendaftaran dan antrian hari ini</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= base_url('?page=pasien&action=create') ?>" class="btn btn-primary rounded-pill px-4">
            <i class="fas fa-user-plus me-2"></i> Pasien Baru
        </a>
        <a href="<?= base_url('?page=poli&action=create') ?>" class="btn btn-success rounded-pill px-4">
            <i class="fas fa-file-medical me-2"></i> Pendaftaran Poli
        </a>
    </div>
</div>

<!-- Quick Actions / Search -->
<!-- Quick Actions / Search -->
<div class="card shadow-sm border-0 rounded-4 mb-4">
    <div class="card-body p-3">
        <form action="<?= base_url('?page=pasien') ?>" method="GET" class="d-flex gap-2">
            <input type="hidden" name="page" value="pasien">
            <div class="input-group">
                <span class="input-group-text bg-light border-0"><i class="fas fa-search text-muted"></i></span>
                <input type="text" name="search" class="form-control bg-light border-0"
                    placeholder="Cari Pasien (Nama / No RM / NIK) untuk pendaftaran..." required>
                <button class="btn btn-primary px-4" type="submit">Cari</button>
            </div>
        </form>
    </div>
</div>

<!-- Stats Cards (Compact) -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 h-100 bg-primary-subtle overflow-hidden">
            <div class="card-body p-3 d-flex align-items-center">
                <div class="bg-primary text-white rounded-4 p-3 me-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                    <i class="fas fa-users fa-lg"></i>
                </div>
                <div>
                    <h6 class="text-primary-emphasis small text-uppercase fw-bold mb-0">Total Hari Ini</h6>
                    <h3 class="fw-bold text-primary mb-0"><?= $total ?? 0 ?></h3>
                </div>
                <div class="ms-auto">
                    <span class="badge bg-primary bg-opacity-25 text-primary rounded-pill"><i class="fas fa-chart-line"></i></span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 h-100 bg-warning-subtle overflow-hidden">
            <div class="card-body p-3 d-flex align-items-center">
                <div class="bg-warning text-dark rounded-4 p-3 me-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                    <i class="fas fa-clock fa-lg"></i>
                </div>
                <div>
                    <h6 class="text-dark small text-uppercase fw-bold mb-0">Antrian</h6>
                    <h3 class="fw-bold text-dark mb-0"><?= $menunggu ?? 0 ?></h3>
                </div>
                <div class="ms-auto">
                    <span class="badge bg-warning bg-opacity-25 text-dark rounded-pill"><i class="fas fa-stopwatch"></i></span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 h-100 bg-success-subtle overflow-hidden">
            <div class="card-body p-3 d-flex align-items-center">
                <div class="bg-success text-white rounded-4 p-3 me-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                    <i class="fas fa-check-circle fa-lg"></i>
                </div>
                <div>
                    <h6 class="text-success-emphasis small text-uppercase fw-bold mb-0">Selesai</h6>
                    <h3 class="fw-bold text-success mb-0"><?= $selesai ?? 0 ?></h3>
                </div>
                <div class="ms-auto">
                    <span class="badge bg-success bg-opacity-25 text-success rounded-pill"><i class="fas fa-thumbs-up"></i></span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Antrian Terbaru Table -->
<div class="card shadow-sm border-0 rounded-4">
    <div class="card-header bg-white border-0 pt-4 pb-0 px-4 d-flex justify-content-between align-items-center">
        <div>
            <h5 class="fw-bold mb-1">Pendaftaran Terbaru</h5>
            <p class="text-muted small mb-0">Pasien yang baru saja mendaftar ke poli.</p>
        </div>
        <a href="<?= base_url('?page=poli') ?>" class="btn btn-sm btn-outline-primary rounded-pill">
            Lihat Semua <i class="fas fa-arrow-right ms-1"></i>
        </a>
    </div>
    <div class="card-body px-0">
        <?php if (!empty($latestQueues)): ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">No Antrian</th>
                            <th>Pasien</th>
                            <th>Poli Tujuan</th>
                            <th>Waktu Daftar</th>
                            <th>Status</th>
                            <th class="pe-4 text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($latestQueues as $q): ?>
                            <tr>
                                <td class="ps-4">
                                    <span class="badge bg-primary fs-6"><?= $q['no_antrian'] ?></span>
                                </td>
                                <td>
                                    <div class="fw-bold"><?= $q['nama'] ?></div>
                                    <small class="text-muted"><?= $q['no_rm'] ?></small>
                                </td>
                                <td>
                                    <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle">
                                        <?= $q['nama_poli'] ?>
                                    </span>
                                </td>
                                <td>
                                    <i class="far fa-clock text-muted me-1"></i>
                                    <?= date('H:i', strtotime($q['created_at'])) ?>
                                </td>
                                <td>
                                    <?php
                                    $statusClass = 'bg-secondary';
                                    if ($q['status'] == 'menunggu' || $q['status'] == 'menunggu_dokter')
                                        $statusClass = 'bg-warning text-dark';
                                    if ($q['status'] == 'diperiksa')
                                        $statusClass = 'bg-info text-white';
                                    if ($q['status'] == 'selesai')
                                        $statusClass = 'bg-success text-white';
                                    ?>
                                    <span class="badge <?= $statusClass ?> rounded-pill text-uppercase"
                                        style="font-size: 0.7rem;">
                                        <?= str_replace('_', ' ', $q['status']) ?>
                                    </span>
                                </td>
                                <td class="pe-4 text-end">
                                    <a href="<?= base_url('?page=pasien&action=view&id=' . $q['id_pasien']) ?>"
                                        class="btn btn-sm btn-light text-primary" data-bs-toggle="tooltip" title="Lihat Pasien">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <img src="<?= base_url('assets/img/no-data.svg') ?>" alt="Empty" style="width: 100px; opacity: 0.5;"
                    onerror="this.style.display='none'; this.nextElementSibling.innerHTML='<i class=\'fas fa-inbox fa-3x text-muted mb-3\'></i>';">
                <p class="text-muted mt-3">Belum ada pendaftaran hari ini.</p>
                <a href="<?= base_url('?page=poli&action=create') ?>" class="btn btn-primary btn-sm mt-2">Daftarkan
                    Pasien</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
    // Auto Refresh every 30 seconds
    setTimeout(function () {
        window.location.reload(1);
    }, 30000);
</script>