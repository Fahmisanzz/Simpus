<div class="row mb-4">
    <div class="col-md-12">
        <a href="<?= base_url('?page=pembayaran') ?>" class="btn btn-secondary mb-3"><i class="fas fa-arrow-left"></i>
            Kembali</a>
        <h2>Detail Pembayaran</h2>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                Rincian Biaya
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th class="text-end">Harga Satuan</th>
                            <th class="text-center">Jml</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Medicines -->
                        <?php foreach ($obats as $obat): ?>
                            <tr>
                                <td><?= htmlspecialchars($obat['nama_obat']) ?></td>
                                <td class="text-end">Rp <?= number_format($obat['harga'], 0, ',', '.') ?></td>
                                <td class="text-center"><?= $obat['jumlah'] ?></td>
                                <td class="text-end">Rp <?= number_format($obat['subtotal'], 0, ',', '.') ?></td>
                            </tr>
                        <?php endforeach; ?>

                        <!-- Service Fee -->
                        <tr>
                            <td>Jasa Pelayanan Medis</td>
                            <td class="text-end">-</td>
                            <td class="text-center">1</td>
                            <td class="text-end">Rp 50.000</td>
                        </tr>

                        <!-- Total -->
                        <tr class="table-dark">
                            <td colspan="3" class="text-end fw-bold" style="color: white !important;">TOTAL TAGIHAN</td>
                            <td class="text-end fw-bold" style="color: white !important;">Rp
                                <?= number_format($payment['total_biaya'], 0, ',', '.') ?>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-success text-white">
                Proses Pembayaran
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label text-muted">Pasien</label>
                    <div class="fw-bold"><?= htmlspecialchars($payment['nama_pasien']) ?></div>
                    <div><?= htmlspecialchars($payment['no_rm']) ?></div>
                    <div>
                        <?php if (!empty($payment['no_bpjs'])): ?>
                            <span class="badge bg-success">BPJS: <?= htmlspecialchars($payment['no_bpjs']) ?></span>
                        <?php else: ?>
                            <span class="badge bg-secondary">Umum / Non-BPJS</span>
                        <?php endif; ?>
                    </div>
                </div>

                <hr>

                <form action="<?= base_url('?page=pembayaran&action=store') ?>" method="POST" id="form-pembayaran">
                    <input type="hidden" name="id_pembayaran" value="<?= $payment['id'] ?>">

                    <div class="mb-3">
                        <label for="metode_bayar" class="form-label">Metode Pembayaran</label>
                        <select name="metode_bayar" id="metode_bayar" class="form-select" required>
                            <?php if (!empty($payment['no_bpjs'])): ?>
                                <option value="BPJS" selected>BPJS (Non-Tunai)</option>
                            <?php else: ?>
                                <option value="Tunai" selected>Tunai</option>
                                <option value="Debit">Debit Card</option>
                                <option value="QRIS">QRIS</option>
                            <?php endif; ?>
                        </select>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-success btn-lg">
                            <i class="fas fa-check-circle"></i> Bayar & Cetak Nota
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('form-pembayaran').addEventListener('submit', function (e) {
        e.preventDefault();
        Swal.fire({
            title: 'Konfirmasi Pembayaran',
            text: "Apakah Anda yakin ingin memproses pembayaran ini?",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#198754',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Proses!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                this.submit();
            }
        });
    });
</script>