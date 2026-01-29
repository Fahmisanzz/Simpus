<!-- Include Kop Surat -->
<?php require __DIR__ . '/../layouts/kop_surat.php'; ?>

<div class="d-print-none">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-1">Laporan Puskesmas</h3>
            <p class="text-muted mb-0">Monitor kinerja & statistik kunjungan pasien</p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= base_url('?page=laporan&action=export&start_date=' . $startDate . '&end_date=' . $endDate . '&search=' . $search) ?>"
                class="btn btn-success shadow-sm">
                <i class="fas fa-file-excel me-1"></i> Export Excel
            </a>
            <button onclick="window.print()" class="btn btn-secondary shadow-sm"><i class="fas fa-print me-1"></i> Cetak</button>
        </div>
    </div>

    <!-- Navigation Tabs -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-2">
            <ul class="nav nav-pills nav-fill">
                <li class="nav-item">
                    <a class="nav-link active fw-bold" href="<?= base_url('?page=laporan') ?>">
                        <i class="fas fa-chart-line me-2"></i>Laporan Kunjungan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-muted fw-bold" href="<?= base_url('?page=laporan&action=topDiagnosa') ?>">
                        <i class="fas fa-heartbeat me-2"></i>10 Besar Penyakit
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <div class="d-flex flex-column flex-lg-row gap-3 align-items-end">
                <div class="flex-grow-1 w-100">
                    <label class="form-label fw-bold small text-muted text-uppercase">Periode Waktu</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-calendar"></i></span>
                        <input type="date" class="form-control" name="start_date" value="<?= $startDate ?>" form="filterForm">
                        <span class="input-group-text bg-white border-start-0 border-end-0">s/d</span>
                        <input type="date" class="form-control" name="end_date" value="<?= $endDate ?>" form="filterForm">
                    </div>
                </div>
                <div class="flex-grow-1 w-100">
                    <label class="form-label fw-bold small text-muted text-uppercase">Pencarian</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-search"></i></span>
                        <input type="text" class="form-control" name="search" placeholder="Nama Pasien / No RM..."
                            value="<?= htmlspecialchars($_GET['search'] ?? '') ?>" form="filterForm">
                    </div>
                </div>
                <div class="">
                    <button type="submit" form="filterForm" class="btn btn-primary fw-bold px-4 w-100 shadow-sm">
                        <i class="fas fa-filter me-2"></i> Terapkan
                    </button>
                </div>
            </div>
            
            <!-- Quick Filters -->
            <div class="mt-3 d-flex gap-2">
                <small class="text-muted align-self-center me-2">Preset:</small>
                <a href="<?= base_url('?page=laporan&start_date=' . date('Y-m-d') . '&end_date=' . date('Y-m-d')) ?>"
                    class="badge bg-light text-primary border text-decoration-none px-3 py-2 rounded-pill">Hari Ini</a>
                <a href="<?= base_url('?page=laporan&start_date=' . date('Y-m-d', strtotime('monday this week')) . '&end_date=' . date('Y-m-d', strtotime('sunday this week'))) ?>"
                    class="badge bg-light text-primary border text-decoration-none px-3 py-2 rounded-pill">Minggu Ini</a>
                <a href="<?= base_url('?page=laporan&start_date=' . date('Y-m-01') . '&end_date=' . date('Y-m-t')) ?>"
                    class="badge bg-light text-primary border text-decoration-none px-3 py-2 rounded-pill">Bulan Ini</a>
            </div>

            <!-- Hidden Form for Submit -->
            <form id="filterForm" action="" method="GET">
                <input type="hidden" name="page" value="laporan">
            </form>
        </div>
    </div>
</div>

