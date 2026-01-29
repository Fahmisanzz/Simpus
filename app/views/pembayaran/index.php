<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold text-dark mb-0">Kasir & Pembayaran</h3>
        <p class="text-muted small mb-0">Kelola pembayaran pasien</p>
    </div>
    <div class="badge bg-white text-primary shadow-sm p-2 px-3 rounded-pill">
        <i class="fas fa-clock me-1"></i> <?= date('H:i') ?> WIB
    </div>
</div>

<!-- Payment Queue Table -->
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white border-0 pt-4 pb-0 px-4">
        <h5 class="fw-bold mb-1"><i class="fas fa-money-bill-wave text-success me-2"></i> Antrian Pembayaran</h5>
        <p class="text-muted small mb-0">Pasien yang telah selesai diperiksa/apotek dan menunggu pembayaran.</p>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="margin-top: 10px;">
                <thead class="bg-light text-secondary small text-uppercase fw-bold">
                    <tr>
                        <th class="ps-4 py-3 border-0">No</th>
                        <th class="py-3 border-0">Waktu</th>
                        <th class="py-3 border-0">Pasien</th>
                        <th class="py-3 border-0">Poli</th>
                        <th class="py-3 border-0">Tagihan</th>
                        <th class="py-3 border-0">Status</th>
                        <th class="pe-4 py-3 border-0 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($pembayarans)): ?>
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <img src="https://cdni.iconscout.com/illustration/premium/thumb/empty-cart-2130356-1800917.png"
                                    alt="Empty" style="max-height: 120px; opacity: 0.5;">
                                <p class="mt-3 mb-0 fw-bold">Tidak ada antrian pembayaran.</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($pembayarans as $index => $row): ?>
                            <tr class="border-bottom border-light">
                                <td class="ps-4 fw-bold text-muted"><?= $index + 1 ?></td>
                                <td>
                                    <div class="fw-medium text-dark"><?= date('H:i', strtotime($row['created_at'])) ?></div>
                                    <small class="text-muted"><?= date('d M', strtotime($row['created_at'])) ?></small>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark"><?= htmlspecialchars($row['nama_pasien']) ?></div>
                                    <div class="d-flex align-items-center gap-2 mt-1">
                                        <small
                                            class="text-muted border px-2 rounded-pill bg-light"><?= htmlspecialchars($row['no_rm']) ?></small>
                                        <?php if (!empty($row['no_bpjs'])): ?>
                                            <span
                                                class="badge bg-success-subtle text-success border border-success-subtle rounded-pill"
                                                style="font-size: 0.65rem;">BPJS</span>
                                        <?php else: ?>
                                            <span
                                                class="badge bg-secondary-subtle text-secondary border border-secondary-subtle rounded-pill"
                                                style="font-size: 0.65rem;">UMUM</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td>
                                    <span
                                        class="badge bg-info-subtle text-info-emphasis border border-info-subtle rounded-pill">
                                        <?= htmlspecialchars($row['nama_poli']) ?>
                                    </span>
                                </td>
                                <td>
                                    <h6 class="fw-bold text-dark mb-0">Rp <?= number_format($row['total_biaya'], 0, ',', '.') ?>
                                    </h6>
                                </td>
                                <td>
                                    <span class="badge bg-warning text-dark rounded-pill px-3">
                                        <i class="fas fa-clock me-1"></i> BELUM
                                    </span>
                                </td>
                                <td class="pe-4 text-end">
                                    <a href="<?= base_url('?page=pembayaran&action=panggil&id=' . $row['id_pembayaran']) ?>"
                                        class="btn btn-sm btn-outline-warning fw-bold me-1 shadow-sm rounded-pill px-3"
                                        title="Panggil Pasien">
                                        <i class="fas fa-bullhorn"></i> Panggil
                                    </a>
                                    <a href="<?= base_url('?page=pembayaran&action=show&id=' . $row['id_pembayaran']) ?>"
                                        class="btn btn-sm btn-primary fw-bold shadow-sm rounded-pill px-4">
                                        <i class="fas fa-cash-register me-2"></i> Proses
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

<!-- Auto Popup Script -->
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const urlParams = new URLSearchParams(window.location.search);
        const printId = urlParams.get('print_id');

        if (printId) {
            // Calculate center position
            const w = 400;
            const h = 600;
            const left = (screen.width / 2) - (w / 2);
            const top = (screen.height / 2) - (h / 2);

            // Open popup
            const popup = window.open(
                '<?= base_url("?page=pembayaran&action=print&id=") ?>' + printId,
                'Cetak Struk',
                `width=${w},height=${h},top=${top},left=${left},toolbar=no,location=no,status=no,menubar=no,scrollbars=yes,resizable=yes`
            );

            if (popup) {
                popup.focus();
            }

            // Clean URL
            const newUrl = window.location.protocol + "//" + window.location.host + window.location.pathname + "?page=pembayaran&success=paid";
            window.history.pushState({ path: newUrl }, '', newUrl);

            // Show success toast manually if needed, or rely on clean reload
            // alert('Pembayaran berhasil diproses!');
        }
    });
</script>