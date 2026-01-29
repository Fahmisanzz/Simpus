<div class="row align-items-center mb-4">
    <div class="col-md-7">
        <h3 class="fw-bold mb-1 text-dark">Dashboard Overview</h3>
        <p class="text-muted mb-0">Ringkasan aktivitas operasional puskesmas.</p>
    </div>
    <div class="col-md-5 text-md-end mt-3 mt-md-0">
        <div class="btn-group shadow-sm rounded-pill" role="group" aria-label="Period Filter">
            <a href="<?= base_url('?page=dashboard&period=day') ?>"
                class="btn btn-outline-primary btn-sm px-3 rounded-start-pill <?= ($period == 'day') ? 'active' : '' ?>">Hari
                Ini</a>
            <a href="<?= base_url('?page=dashboard&period=week') ?>"
                class="btn btn-outline-primary btn-sm px-3 <?= ($period == 'week') ? 'active' : '' ?>">Minggu Ini</a>
            <a href="<?= base_url('?page=dashboard&period=month') ?>"
                class="btn btn-outline-primary btn-sm px-3 rounded-end-pill <?= ($period == 'month') ? 'active' : '' ?>">Bulan
                Ini</a>
        </div>
    </div>
</div>

<!-- Stats Statistics Cards -->
<div class="row g-4 mb-4">
    <!-- Card 1: Total Patients -->
    <div class="col-md-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100"
            style="border-radius: 16px; background: linear-gradient(135deg, #fff 0%, #eff6ff 100%); border-bottom: 4px solid #3b82f6;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="text-secondary fw-bold small text-uppercase mb-0">Total Pasien</h6>
                    <div class="icon-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center rounded-circle"
                        style="width: 40px; height: 40px;">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
                <h2 class="fw-bold text-dark mb-1"><?= number_format($totalPasien) ?></h2>
                <span class="text-muted small">Terdaftar dalam sistem</span>
            </div>
        </div>
    </div>

    <!-- Card 2: Visits Today -->
    <div class="col-md-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100"
            style="border-radius: 16px; background: linear-gradient(135deg, #fff 0%, #ecfdf5 100%); border-bottom: 4px solid #10b981;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="text-secondary fw-bold small text-uppercase mb-0">Kunjungan Hari Ini</h6>
                    <div class="icon-circle bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center rounded-circle"
                        style="width: 40px; height: 40px;">
                        <i class="fas fa-clipboard-check"></i>
                    </div>
                </div>
                <h2 class="fw-bold text-dark mb-1"><?= number_format($kunjunganHariIni) ?></h2>
                <span class="text-muted small">Pasien datang berobat</span>
            </div>
        </div>
    </div>

    <!-- Card 3: BPJS Patients (Period) -->
    <div class="col-md-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100"
            style="border-radius: 16px; background: linear-gradient(135deg, #fff 0%, #f0fdfa 100%); border-bottom: 4px solid #14b8a6;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="text-secondary fw-bold small text-uppercase mb-0">Pasien BPJS</h6>
                    <div class="icon-circle bg-info bg-opacity-10 text-info d-flex align-items-center justify-content-center rounded-circle"
                        style="width: 40px; height: 40px;">
                        <i class="fas fa-id-card"></i>
                    </div>
                </div>
                <h2 class="fw-bold text-dark mb-1"><?= number_format($bpjsCount) ?></h2>
                <span class="text-muted small">Periode ini</span>
            </div>
        </div>
    </div>

    <!-- Card 4: General Patients (Period) -->
    <div class="col-md-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100"
            style="border-radius: 16px; background: linear-gradient(135deg, #fff 0%, #fffbeb 100%); border-bottom: 4px solid #f59e0b;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="text-secondary fw-bold small text-uppercase mb-0">Pasien Umum</h6>
                    <div class="icon-circle bg-warning bg-opacity-10 text-warning d-flex align-items-center justify-content-center rounded-circle"
                        style="width: 40px; height: 40px;">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                </div>
                <h2 class="fw-bold text-dark mb-1"><?= number_format($nonBpjsCount) ?></h2>
                <span class="text-muted small">Periode ini</span>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Main Chart -->
    <div class="col-lg-8 mb-4">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 16px;">
            <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold text-dark mb-0"><i class="fas fa-chart-bar me-2 text-primary"></i>Statistik Kunjungan
                </h6>
            </div>
            <div class="card-body px-4 pb-4">
                <div style="height: 320px; position: relative;">
                    <canvas id="weeklyChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Links & Ratio -->
    <div class="col-lg-4 mb-4">
        <!-- Ratio Chart -->
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 16px;">
            <div class="card-header bg-white border-0 py-3 px-4">
                <h6 class="fw-bold text-dark mb-0">Rasio Pasien (Periode Ini)</h6>
            </div>
            <div class="card-body text-center p-4">
                <div style="height: 200px; position: relative; margin: 0 auto;">
                    <canvas id="bpjsChart"></canvas>
                </div>
                <div class="mt-3 d-flex justify-content-center gap-3">
                    <span class="badge bg-light text-dark border px-3 py-2 rounded-pill"><i
                            class="fas fa-circle text-info me-1"></i> BPJS</span>
                    <span class="badge bg-light text-dark border px-3 py-2 rounded-pill"><i
                            class="fas fa-circle text-warning me-1"></i> Umum</span>
                </div>
            </div>
        </div>


    </div>
</div>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // Data from Controller
    const weeklyLabels = <?= json_encode($chartLabels) ?>;
    const weeklyData = <?= json_encode($chartValues) ?>;

    // Visit Chart
    const ctxWeekly = document.getElementById('weeklyChart').getContext('2d');

    // Gradient Bar
    let gradientBar = ctxWeekly.createLinearGradient(0, 0, 0, 400);
    gradientBar.addColorStop(0, '#3b82f6');
    gradientBar.addColorStop(1, '#60a5fa');

    new Chart(ctxWeekly, {
        type: 'bar',
        data: {
            labels: weeklyLabels,
            datasets: [{
                label: 'Jumlah Kunjungan',
                data: weeklyData,
                backgroundColor: gradientBar,
                borderRadius: 6,
                barPercentage: 0.5,
                hoverBackgroundColor: '#2563eb'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#1e293b',
                    padding: 12,
                    cornerRadius: 8,
                    titleFont: { family: "system-ui", size: 14 },
                    bodyFont: { family: "system-ui", size: 14 },
                    displayColors: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1, font: { family: "system-ui" }, color: '#9ca3af' },
                    grid: { borderDash: [4, 4], color: '#f3f4f6', drawBorder: false }
                },
                x: {
                    grid: { display: false, drawBorder: false },
                    ticks: { font: { family: "system-ui" }, color: '#9ca3af' }
                }
            }
        }
    });

    // BPJS Chart
    const ctxBpjs = document.getElementById('bpjsChart').getContext('2d');
    new Chart(ctxBpjs, {
        type: 'doughnut',
        data: {
            labels: ['BPJS', 'Umum'],
            datasets: [{
                data: [<?= $bpjsCount ?>, <?= $nonBpjsCount ?>],
                backgroundColor: ['#2ec4b6', '#f59e0b'],
                borderWidth: 0,
                hoverOffset: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            cutout: '75%'
        }
    });
</script>