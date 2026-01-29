<!-- Include Kop Surat -->
<?php require __DIR__ . '/../layouts/kop_surat.php'; ?>

<div class="d-print-none">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-1">Laporan Puskesmas</h3>
            <p class="text-muted mb-0">Monitor kinerja & statistik penyakit terbanyak</p>
        </div>
        <div class="d-flex gap-2">
            <!-- No export for this chart yet, or add later -->
            <button onclick="window.print()" class="btn btn-secondary shadow-sm"><i class="fas fa-print me-1"></i>
                Cetak</button>
        </div>
    </div>

    <!-- Navigation Tabs -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-2">
            <ul class="nav nav-pills nav-fill">
                <li class="nav-item">
                    <a class="nav-link text-muted fw-bold" href="<?= base_url('?page=laporan') ?>">
                        <i class="fas fa-chart-line me-2"></i>Laporan Kunjungan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active fw-bold" href="<?= base_url('?page=laporan&action=topDiagnosa') ?>">
                        <i class="fas fa-heartbeat me-2"></i>10 Besar Penyakit
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <form method="GET" action="<?= base_url('') ?>" id="filterForm">
                <input type="hidden" name="page" value="laporan">
                <input type="hidden" name="action" value="topDiagnosa">

                <div class="d-flex flex-column flex-lg-row gap-3 align-items-end">
                    <div class="flex-grow-1 w-100">
                        <label class="form-label fw-bold small text-muted text-uppercase">Periode Waktu</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="fas fa-calendar"></i></span>
                            <input type="date" class="form-control" name="start_date"
                                value="<?= $_GET['start_date'] ?? date('Y-m-01') ?>">
                            <span class="input-group-text bg-white border-start-0 border-end-0">s/d</span>
                            <input type="date" class="form-control" name="end_date"
                                value="<?= $_GET['end_date'] ?? date('Y-m-d') ?>">
                        </div>
                    </div>
                    <div class="d-flex gap-2 w-100 w-lg-auto">
                        <button type="submit" class="btn btn-primary fw-bold px-4 w-100 shadow-sm">
                            <i class="fas fa-filter me-2"></i> Terapkan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Chart Container -->
<div class="card shadow mb-4">
    <div class="card-header py-3 bg-white">
        <h6 class="m-0 font-weight-bold text-primary">Grafik 10 Penyakit Terbanyak</h6>
    </div>
    <div class="card-body">
        <div style="height: 300px;">
            <canvas id="diagnosaChart"></canvas>
        </div>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3 bg-white">
        <h6 class="m-0 font-weight-bold text-primary">Tabel Data</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped" width="100%" cellspacing="0">
                <thead class="table-dark">
                    <tr>
                        <th width="5%">No</th>
                        <th>Diagnosa (ICD-10)</th>
                        <th>Jumlah Kasus</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $labels = [];
                    $dataValues = [];
                    $no = 1;
                    foreach ($topDiagnosa as $row):
                        $labels[] = $row['diagnosa'];
                        $dataValues[] = $row['jumlah'];
                        ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($row['diagnosa']) ?></td>
                            <td><?= $row['jumlah'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($topDiagnosa)): ?>
                        <tr>
                            <td colspan="3" class="text-center">Tidak ada data.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</div>

<script>
    const ctx = document.getElementById('diagnosaChart').getContext('2d');
    const diagnosaChart = new Chart(ctx, {
        type: 'bar', // Grafik Batang
        data: {
            labels: <?= json_encode($labels) ?>,
            datasets: [{
                label: 'Jumlah Kasus',
                data: <?= json_encode($dataValues) ?>,
                backgroundColor: [
                    'rgba(255, 99, 132, 0.7)',
                    'rgba(54, 162, 235, 0.7)',
                    'rgba(255, 206, 86, 0.7)',
                    'rgba(75, 192, 192, 0.7)',
                    'rgba(153, 102, 255, 0.7)',
                    'rgba(255, 159, 64, 0.7)',
                    'rgba(199, 199, 199, 0.7)',
                    'rgba(83, 102, 255, 0.7)',
                    'rgba(255, 99, 255, 0.7)',
                    'rgba(99, 255, 132, 0.7)'
                ],
                borderColor: [
                    'rgba(255, 99, 132, 1)',
                    'rgba(54, 162, 235, 1)',
                    'rgba(255, 206, 86, 1)',
                    'rgba(75, 192, 192, 1)',
                    'rgba(153, 102, 255, 1)',
                    'rgba(255, 159, 64, 1)',
                    'rgba(199, 199, 199, 1)',
                    'rgba(83, 102, 255, 1)',
                    'rgba(255, 99, 255, 1)',
                    'rgba(99, 255, 132, 1)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            },
            plugins: {
                legend: {
                    display: false // Hide legend as it's redundant
                },
                title: {
                    display: true,
                    text: '10 Penyakit Terbanyak Periode Ini'
                }
            }
        }
    });
</script>

<style>
    @media print {
        @page {
            size: auto;
            margin: 0mm;
        }

        body {
            background-color: white;
            margin: 10mm;
        }

        /* Hide UI Elements */
        .sidebar,
        .sidebar-overlay,
        .navbar,
        .d-print-none {
            display: none !important;
        }

        /* Reset Main Content & Override modern.css visibility:hidden */
        .main-content,
        .main-content * {
            visibility: visible !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        .main-content {
            width: 100% !important;
            max-width: 100% !important;
        }

        /* Show Kop Surat */
        .kop-surat-header {
            display: block !important;
            visibility: visible !important;
        }

        .kop-surat-header * {
            visibility: visible !important;
        }

        /* Chart Print Optimization */
        #diagnosaChart {
            max-height: 400px;
            margin-bottom: 20px;
        }

        /* Table Styling */
        .table {
            width: 100% !important;
            border-collapse: collapse !important;
        }

        .table-bordered th,
        .table-bordered td {
            border: 1px solid #000 !important;
            color: #000 !important;
        }

        /* Remove Card Styles */
        .card {
            border: none !important;
            box-shadow: none !important;
        }

        .card-header {
            display: none !important;
        }
    }
</style>