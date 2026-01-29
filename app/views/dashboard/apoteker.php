<div class="row align-items-center mb-4">
    <div class="col-md-6">
        <h3 class="fw-bold mb-1 text-dark">Dashboard Apoteker</h3>
        <p class="text-muted mb-0">Overview aktivitas apotek dan kasir hari ini.</p>
    </div>
    <div class="col-md-6 text-md-end mt-3 mt-md-0">
        <a href="<?= base_url('?page=obat') ?>" class="btn btn-outline-primary shadow-sm me-2 rounded-pill px-4">
            <i class="fas fa-pills me-2"></i> Stok Obat
        </a>
        <a href="<?= base_url('?page=pembayaran') ?>" class="btn btn-primary shadow-sm rounded-pill px-4">
            <i class="fas fa-cash-register me-2"></i> Kasir
        </a>
    </div>
</div>

<!-- Stats Statistics Cards -->
<div class="row g-4 mb-4">
    <!-- Card 1: Pending Bills (Action Needed) -->
    <div class="col-md-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100"
            style="border-radius: 16px; background: linear-gradient(135deg, #fff 0%, #fff7ed 100%); border-left: 5px solid #f97316;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="text-secondary fw-bold small text-uppercase mb-0">Belum Bayar</h6>
                    <div class="icon-circle bg-warning bg-opacity-10 text-warning d-flex align-items-center justify-content-center rounded-circle"
                        style="width: 40px; height: 40px;">
                        <i class="fas fa-file-invoice-dollar"></i>
                    </div>
                </div>
                <h2 class="fw-bold text-dark mb-1"><?= number_format($pendingCount) ?></h2>
                <span class="text-muted small"><i class="fas fa-clock me-1 text-warning"></i> Menunggu pembayaran</span>
            </div>
        </div>
    </div>

    <!-- Card 2: Today's Income -->
    <div class="col-md-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100"
            style="border-radius: 16px; background: linear-gradient(135deg, #fff 0%, #f0fdf4 100%); border-left: 5px solid #22c55e;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="text-secondary fw-bold small text-uppercase mb-0">Omset Hari Ini</h6>
                    <div class="icon-circle bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center rounded-circle"
                        style="width: 40px; height: 40px;">
                        <i class="fas fa-chart-line"></i>
                    </div>
                </div>
                <h4 class="fw-bold text-dark mb-1">Rp <?= number_format($incomeToday ?? 0, 0, ',', '.') ?></h4>
                <span class="text-muted small"><i class="fas fa-check-circle me-1 text-success"></i>
                    <?= $processedToday ?? 0 ?> Transaksi lunas</span>
            </div>
        </div>
    </div>

    <!-- Card 3: Low Stock Alert -->
    <div class="col-md-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100"
            style="border-radius: 16px; background: linear-gradient(135deg, #fff 0%, #fef2f2 100%); border-left: 5px solid #ef4444;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="text-secondary fw-bold small text-uppercase mb-0">Stok Menipis</h6>
                    <div class="icon-circle bg-danger bg-opacity-10 text-danger d-flex align-items-center justify-content-center rounded-circle"
                        style="width: 40px; height: 40px;">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                </div>
                <h2 class="fw-bold text-dark mb-1"><?= number_format($lowStockCount ?? 0) ?></h2>
                <span class="text-muted small text-danger fw-bold">Segera restock!</span>
            </div>
        </div>
    </div>

    <!-- Card 4: Shortcut / Time -->
    <div class="col-md-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100 bg-primary text-white"
            style="border-radius: 16px; background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%);">
            <div class="card-body d-flex flex-column justify-content-center align-items-center text-center">
                <h6 class="text-white-50 text-uppercase small fw-bold mb-2">Tanggal Hari Ini</h6>
                <h3 class="fw-bold mb-0"><?= date('d M Y') ?></h3>
                <p class="mb-0 text-white-50 small mt-1"><?= date('l') ?></p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Left Col: Monthly Chart -->
    <div class="col-lg-8 mb-4">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 16px;">
            <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold text-dark mb-0"><i class="fas fa-chart-area me-2 text-primary"></i>Tren Pendapatan (7
                    Hari Terakhir)</h6>
            </div>
            <div class="card-body px-4 pb-4">
                <div style="height: 300px; position: relative;">
                    <canvas id="incomeChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Col: Recent Transactions -->
    <div class="col-lg-4 mb-4">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 16px;">
            <div class="card-header bg-white border-0 py-3 px-4 bg-transparent">
                <h6 class="fw-bold text-dark mb-0"><i class="fas fa-receipt me-2 text-warning"></i>Tagihan Pending</h6>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    <?php if (empty($pendingList)): ?>
                        <div class="text-center py-5">
                            <i class="fas fa-check-circle fa-3x text-light mb-3"></i>
                            <p class="text-muted fw-bold">Semua tagihan lunas!</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($pendingList as $row): ?>
                            <div class="list-group-item border-light px-4 py-3">
                                <div class="d-flex w-100 justify-content-between align-items-center mb-1">
                                    <h6 class="mb-0 fw-bold text-dark text-truncate" style="max-width: 150px;">
                                        <?= $row['nama'] ?></h6>
                                    <small class="text-muted"><?= date('H:i', strtotime($row['created_at'])) ?></small>
                                </div>
                                <p class="mb-2 small text-secondary">
                                    RM: <?= $row['no_rm'] ?>
                                </p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="fw-bold text-danger fs-6">Rp
                                        <?= number_format($row['total_biaya'], 0, ',', '.') ?></span>
                                    <a href="<?= base_url('?page=pembayaran&action=show&id=' . $row['id']) ?>"
                                        class="btn btn-sm btn-outline-success rounded-pill px-3 fw-bold"
                                        style="font-size: 0.75rem;">
                                        Bayar <i class="fas fa-arrow-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
            <div class="card-footer bg-white border-0 text-center py-3">
                <a href="<?= base_url('?page=pembayaran') ?>" class="text-decoration-none fw-bold small">Lihat Semua
                    Transaksi</a>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // Auto Refresh
    setTimeout(function () {
        window.location.reload(1);
    }, 60000); // Changed to 60s to avoid annoying refreshes during view

    // Income Chart
    const ctxIncome = document.getElementById('incomeChart').getContext('2d');

    // Gradient
    let gradient = ctxIncome.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, 'rgba(79, 70, 229, 0.4)');
    gradient.addColorStop(1, 'rgba(79, 70, 229, 0.0)');

    new Chart(ctxIncome, {
        type: 'line',
        data: {
            labels: <?= json_encode($chartLabels ?? []) ?>,
            datasets: [{
                label: 'Pendapatan (Rp)',
                data: <?= json_encode($chartValues ?? []) ?>,
                backgroundColor: gradient,
                borderColor: '#4f46e5',
                borderWidth: 2,
                pointBackgroundColor: '#ffffff',
                pointBorderColor: '#4f46e5',
                pointBorderWidth: 2,
                pointRadius: 4,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function (context) {
                            let label = context.dataset.label || '';
                            if (label) {
                                label += ': ';
                            }
                            if (context.parsed.y !== null) {
                                label += new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format(context.parsed.y);
                            }
                            return label;
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { borderDash: [2, 4], color: '#f3f4f6', drawBorder: false },
                    ticks: { callback: function (value) { return 'Rp ' + (value / 1000) + 'k'; }, font: { size: 11 }, color: '#9ca3af' }
                },
                x: {
                    grid: { display: false, drawBorder: false },
                    ticks: { font: { size: 11 }, color: '#9ca3af' }
                }
            }
        }
    });
</script>