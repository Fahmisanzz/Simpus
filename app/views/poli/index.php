<div class="row mb-4 align-items-center">
    <div class="col-md-6">
        <h2 class="fw-bold text-dark mb-0">
            Antrian & Kunjungan
            <?php if (!empty($poliName)): ?>
                <span class="text-primary fs-3"> - <?= $poliName ?></span>
            <?php endif; ?>
        </h2>
        <p class="text-muted small mb-0">Kelola antrian pasien hari ini Jumat, <?= date('d M Y') ?></p>
    </div>
    <div class="col-md-6 text-md-end">
        <div id="scanner-status" class="badge bg-success shadow-sm p-2 px-3 rounded-pill me-2">
            <i class="fas fa-barcode me-1"></i> Scanner Ready
        </div>
        <span class="badge bg-white text-primary shadow-sm p-2 px-3 rounded-pill">
            <i class="fas fa-clock me-1"></i> <?= date('H:i') ?> WIB
        </span>
    </div>
</div>

<?php if (isset($_GET['error']) && $_GET['error'] == 'wait_5s'): ?>
    <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
        <i class="fas fa-exclamation-triangle me-2"></i> <strong>Antrian Sedang Sibuk!</strong> Mohon tunggu 5 detik sebelum
        memanggil lagi agar suara tidak bertabrakan.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<!-- Quick Register Form (Only for Admin/Loket) -->
<?php if (in_array($_SESSION['role'], ['admin', 'loket'])): ?>
    <div class="card border-0 shadow-lg mb-4"
        style="border-radius: 20px; overflow: hidden; background: linear-gradient(135deg, #ffffff 0%, #f3f4f6 100%);">
        <div class="card-header bg-primary text-white p-3 border-0 d-flex align-items-center justify-content-between"
            style="background: linear-gradient(90deg, #4b6cb7 0%, #182848 100%);">
            <h5 class="mb-0 fw-bold"><i class="fas fa-plus-circle me-2"></i> Pendaftaran Cepat</h5>
            <!-- Hidden Input for Scanner (Always On) -->
            <input type="text" id="barcodeInput" style="position: absolute; opacity: 0; pointer-events: none;"
                autocomplete="off">
        </div>
        <div class="card-body p-4">
            <form action="<?= base_url('?page=poli&action=store') ?>" method="POST" class="row g-3">
                <!-- Patient Select -->
                <div class="col-md-5">
                    <label for="id_pasien" class="form-label text-muted fw-bold small">CARI PASIEN (NAMA/NO RM)</label>
                    <select class="form-select" id="id_pasien" name="id_pasien" required style="width: 100%;">
                        <option value="" selected disabled>Ketik nama pasien...</option>
                        <!-- Options loaded via AJAX -->
                    </select>
                </div>

                <!-- Poli Select -->
                <div class="col-md-3">
                    <label for="id_poli" class="form-label text-muted fw-bold small">POLI TUJUAN</label>
                    <select class="form-select border-0 shadow-sm bg-light" id="id_poli" name="id_poli" required
                        style="height: 42px;">
                        <option value="" selected disabled>Pilih Poli...</option>
                        <?php if (!empty($polis)): ?>
                            <?php foreach ($polis as $pl): ?>
                                <option value="<?= $pl['id'] ?>"><?= $pl['nama_poli'] ?></option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>

                <!-- Keluhan -->
                <div class="col-md-4">
                    <label for="keluhan" class="form-label text-muted fw-bold small">KELUHAN UTAMA</label>
                    <div class="input-group">
                        <input type="text" class="form-control border-0 shadow-sm bg-light" id="keluhan" name="keluhan"
                            placeholder="Contoh: Demam tinggi 3 hari..." required style="height: 42px;">
                        <button type="submit" class="btn btn-warning text-dark fw-bold px-4" title="Daftarkan">
                            <i class="fas fa-paper-plane me-2"></i> DAFTAR
                        </button>
                    </div>
                </div>
            </form>

            <!-- Info Preview -->
            <div id="quick-info" class="mt-3 p-3 rounded-3 bg-white border border-light shadow-sm d-none fade-in">
                <!-- Patient Preview (Card Style) -->
                <div class="col-md-12">
                    <div id="quick-info-card"
                        class="card bg-light border-0 shadow-sm d-none animate__animated animate__fadeIn">
                        <div class="card-body">
                            <h6 class="card-title fw-bold text-primary mb-3"><i class="fas fa-user-circle me-2"></i> Preview
                                Pasien</h6>
                            <div id="quick-detail"></div>

                            <!-- History Section (Restored) -->
                            <hr class="my-3">
                            <h6 class="fw-bold text-secondary small text-uppercase mb-2"><i class="fas fa-history me-2"></i>
                                5 Riwayat Terakhir</h6>
                            <div class="table-responsive bg-white rounded border">
                                <table class="table table-sm table-striped mb-0 small">
                                    <thead class="bg-light">
                                        <tr>
                                            <th>Tgl</th>
                                            <th>Poli</th>
                                            <th>Diagnosa</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody id="quick-history">
                                        <!-- JS Populates Here -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Skipped Queue List (Admin/Loket Only) -->