<!-- Summary Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100 overflow-hidden" style="border-radius: 16px;">
            <div class="card-body p-0">
                <div class="d-flex h-100">
                    <div class="p-4 flex-grow-1 bg-white">
                        <h6 class="text-muted text-uppercase fw-bold small mb-2">Total Kunjungan</h6>
                        <h2 class="fw-bold text-dark mb-0 display-6"><?= number_format(count($laporan)) ?></h2>
                        <div class="mt-2">
                            <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3">
                                <i class="fas fa-user-injured me-1"></i> Pasien
                            </span>
                        </div>
                    </div>
                    <div class="bg-primary p-4 d-flex align-items-center justify-content-center text-white" style="width: 100px;">
                        <i class="fas fa-users fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100 overflow-hidden" style="border-radius: 16px;">
            <div class="card-body p-0">
                <div class="d-flex h-100">
                    <div class="p-4 flex-grow-1 bg-white">
                        <h6 class="text-muted text-uppercase fw-bold small mb-2">Total Pendapatan</h6>
                        <h2 class="fw-bold text-dark mb-0 display-6">Rp <?= number_format($totalPendapatan, 0, ',', '.') ?></h2>
                         <div class="mt-2">
                             <?php if ($totalPendapatan > 0): ?>
                                <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3">
                                    <i class="fas fa-check-circle me-1"></i> Lunas
                                </span>
                            <?php else: ?>
                                <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-3">
                                    Belum ada
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="bg-success p-4 d-flex align-items-center justify-content-center text-white" style="width: 100px;">
                        <i class="fas fa-money-bill-wave fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Table -->
<div class="card border-0 shadow-sm" style="border-radius: 16px;">
    <div class="card-header bg-white py-3 px-4 border-bottom-0">
        <h5 class="mb-0 fw-bold text-dark">Rincian Data Kunjungan</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="px-4 py-3 text-secondary text-uppercase small fw-bold border-0">Tanggal</th>
                        <th class="py-3 text-secondary text-uppercase small fw-bold border-0">No RM</th>
                        <th class="py-3 text-secondary text-uppercase small fw-bold border-0">Nama Pasien</th>
                        <th class="py-3 text-secondary text-uppercase small fw-bold border-0">Poli</th>
                        <th class="py-3 text-secondary text-uppercase small fw-bold border-0">Tagihan</th>
                        <th class="py-3 text-secondary text-uppercase small fw-bold border-0">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($laporan)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <img src="https://cdni.iconscout.com/illustration/premium/thumb/empty-state-2130362-1800926.png" 
                                     alt="Empty" style="height: 120px; opacity: 0.6;">
                                <p class="text-muted mt-3 fw-bold">Tidak ada data ditemukan pada periode ini.</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($laporan as $row): ?>
                            <tr>
                                <td class="px-4 fw-bold text-dark"><?= date('d/m/Y', strtotime($row['tgl_kunjung'])) ?></td>
                                <td><span class="font-monospace text-primary"><?= $row['no_rm'] ?></span></td>
                                <td class="fw-bold"><?= $row['nama_pasien'] ?></td>
                                <td><span class="badge bg-info bg-opacity-10 text-info border border-info rounded-pill px-3"><?= $row['nama_poli'] ?></span></td>
                                <td class="fw-bold">Rp <?= number_format($row['total_biaya'] ?? 0, 0, ',', '.') ?></td>
                                <td>
                                    <?php if ($row['status_bayar'] == 'lunas'): ?>
                                        <span class="badge bg-success bg-opacity-10 text-success fw-bold px-3 py-2 rounded-pill"><i class="fas fa-check me-1"></i> Lunas</span>
                                    <?php elseif ($row['total_biaya'] > 0): ?>
                                        <span class="badge bg-warning bg-opacity-10 text-warning fw-bold px-3 py-2 rounded-pill"><i class="fas fa-clock me-1"></i> Belum Bayar</span>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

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
            color: black !important;
        }

        /* Fix Table for Print */
        .table-responsive {
            overflow: visible !important;
            display: block !important;
        }

        .table {
            width: 100% !important;
            border-collapse: collapse !important;
        }

        .table th,
        .table td {
            background-color: white !important;
            color: black !important;
            border: 1px solid #000 !important;
        }

        /* Remove Shadows and Borders from Cards */
        .card {
            border: none !important;
            box-shadow: none !important;
        }

        .card-header {
            display: none !important;
            /* Hide "Rincian Data" header in print for cleaner look */
        }

        /* Ensure Badge Text is Black for Readability */
        .badge {
            border: 1px solid #000;
            color: #000 !important;
            background: transparent !important;
        }
    }
</style>