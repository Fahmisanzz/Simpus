<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold text-dark mb-0">Detail Pasien</h3>
        <p class="text-muted small mb-0">Informasi lengkap dan rekam medis</p>
    </div>
    <a href="<?= base_url('?page=pasien') ?>" class="btn btn-outline-secondary rounded-pill px-4">
        <i class="fas fa-arrow-left me-2"></i> Kembali
    </a>
</div>

<div class="row">
    <!-- Left Column: Card Preview & Quick Actions -->
    <div class="col-lg-4 mb-4">
        <div class="sticky-top" style="top: 20px; z-index: 10;">
            <style>
                /* Scoped Styles for Card Preview */
                .card-preview-wrapper {
                    font-family: 'Plus Jakarta Sans', sans-serif;
                    margin-bottom: 20px;
                    transition: transform 0.3s ease;
                }

                .card-preview-wrapper:hover {
                    transform: translateY(-5px);
                }

                .card-container-preview {
                    width: 100%;
                    /* Responsive width, max 85.6mm equivalent usually */
                    aspect-ratio: 1.586;
                    /* ID-1 Ratio */
                    background: #fff;
                    border-radius: 12px;
                    overflow: hidden;
                    position: relative;
                    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
                    display: flex;
                    flex-direction: column;
                    border: 1px solid #e5e7eb;
                }

                /* Decorative Background Elements */
                .bg-pattern {
                    position: absolute;
                    top: 0;
                    left: 0;
                    width: 100%;
                    height: 100%;
                    background-image: radial-gradient(#e5e7eb 1px, transparent 1px);
                    background-size: 10px 10px;
                    opacity: 0.5;
                    z-index: 0;
                }

                .card-header-preview {
                    background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
                    height: 25%;
                    display: flex;
                    align-items: center;
                    padding: 0 15px;
                    position: relative;
                    z-index: 1;
                }

                .header-content {
                    display: flex;
                    align-items: center;
                    width: 100%;
                    gap: 10px;
                }

                .logo-box {
                    width: 30px;
                    height: 30px;
                    background: rgba(255, 255, 255, 0.2);
                    border-radius: 6px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    color: #fff;
                    font-size: 14px;
                }

                .header-text {
                    color: #fff;
                    flex-grow: 1;
                }

                .header-text h1 {
                    font-size: 14px;
                    font-weight: 800;
                    letter-spacing: 0.5px;
                    text-transform: uppercase;
                    margin-bottom: 0;
                    line-height: 1;
                }

                .header-text p {
                    font-size: 9px;
                    opacity: 0.9;
                    font-weight: 500;
                    letter-spacing: 1px;
                    text-transform: uppercase;
                    margin-bottom: 0;
                }

                .card-body-preview {
                    flex-grow: 1;
                    padding: 15px;
                    position: relative;
                    z-index: 1;
                    display: flex;
                    flex-direction: row;
                }

                .patient-info {
                    flex-grow: 1;
                }

                .patient-name-preview {
                    font-size: 16px;
                    font-weight: 800;
                    color: #111827;
                    text-transform: uppercase;
                    margin-bottom: 10px;
                    line-height: 1.2;
                }

                .info-grid-preview {
                    display: grid;
                    grid-template-columns: auto 1fr;
                    gap: 4px 10px;
                }

                .info-label {
                    font-size: 10px;
                    color: #6b7280;
                    font-weight: 600;
                    text-transform: uppercase;
                }

                .info-value {
                    font-size: 11px;
                    color: #374151;
                    font-weight: 600;
                }

                /* RM Badge removed */

                .card-footer-preview {
                    height: 25%;
                    background: #fff;
                    border-top: 1px dashed #e5e7eb;
                    display: flex;
                    align-items: center;
                    justify-content: space-between;
                    padding: 0 15px;
                    position: relative;
                    z-index: 1;
                }

                .barcode-section {
                    /* flex-grow removed */
                    display: flex;
                    flex-direction: column;
                    align-items: center;
                    /* Center text relative to barcode */
                    justify-content: center;
                }

                .barcode-img {
                    height: 35px;
                    max-width: 100%;
                    object-fit: contain;
                }

                .rm-text {
                    font-size: 10px;
                    font-family: monospace;
                    font-weight: 700;
                    color: #374151;
                    letter-spacing: 1px;
                    margin-top: 2px;
                    text-align: center;
                }

                .qr-placeholder {
                    width: 35px;
                    height: 35px;
                    background: #f3f4f6;
                    border-radius: 4px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    font-size: 18px;
                    color: #d1d5db;
                }
            </style>

            <div class="card-preview-wrapper" id="printable-card">
                <div class="card-container-preview">
                    <div class="bg-pattern"></div>

                    <div class="card-header-preview">
                        <div class="header-content">
                            <div class="logo-box">
                                <i class="fas fa-hospital-user"></i>
                            </div>
                            <div class="header-text">
                                <h1>SIMPUS DIGITAL</h1>
                                <p>Kartu Identitas Berobat</p>
                            </div>
                        </div>
                    </div>

                    <div class="card-body-preview">
                        <div class="patient-info">
                            <div class="patient-name-preview">
                                <?= substr(strtoupper($pasien['nama']), 0, 25) ?><?= strlen($pasien['nama']) > 25 ? '...' : '' ?>
                            </div>

                            <div class="info-grid-preview">
                                <div class="info-label">Tgl Lahir</div>
                                <div class="info-value">: <?= date('d/m/Y', strtotime($pasien['tgl_lahir'])) ?></div>

                                <div class="info-label">Jns Kelamin</div>
                                <div class="info-value">: <?= $pasien['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan' ?>
                                </div>

                                <div class="info-label">Alamat</div>
                                <div class="info-value" style="line-height: 1.1;">:
                                    <?= strlen($pasien['alamat']) > 40 ? substr($pasien['alamat'], 0, 40) . '...' : $pasien['alamat'] ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer-preview">
                        <!-- QR Code on Left -->
                        <div class="qr-placeholder"
                            style="background: transparent; border: 2px solid #e5e7eb; color: #e5e7eb;">
                            <i class="fas fa-qrcode"></i>
                        </div>

                        <!-- Barcode on Right -->
                        <div class="barcode-section">
                            <?php
                            // Robust Barcode Logic
                            // Ensure we use the exact same filename logic as BarcodeHelper
                            $safeRm = preg_replace('/[^A-Za-z0-9\-_]/', '', $pasien['no_rm']);
                            // Fix: Include 'public' in the path because base_url points to root
                            $barcodePath = 'public/uploads/barcodes/' . $safeRm . '.png';
                            // Check logic: root + path
                            $fullPath = __DIR__ . '/../../../' . $barcodePath;

                            // Attempt regeneration if missing
                            if (!file_exists($fullPath)) {
                                // Safely include helper
                                $helperPath = __DIR__ . '/../../Helpers/BarcodeHelper.php';
                                if (file_exists($helperPath)) {
                                    require_once $helperPath;
                                    // Assuming namespace is App\Helpers
                                    if (class_exists('App\Helpers\BarcodeHelper')) {
                                        \App\Helpers\BarcodeHelper::generate($pasien['no_rm']);
                                    }
                                }
                            }

                            $barcodeUrl = base_url($barcodePath) . '?v=' . time();
                            ?>

                            <img src="<?= $barcodeUrl ?>" alt="<?= $pasien['no_rm'] ?>" class="barcode-img"
                                onerror="this.style.display='none'; this.nextElementSibling.innerHTML='Barcode Error';">

                            <div class="rm-text"><?= $pasien['no_rm'] ?></div>
                        </div>
                    </div>
                </div>
            </div>

            <a href="<?= base_url('?page=pasien&action=cetakKartu&id=' . $pasien['id']) ?>" target="_blank"
                class="btn btn-primary w-100 d-print-none shadow-sm rounded-pill fw-bold py-2 mb-3">
                <i class="fas fa-print me-2"></i> Cetak Kartu (PDF)
            </a>

            <!-- Quick Stats or Actions could go here -->
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body p-3">
                    <p class="text-muted small mb-2 fw-bold text-uppercase">Status Pasien</p>
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-light rounded-circle p-2 me-3">
                            <i class="fas fa-file-medical-alt text-primary fa-lg"></i>
                        </div>
                        <div>
                            <h6 class="mb-0 fw-bold"><?= count($riwayat) ?> Kunjungan</h6>
                            <small class="text-muted">Total berobat</small>
                        </div>
                    </div>
                    <?php if (!empty($pasien['no_bpjs'])): ?>
                        <div class="d-flex align-items-center">
                            <div class="bg-light rounded-circle p-2 me-3">
                                <i class="fas fa-id-card text-success fa-lg"></i>
                            </div>
                            <div>
                                <h6 class="mb-0 fw-bold">BPJS Aktif</h6>
                                <small class="text-muted"><?= $pasien['no_bpjs'] ?></small>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Detail & History -->
    <div class="col-lg-8">
        <!-- Data Pribadi Card -->
        <div class="card shadow-sm border-0 rounded-4 mb-4">
            <div class="card-header bg-white border-0 pt-4 pb-0 px-4">
                <div class="d-flex align-items-center">
                    <div class="bg-primary-subtle rounded-circle p-2 me-3 text-primary">
                        <i class="fas fa-user-circle fa-2x"></i>
                    </div>
                    <div>
                        <h5 class="card-title fw-bold mb-1">Data Pribadi</h5>
                        <p class="text-muted small mb-0">Informasi identitas dan kontak pasien</p>
                    </div>
                </div>
                <hr class="mt-4 mb-0 text-muted opacity-25">
            </div>
            <div class="card-body px-4 py-4">
                <div class="row g-4">
                    <!-- Column 1 -->
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="text-muted small text-uppercase fw-bold mb-1">No RM</label>
                            <p class="fw-bold text-dark fs-5 mb-0"><?= $pasien['no_rm'] ?></p>
                        </div>
                        <div class="mb-3">
                            <label class="text-muted small text-uppercase fw-bold mb-1">Nama Lengkap</label>
                            <p class="fw-bold text-dark mb-0"><?= $pasien['nama'] ?></p>
                        </div>
                        <div class="mb-3">
                            <label class="text-muted small text-uppercase fw-bold mb-1">NIK</label>
                            <p class="mb-0"><?= $pasien['nik'] ?></p>
                        </div>
                        <div class="mb-3">
                            <label class="text-muted small text-uppercase fw-bold mb-1">Tanggal Lahir & Usia</label>
                            <p class="mb-0">
                                <?= date('d F Y', strtotime($pasien['tgl_lahir'])) ?>
                                <small class="text-muted ms-2">
                                    (<?= date_diff(date_create($pasien['tgl_lahir']), date_create('today'))->y ?> Th)
                                </small>
                            </p>
                        </div>
                    </div>
                    <!-- Column 2 -->
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="text-muted small text-uppercase fw-bold mb-1">Jenis Kelamin</label>
                            <p class="mb-0">
                                <?php if ($pasien['jenis_kelamin'] == 'L'): ?>
                                    <span class="badge bg-blue-subtle text-blue"><i class="fas fa-mars me-1"></i> Laki-laki</span>
                                <?php else: ?>
                                    <span class="badge bg-pink-subtle text-pink"><i class="fas fa-venus me-1"></i> Perempuan</span>
                                <?php endif; ?>
                            </p>
                        </div>
                        <div class="mb-3">
                            <label class="text-muted small text-uppercase fw-bold mb-1">Kontak (HP/WA)</label>
                            <p class="mb-0">
                                <?php if ($pasien['no_hp']): ?>
                                    <i class="fab fa-whatsapp text-success me-1"></i> <?= $pasien['no_hp'] ?>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </p>
                        </div>
                        <div class="mb-3">
                            <label class="text-muted small text-uppercase fw-bold mb-1">Pekerjaan</label>
                            <p class="mb-0"><?= $pasien['pekerjaan'] ?: '-' ?></p>
                        </div>
                        <div class="mb-3">
                            <label class="text-muted small text-uppercase fw-bold mb-1">Alamat</label>
                            <p class="mb-0 text-wrap"><?= $pasien['alamat'] ?></p>
                        </div>
                    </div>
                </div>

                <!-- Footer Info -->
                <div class="row border-top pt-3 mt-2">
                    <div class="col-md-4">
                        <label class="text-muted small text-uppercase fw-bold">Agama</label>
                        <div class="fw-medium"><?= $pasien['agama'] ?: '-' ?></div>
                    </div>
                    <div class="col-md-4">
                        <label class="text-muted small text-uppercase fw-bold">Status Pernikahan</label>
                        <div class="fw-medium"><?= $pasien['status_pernikahan'] ?: '-' ?></div>
                    </div>
                    <div class="col-md-4">
                        <label class="text-muted small text-uppercase fw-bold">No BPJS</label>
                        <div class="fw-medium"><?= $pasien['no_bpjs'] ?: '-' ?></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- History Card -->
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-white border-0 pt-4 pb-0 px-4">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center">
                        <div class="bg-success-subtle rounded-circle p-2 me-3 text-success">
                            <i class="fas fa-history fa-2x"></i>
                        </div>
                        <div>
                            <h5 class="card-title fw-bold mb-1">Riwayat Kunjungan</h5>
                            <p class="text-muted small mb-0">Rekam medis dan pemeriksaan terakhir</p>
                        </div>
                    </div>
                    <!-- Filter/Search could go here -->
                </div>
                <hr class="mt-4 mb-0 text-muted opacity-25">
            </div>
            <div class="card-body p-0">
                <?php if (empty($riwayat)): ?>
                    <div class="text-center py-5">
                        <img src="<?= base_url('assets/img/no-data.svg') ?>" alt="No Data" style="width: 120px; opacity: 0.5;"
                            onerror="this.style.display='none'">
                        <p class="text-muted mt-3">Belum ada riwayat kunjungan.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="px-4 py-3 text-muted small text-uppercase fw-bold">Tanggal</th>
                                    <th class="px-4 py-3 text-muted small text-uppercase fw-bold">Poli</th>
                                    <th class="px-4 py-3 text-muted small text-uppercase fw-bold">Keluhan & Diagnosa</th>
                                    <th class="px-4 py-3 text-muted small text-uppercase fw-bold text-end">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($riwayat as $kunjungan): ?>
                                    <tr>
                                        <td class="px-4 py-3">
                                            <div class="fw-bold text-dark"><?= date('d/m/Y', strtotime($kunjungan['tgl_kunjung'])) ?></div>
                                            <small class="text-muted"><?= date('H:i', strtotime($kunjungan['created_at'])) ?></small>
                                        </td>
                                        <td class="px-4 py-3">
                                            <span class="badge bg-light text-dark border">
                                                <i class="fas fa-clinic-medical me-1 text-primary"></i>
                                                <?= $kunjungan['nama_poli'] ?>
                                            </span>
                                        </td>
                                        <td class="px-4 py-3" style="max-width: 300px;">
                                            <div class="mb-1">
                                                <span class="text-muted small fw-bold">Keluhan:</span>
                                                <span class="text-dark"><?= $kunjungan['keluhan'] ?></span>
                                            </div>
                                            <?php if ($kunjungan['diagnosa']): ?>
                                                <div>
                                                    <span class="text-muted small fw-bold">Diagnosa:</span>
                                                    <span class="text-primary fw-medium"><?= $kunjungan['diagnosa'] ?></span>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-4 py-3 text-end">
                                            <?php
                                            $badgeClass = 'bg-secondary-subtle text-secondary';
                                            $icon = 'fa-clock';
                                            if ($kunjungan['status'] == 'menunggu') {
                                                $badgeClass = 'bg-warning-subtle text-warning';
                                                $icon = 'fa-user-clock';
                                            }
                                            if ($kunjungan['status'] == 'diperiksa') {
                                                $badgeClass = 'bg-info-subtle text-info';
                                                $icon = 'fa-stethoscope';
                                            }
                                            if ($kunjungan['status'] == 'selesai') {
                                                $badgeClass = 'bg-success-subtle text-success';
                                                $icon = 'fa-check-circle';
                                            }
                                            ?>
                                            <span class="badge <?= $badgeClass ?> rounded-pill px-3 py-2">
                                                <i class="fas <?= $icon ?> me-1"></i> <?= ucfirst($kunjungan['status']) ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Script removed -->
<!-- Inline script removed -->