<!-- Skipped Queue List (Deprecated - Moved to Patient Preview) -->
<!-- 
<?php if (in_array($_SESSION['role'], ['admin', 'loket']) && !empty($skipped)): ?>
    <div class="card border-0 shadow-sm mb-4 bg-danger bg-opacity-10">
        <div class="card-header bg-danger text-white border-0 py-2 px-4 d-flex justify-content-between align-items-center">
            <h6 class="fw-bold mb-0"><i class="fas fa-user-clock me-2"></i> Antrian Terlewat (Perlu Aktivasi Ulang)</h6>
            <span class="badge bg-white text-danger"><?= count($skipped) ?> Pasien</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-secondary small fw-bold">
                        <tr>
                            <th class="px-4">Waktu</th>
                            <th>No Antrian</th>
                            <th>Pasien</th>
                            <th>Poli</th>
                            <th class="text-end px-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($skipped as $s): ?>
                            <tr>
                                <td class="px-4 text-muted small"><?= date('H:i', strtotime($s['updated_at'])) ?></td>
                                <td class="fw-bold text-danger"><?= $s['no_antrian'] ?></td>
                                <td>
                                    <div class="fw-bold"><?= $s['nama_pasien'] ?></div>
                                    <small class="text-muted"><?= $s['no_rm'] ?></small>
                                </td>
                                <td><?= $s['nama_poli'] ?></td>
                                <td class="text-end px-4">
                                    <a href="<?= base_url('?page=poli&action=reactivate&id=' . $s['id']) ?>"
                                        class="btn btn-sm btn-success shadow-sm"
                                        onclick="return confirm('Aktifkan ulang pasien ini? Pasien akan mendapat Nomor Antrian BARU (paling belakang) dan langsung ke Dokter.')">
                                        <i class="fas fa-redo me-1"></i> Aktivasi Ulang
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php endif; ?> 
-->

