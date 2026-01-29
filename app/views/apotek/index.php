<div class="row mb-4">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Dashboard Farmasi</h2>
            <div class="text-muted">
                <i class="fas fa-calendar-alt me-2"></i>
                <?= date('d M Y') ?>
            </div>
        </div>
        <p class="text-muted">Kelola resep masuk dan penyerahan obat.</p>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold"><i class="fas fa-clock me-2 text-warning"></i> Antrian Resep (Menunggu Obat)</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">No. Antrian</th>
                        <th>Waktu Daftar</th>
                        <th>Nama Pasien</th>
                        <th>Poli Asal</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($antrian)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <img src="https://cdni.iconscout.com/illustration/premium/thumb/empty-state-2130362-1800926.png"
                                    alt="Empty" style="max-width: 150px; opacity: 0.5;" class="mb-3 d-block mx-auto">
                                <p class="mb-0">Tidak ada antrian resep menunggu.</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($antrian as $row): ?>
                            <tr>
                                <td class="ps-4 fw-bold text-primary">
                                    <?= $row['no_antrian'] ?>
                                </td>
                                <td>
                                    <?= date('H:i', strtotime($row['created_at'])) ?>
                                </td>
                                <td>
                                    <div class="fw-bold">
                                        <?= $row['nama_pasien'] ?>
                                    </div>
                                    <small class="text-muted">RM:
                                        <?= $row['no_rm'] ?>
                                    </small>
                                </td>
                                <td><span class="badge bg-info bg-opacity-10 text-info">
                                        <?= $row['nama_poli'] ?>
                                    </span></td>
                                <td><span class="badge bg-warning text-dark">Menunggu Obat</span></td>
                                <td class="text-end pe-4">
                                    <a href="<?= base_url('?page=apotek&action=detail&id=' . $row['id']) ?>"
                                        class="btn btn-primary btn-sm rounded-pill px-3 shadow-sm">
                                        <i class="fas fa-notes-medical me-1"></i> Proses Resep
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

<!-- Ready for Pickup List -->
<div class="card shadow-sm border-0 mt-4">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold"><i class="fas fa-check-circle me-2 text-success"></i> Selesai Racik / Siap Ambil</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">No. Antrian</th>
                        <th>Waktu Selesai</th>
                        <th>Nama Pasien</th>
                        <th>Poli Asal</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($ready)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <p class="mb-0">Belum ada obat yang selesai diracik.</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($ready as $row): ?>
                            <tr>
                                <td class="ps-4 fw-bold text-success">
                                    <?= $row['no_antrian'] ?>
                                </td>
                                <td>
                                    <?= date('H:i', strtotime($row['updated_at'])) ?>
                                </td>
                                <td>
                                    <div class="fw-bold">
                                        <?= $row['nama_pasien'] ?>
                                    </div>
                                    <small class="text-muted">RM:
                                        <?= $row['no_rm'] ?>
                                    </small>
                                </td>
                                <td><span class="badge bg-info bg-opacity-10 text-info">
                                        <?= $row['nama_poli'] ?>
                                    </span></td>
                                <td><span class="badge bg-success text-white">Siap Ambil</span></td>
                                <td class="text-end pe-4">
                                    <a href="<?= base_url('?page=apotek&action=panggil&id=' . $row['id']) ?>"
                                        class="btn btn-outline-success btn-sm me-2 rounded-pill px-3 fw-bold">
                                        <i class="fas fa-bullhorn me-1"></i> Panggil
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