<div class="row mb-4 align-items-center">
    <div class="col-md-6">
        <h2 class="fw-bold text-dark mb-0">Antrian Screening</h2>
        <p class="text-muted small mb-0">Kelola antrian pemeriksaan awal pasien</p>
    </div>
    <div class="col-md-6 text-md-end">
        <span class="badge bg-white text-primary shadow-sm p-2 px-3 rounded-pill">
            <i class="fas fa-stethoscope me-1"></i> Mode Perawat
        </span>
    </div>
</div>

<?php if (isset($_GET['status']) && $_GET['status'] == 'success'): ?>
    <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center">
        <i class="fas fa-check-circle fa-lg me-3"></i>
        <div>
            <strong>Berhasil!</strong> Data screening pasien telah disimpan.
        </div>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<div class="card border-0 shadow-sm" style="border-radius: 20px;">
    <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
        <h5 class="fw-bold mb-0 text-dark"><i class="fas fa-user-clock me-2 text-warning"></i> Menunggu Screening</h5>
        <span class="badge bg-light text-dark border px-3 py-2 rounded-pill"><?= count($antrian) ?> Pasien</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="border-collapse: separate; border-spacing: 0;">
                <thead class="bg-light text-secondary text-uppercase small fw-bold">
                    <tr>
                        <th class="px-4 py-3 border-0">No Antrian</th>
                        <th class="py-3 border-0">Pasien</th>
                        <th class="py-3 border-0">Poli Tujuan</th>
                        <th class="px-4 py-3 border-0 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($antrian)): ?>
                        <tr>
                            <td colspan="4" class="text-center py-5">
                                <img src="https://cdni.iconscout.com/illustration/premium/thumb/waiting-room-2130353-1800918.png"
                                    alt="Empty" style="max-height: 150px; opacity: 0.8;">
                                <p class="text-muted mt-3 fw-bold">Tidak ada antrian screening saat ini.</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($antrian as $row): ?>
                            <tr class="border-bottom border-light">
                                <td class="px-4">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-light text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold shadow-sm"
                                            style="width: 45px; height: 45px; font-size: 1.1rem;">
                                            <?= htmlspecialchars($row['no_antrian'] ?? '?') ?>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-initial rounded-circle bg-gradient-primary text-white fw-bold d-flex justify-content-center align-items-center me-3 shadow-sm"
                                            style="width: 40px; height: 40px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                            <?= strtoupper(substr($row['nama'], 0, 1)) ?>
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark"><?= htmlspecialchars($row['nama']) ?></div>
                                            <small class="text-muted bg-light px-2 py-0 rounded-pill border"
                                                style="font-size: 0.75rem;">
                                                <?= htmlspecialchars($row['no_rm']) ?>
                                            </small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-white text-dark border shadow-sm px-3 py-2 rounded-pill">
                                        <?= htmlspecialchars($row['nama_poli']) ?>
                                    </span>
                                </td>
                                <td class="px-4 text-end">
                                    <a href="<?= base_url('?page=screening&action=create&id=' . $row['id']) ?>"
                                        class="btn btn-primary btn-sm rounded-pill px-4 shadow-sm fw-bold">
                                        <i class="fas fa-stethoscope me-1"></i> Proses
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