<!-- Queue List Card -->
<div class="card border-0 shadow-sm" style="border-radius: 20px;">
    <div class="card-header bg-white border-0 py-3 px-4">
        <h5 class="fw-bold mb-0 text-dark"><i class="fas fa-list-ul me-2 text-primary"></i> Daftar Antrian Hari Ini</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="border-collapse: separate; border-spacing: 0;">
                <thead class="bg-light text-secondary text-uppercase small fw-bold">
                    <tr>
                        <th class="px-4 py-3 border-0">Waktu</th>
                        <th class="py-3 border-0">Pasien</th>
                        <th class="py-3 border-0">Poli Tujuan</th>
                        <th class="py-3 border-0">Keluhan</th>
                        <th class="py-3 border-0">Status</th>
                        <th class="px-4 py-3 border-0 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($kunjungan)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <img src="https://cdni.iconscout.com/illustration/premium/thumb/empty-state-2130362-1800926.png"
                                    alt="Empty" style="max-height: 150px; opacity: 0.7;">
                                <p class="text-muted mt-3 fw-bold">Belum ada antrian saat ini</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($kunjungan as $k): ?>
                            <tr class="border-bottom border-light">
                                <td class="px-4">
                                    <div class="fw-bold text-dark"><?= date('H:i', strtotime($k['created_at'])) ?></div>
                                    <small class="text-muted">WIB</small>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-initial rounded-circle bg-primary text-white fw-bold d-flex justify-content-center align-items-center me-3 shadow-sm"
                                            style="width: 40px; height: 40px; font-size: 14px;">
                                            <?= strtoupper(substr($k['nama_pasien'], 0, 2)) ?>
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark"><?= $k['nama_pasien'] ?></div>
                                            <small class="text-primary fw-bold bg-light px-2 py-0 rounded-pill"
                                                style="font-size: 0.7rem;">
                                                <?= $k['no_rm'] ?>
                                            </small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border shadow-sm px-3 py-2 rounded-pill">
                                        <?= $k['nama_poli'] ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="text-truncate d-inline-block text-secondary" style="max-width: 150px;"
                                        title="<?= $k['keluhan'] ?>">
                                        <?= $k['keluhan'] ?>
                                    </span>
                                </td>
                                <td>
                                    <?php
                                    $status = $k['status'];
                                    $badgeClass = '';
                                    $icon = '';
                                    $text = '';

                                    switch ($status) {
                                        case 'menunggu_screening':
                                            $badgeClass = 'bg-warning text-dark bg-opacity-10 border border-warning'; // Light Yellow
                                            $icon = 'fa-clock';
                                            $text = 'Tunggu Screening';
                                            $textColor = 'text-warning';
                                            break;
                                        case 'menunggu_dokter':
                                            $badgeClass = 'bg-info text-info bg-opacity-10 border border-info'; // Light Blue
                                            $icon = 'fa-user-md';
                                            $text = 'Tunggu Dokter';
                                            $textColor = 'text-info';
                                            break;
                                        case 'dipanggil':
                                            $badgeClass = 'bg-primary text-primary bg-opacity-10 border border-primary flashing';
                                            $icon = 'fa-bullhorn';
                                            $text = 'Dipanggil';
                                            $textColor = 'text-primary';
                                            break;
                                        case 'diperiksa':
                                            $badgeClass = 'bg-purple text-purple bg-opacity-10 border border-purple'; // Custom Purple
                                            $icon = 'fa-stethoscope';
                                            $text = 'Sedang Diperiksa';
                                            $textColor = 'text-dark';
                                            break;
                                        case 'selesai':
                                            $badgeClass = 'bg-success text-success bg-opacity-10 border border-success';
                                            $icon = 'fa-check';
                                            $text = 'Selesai';
                                            $textColor = 'text-success';
                                            break;
                                        default: // Menunggu default
                                            $badgeClass = 'bg-secondary text-secondary bg-opacity-10 border border-secondary';
                                            $icon = 'fa-hourglass-start';
                                            $text = 'Menunggu';
                                            $textColor = 'text-secondary';
                                    }
                                    ?>
                                    <span class="badge rounded-pill <?= $badgeClass ?> px-3 py-2 <?= $textColor ?>">
                                        <i class="fas <?= $icon ?> me-1"></i> <?= $text ?>
                                    </span>
                                </td>
                                <td class="px-4 text-end">
                                    <?php if ($status == 'menunggu_screening'): ?>
                                        <span class="text-muted small fst-italic"><i class="fas fa-arrow-right"></i> Perawat</span>
                                    <?php elseif ($status == 'menunggu_dokter'): ?>
                                        <?php if (in_array($_SESSION['role'], ['admin', 'poli'])): ?>
                                            <div class="btn-group shadow-sm" role="group">
                                                <a href="<?= base_url('?page=poli&action=panggil&id=' . $k['id']) ?>"
                                                    class="btn btn-sm btn-outline-warning fw-bold" title="Panggil Pasien">
                                                    <i class="fas fa-bullhorn"></i> Panggil
                                                </a>
                                                <a href="<?= base_url('?page=poli&action=periksa&id=' . $k['id']) ?>"
                                                    class="btn btn-sm btn-primary fw-bold px-3" title="Mulai Periksa">
                                                    Periksa <i class="fas fa-arrow-right ms-1"></i>
                                                </a>
                                            </div>
                                        <?php else: ?>
                                            <span class="text-muted small fst-italic">Menunggu Dokter</span>
                                        <?php endif; ?>
                                    <?php elseif ($status == 'dipanggil'): ?>
                                        <?php if (in_array($_SESSION['role'], ['admin', 'poli'])): ?>
                                            <div class="btn-group shadow-sm" role="group">
                                                <a href="<?= base_url('?page=poli&action=panggil&id=' . $k['id']) ?>"
                                                    class="btn btn-sm btn-outline-warning fw-bold" title="Panggil Ulang">
                                                    <i class="fas fa-bullhorn"></i> Panggil
                                                    <?php if ($k['jumlah_panggil'] >= 2): ?>
                                                        <span class="badge bg-danger ms-1" title="Klik sekali lagi untuk melewati pasien">2x
                                                            (Next: Lewati)</span>
                                                    <?php elseif ($k['jumlah_panggil'] > 0): ?>
                                                        <span class="badge bg-warning text-dark ms-1"><?= $k['jumlah_panggil'] ?>x</span>
                                                    <?php endif; ?>
                                                </a>
                                                <a href="<?= base_url('?page=poli&action=periksa&id=' . $k['id']) ?>"
                                                    class="btn btn-sm btn-primary shadow-sm fw-bold px-4" title="Mulai Periksa">
                                                    Mulai Periksa <i class="fas fa-stethoscope ms-2"></i>
                                                </a>
                                                <?php if ($k['jumlah_panggil'] >= 3): ?>
                                                    <a href="<?= base_url('?page=poli&action=skip&id=' . $k['id']) ?>"
                                                        class="btn btn-sm btn-danger fw-bold btn-skip-patient" title="Lewati Pasien">
                                                        <i class="fas fa-forward"></i> Lewati
                                                    </a>
                                                <?php endif; ?>
                                            </div>
                                        <?php else: ?>
                                            <span class="badge bg-primary">Dipanggil</span>
                                        <?php endif; ?>
                                    <?php elseif ($status == 'selesai'): ?>
                                        <span class="text-success small fw-bold"><i class="fas fa-check-double me-1"></i>
                                            Selesai</span>
                                    <?php elseif ($status == 'diperiksa'): ?>
                                        <!-- Doctor is currently examining, button to screen/edit? -->
                                        <a href="<?= base_url('?page=poli&action=periksa&id=' . $k['id']) ?>"
                                            class="btn btn-sm btn-outline-primary shadow-sm">
                                            Lanjutkan Periksa
                                        </a>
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
    /* Custom Scrollbar for Select2 dropdown */
    .select2-results__options::-webkit-scrollbar {
        width: 8px;
    }

    /* ROUNDED DROPDOWN CONTAINER */
    .select2-dropdown {
        border-radius: 0.5rem !important;
        border: 0 !important;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
        overflow: hidden;
    }

    /* ROUNDED SEARCH INPUT INSIDE DROPDOWN */
    .select2-search__field {
        border-radius: 0.5rem !important;
        border: 1px solid #ced4da !important;
        padding: 0.5rem 0.75rem !important;
        /* Larger padding for comfort */
        outline: none !important;
        margin-top: 5px;
        /* Slight spacing from top */
    }

    .select2-search__field:focus {
        border-color: #86b7fe !important;
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25) !important;
    }

    .select2-results__options::-webkit-scrollbar-thumb {
        background: #ccc;
        border-radius: 4px;
    }

    .select2-container .select2-selection--single {
        height: 42px !important;
        padding-top: 6px;
        border: 1px solid #dee2e6 !important;
        /* Ensure border is visible */
        border-radius: 0.5rem !important;
        /* ROUNDED CORNERS */
        background-color: #f8f9fa !important;
        box-shadow: 0 .125rem .25rem rgba(0, 0, 0, .075) !important;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 40px !important;
    }

    .card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    /* Flashing animation for 'Dipanggil' status */
    @keyframes pulse-blue {
        0% {
            box-shadow: 0 0 0 0 rgba(13, 110, 253, 0.4);
        }

        70% {
            box-shadow: 0 0 0 10px rgba(13, 110, 253, 0);
        }

        100% {
            box-shadow: 0 0 0 0 rgba(13, 110, 253, 0);
        }
    }

    .flashing {
        animation: pulse-blue 2s infinite;
    }

    .bg-purple {
        background-color: rgba(111, 66, 193, 0.1) !important;
        /* Soft Purple */
        color: #6f42c1;
    }

    .text-purple {
        color: #6f42c1 !important;
    }

    .border-purple {
        border-color: #6f42c1 !important;
    }
</style>

<!-- Select2 Scripts (Only if form is present) -->
<?php if (in_array($_SESSION['role'], ['admin', 'loket'])): ?>
    <script>
        $(document).ready(function () {
            // --- SWEETALERT CONFIRMATION HANDLERS ---

            // 1. Reactivate Patient (Delegate for dynamic content)
            $(document).on('click', '.btn-reactivate', function (e) {
                e.preventDefault();
                const url = $(this).attr('href');

                Swal.fire({
                    title: 'Aktifkan Ulang Pasien?',
                    text: "Pasien akan mendapatkan nomor antrian BARU (paling belakang) dan status kembali ke 'Menunggu Dokter'.",
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#ffc107',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ya, Aktifkan!',
                    cancelButtonText: 'Batal',
                    color: '#000'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = url;
                    }
                });
            });

            // 2. Skip Patient (Delegate just in case, though usually static)
            $(document).on('click', '.btn-skip-patient', function (e) {
                e.preventDefault();
                const url = $(this).attr('href');

                Swal.fire({
                    title: 'Lewati Pasien Ini?',
                    text: "Status pasien akan berubah menjadi 'Terlewat'. Anda dapat mengaktifkannya kembali nanti.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Lewati!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = url;
                    }
                });
            });

            // --- SELECT2 LOGIC (EXISTING) ---
            $('#id_pasien').select2({
                placeholder: "Ketik Nama / No RM...",
                minimumInputLength: 2,
                allowClear: true,
                width: '100%',
                theme: "default",
                ajax: {
                    url: '<?= base_url('?page=poli&action=searchPasien') ?>',
                    dataType: 'json',
                    delay: 250,
                    data: function (params) {
                        return { q: params.term };
                    },
                    processResults: function (data) {
                        return { results: data.results };
                    },
                    cache: true
                }
            });

            // Initialize Poli Dropdown as Select2 for consistent styling
            $('#id_poli').select2({
                placeholder: "Pilih Poli...",
                minimumResultsForSearch: Infinity, // Hides search box for simple dropdowns
                width: '100%',
                theme: "default"
            });

            $('#id_pasien').on('select2:select', function (e) {
                var data = e.params.data; // Data from JSON
                // If Select2 search doesn't return history, we might just show basic info
                // But scan returns history.
                fetchPasien(data.text.split(' - ')[0]); // Re-fetch to get full details including Skipped
            });

            function renderQuickInfo(data, history, skipped) {
                var skippedAlert = '';
                if (skipped) {
                    skippedAlert = `
                    <div class="alert alert-danger d-flex align-items-center justify-content-between shadow-sm border-2 border-danger" role="alert">
                        <div>
                            <i class="fas fa-exclamation-circle fa-2x me-3"></i>
                            <div>
                                <div class="fw-bold">PASIEN INI TERLEWAT!</div>
                                <div class="small">Antrian No: <strong>${skipped.no_antrian}</strong> (${skipped.nama_poli})</div>
                            </div>
                        </div>
                        <a href="<?= base_url('?page=poli&action=reactivate&id=') ?>${skipped.id}" 
                           class="btn btn-warning fw-bold text-dark shadow-sm btn-reactivate">
                            <i class="fas fa-redo me-1"></i> Aktivasi Ulang
                        </a>
                    </div>
                    `;
                }

                var text = `
                    ${skippedAlert}
                    <div class="row g-2">
                        <div class="col-12">
                            <span class="text-muted small">Nama Lengkap:</span> 
                            <div class="fw-bold fs-5 text-dark">${data.nama}</div>
                        </div>
                        <div class="col-6"><span class="text-muted small">NIK:</span> <br><strong>${data.nik}</strong></div>
                        <div class="col-3"><span class="text-muted small">Usia:</span> <br><strong>${data.age} Th</strong></div>
                        <div class="col-3"><span class="text-muted small">JK:</span> <br><strong>${data.jk}</strong></div>
                        
                        <div class="col-12"><hr class="my-1"></div>

                        <div class="col-6"><span class="text-muted small">No HP:</span> <br><strong>${data.no_hp}</strong></div>
                        <div class="col-6"><span class="text-muted small">Pekerjaan:</span> <br><strong>${data.pekerjaan}</strong></div>
                        <div class="col-12"><span class="text-muted small">Alamat:</span> <br><strong>${data.alamat}</strong></div>

                        <div class="col-12 mt-2"><span class="badge ${data.bpjs != '-' ? 'bg-success' : 'bg-secondary'} w-100 py-2">${data.bpjs != '-' ? 'BPJS: ' + data.bpjs : 'Pasien Umum'}</span></div>
                    </div>
                `;
                $('#quick-detail').html(text);

                // Render History
                var hHtml = '';
                if (history && history.length > 0) {
                    history.forEach(function (v) {
                        var badge = 'bg-secondary';
                        if (v.status == 'selesai') badge = 'bg-success';
                        if (v.status == 'menunggu_dokter') badge = 'bg-info';

                        var diag = v.diagnosa ? v.diagnosa : '-';

                        hHtml += `
                            <tr>
                                <td>${v.tgl_kunjung}</td>
                                <td>${v.nama_poli}</td>
                                <td class="text-truncate" style="max-width: 100px;">${diag}</td>
                                <td><span class="badge ${badge}">${v.status}</span></td>
                            </tr>
                        `;
                    });
                } else {
                    hHtml = '<tr><td colspan="4" class="text-center text-muted">Belum ada riwayat.</td></tr>';
                }
                $('#quick-history').html(hHtml);

                // Show both containers with forced visibility and highlight
                $('#quick-info').removeClass('d-none').addClass('d-block').css('display', 'block');
                $('#quick-info-card').removeClass('d-none').addClass('d-block');

                // Add highlight effect
                $('#quick-info').css('background-color', '#fffbeb').css('border', '2px solid #fbbf24');
                setTimeout(function () {
                    $('#quick-info').css('background-color', '#ffffff').css('border', '1px solid #f8f9fa');
                }, 2000);

                // console.log('Patient data displayed:', data);
            }

            // --- BARCODE SCAN LOGIC (ALWAYS ON) ---
            var barcodeInput = document.getElementById('barcodeInput');

            // 1. Initial State: Focus Scanner
            // Use timeout to ensure it runs after other render scripts
            setTimeout(function () {
                barcodeInput.focus();
            }, 500);

            // 2. Keep focus on hidden input (Always Active Strategy)
            document.addEventListener('click', function (e) {
                // If user clicks inputs, let them type. BUT if they click empty space, refocus scanner.
                // Added specific exclusions for Select2 elements to avoid conflict
                var target = e.target;
                var isInput = target.tagName === 'INPUT' || target.tagName === 'SELECT' || target.tagName === 'TEXTAREA';
                var isSelect2 = target.closest('.select2-selection') || target.closest('.select2-results');

                if (!isInput && !isSelect2) {
                    barcodeInput.focus();
                }
            });

            // Re-focus on blur unless clicking an input
            barcodeInput.addEventListener('blur', function () {
                setTimeout(function () {
                    var active = document.activeElement;
                    var isInput = active.tagName === 'INPUT' || active.tagName === 'SELECT' || active.tagName === 'TEXTAREA';
                    if (!isInput) {
                        barcodeInput.focus();
                    }
                }, 200);
            });

            // --- GLOBAL BARCODE SCANNER LOGIC ---
            // Listens to ALL keypresses on the page
            let barcodeBuffer = "";
            let barcodeLastKeyTime = 0;
            let barcodeTimeout = null;

            $(document).on('keypress', function (e) {
                // Allow scanning even if focus is in an input field
                // We rely on rapid input speed to differentiate from manual typing

                let currentTime = Date.now();
                let gap = currentTime - barcodeLastKeyTime;
                let char = String.fromCharCode(e.which);

                // Check for gap between keystrokes
                if (gap > 200) {
                    // Gap too long, reset buffer (implies manual typing or start of new scan)
                    barcodeBuffer = "";
                }

                barcodeLastKeyTime = currentTime;

                // Enter Key = End of Barcode
                if (e.which === 13) {
                    // console.log("Enter detected. Buffer:", barcodeBuffer);
                    if (barcodeBuffer.length > 5) { // Valid Barcode Length
                        // console.log("Global Scanner Detected (Enter):", barcodeBuffer);
                        fetchPasien(barcodeBuffer);
                        barcodeBuffer = "";
                        e.preventDefault();
                        e.stopPropagation(); // Stop Select2 or Form from reacting
                    }
                } else {
                    barcodeBuffer += char;

                    // TIMEOUT TRIGGER (For scanners that don't send Enter)
                    // If we receive a char and then silence for 300ms, check if buffer is valid
                    clearTimeout(barcodeTimeout);
                    barcodeTimeout = setTimeout(function () {
                        if (barcodeBuffer.length > 8 && barcodeBuffer.toUpperCase().startsWith('RM')) {
                            // console.log("Global Scanner Detected (Timeout):", barcodeBuffer);
                            fetchPasien(barcodeBuffer);
                            barcodeBuffer = "";
                        }
                    }, 300);
                }
            });

            // Keep focus on hidden input just in case, but global listener is primary
            setInterval(function () {
                if (document.activeElement.tagName !== 'INPUT' && document.activeElement.tagName !== 'SELECT' && document.activeElement.tagName !== 'TEXTAREA') {
                    $('#barcodeInput').focus();
                }
            }, 2000);

            function fetchPasien(rm) {
                // console.log('=== FETCHING PATIENT ===');
                // console.log('RM:', rm);
                var url = '<?= base_url('?page=poli&action=getPasienDetail') ?>';
                // console.log('URL:', url);
                // console.log('Full URL with params:', url + '&no_rm=' + rm);

                $.ajax({
                    url: url,
                    type: 'GET',
                    data: { no_rm: rm },
                    dataType: 'json',
                    success: function (res) {
                        // console.log('=== AJAX SUCCESS ===');

                        if (res.error) {
                            console.error('Server returned error:', res.error);
                            alert('Error: ' + res.error);
                            playAudio('error');
                        } else if (res.pasien) {
                            // console.log('Calling selectPasien...');
                            selectPasien(res.pasien, res.riwayat, res.skipped);
                            playAudio('success');
                        } else {
                            // console.error('Response has no pasien data:', res);
                            alert('Response tidak valid');
                        }
                    },
                    error: function (xhr, status, error) {
                        // console.log('=== AJAX ERROR ===');
                        alert('AJAX Error: ' + status + ' - ' + error);
                        playAudio('error');
                    }
                });
            }

            function selectPasien(p, history, skipped) {
                // console.log('selectPasien called with:', p);

                // 1. Update Select2 (Form)
                if ($('#id_pasien').data('select2')) {
                    // Create option if not exists
                    if ($('#id_pasien').find("option[value='" + p.id + "']").length) {
                        $('#id_pasien').val(p.id).trigger('change');
                    } else {
                        var newOption = new Option(p.no_rm + ' - ' + p.nama, p.id, true, true);
                        $('#id_pasien').append(newOption).trigger('change');
                    }
                    // console.log('Select2 updated with:', p.nama);
                }

                // 2. Render Patient Info Card
                var birthDate = new Date(p.tgl_lahir);
                var ageDifMs = Date.now() - birthDate.getTime();
                var ageDate = new Date(ageDifMs);
                var age = Math.abs(ageDate.getUTCFullYear() - 1970);

                var infoData = {
                    nik: p.nik,
                    nama: p.nama,
                    age: age,
                    jk: p.jenis_kelamin,
                    alamat: p.alamat,
                    no_hp: p.no_hp || '-',
                    pekerjaan: p.pekerjaan || '-',
                    agama: p.agama || '-',
                    bpjs: p.no_bpjs || '-'
                };
                renderQuickInfo(infoData, history, skipped);

                // 3. Scroll to view
                $('html, body').animate({
                    scrollTop: $("#quick-info").offset().top - 100
                }, 500);
            }

            function playAudio(type) {
                // Placeholder
            }
        });
    </script>
<?php endif; ?>