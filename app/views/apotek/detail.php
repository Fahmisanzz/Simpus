<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>Proses Resep Obat</h3>
    <a href="<?= base_url('?page=apotek') ?>" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
</div>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <h5 class="card-title fw-bold text-primary mb-3">Info Pasien</h5>
                <div class="mb-2">
                    <small class="text-muted d-block">Nama Pasien</small>
                    <span class="fw-bold fs-5">
                        <?= $data['nama_pasien'] ?>
                    </span>
                </div>
                <div class="mb-2">
                    <small class="text-muted d-block">No. RM</small>
                    <span class="fw-bold">
                        <?= $data['no_rm'] ?>
                    </span>
                </div>
                <div class="mb-2">
                    <small class="text-muted d-block">Poli Asal</small>
                    <span class="badge bg-info bg-opacity-10 text-info">
                        <?= $data['nama_poli'] ?>
                    </span>
                </div>
                <hr>
                <div class="alert alert-info small mb-0">
                    <i class="fas fa-info-circle me-1"></i> Pastikan stok fisik tersedia sebelum konfirmasi.
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white fw-bold">
                <i class="fas fa-capsules me-2 text-success"></i> Rincian Resep
            </div>
            <div class="card-body p-0">
                <form action="<?= base_url('?page=apotek&action=process') ?>" method="POST" id="formProses">
                    <input type="hidden" name="id_daftar_poli" value="<?= $data['id'] ?>">
                    <input type="hidden" name="id_rekam_medis" value="<?= $data['id_rekam_medis'] ?>">

                    <div class="table-responsive">
                        <table class="table table-striped mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-3">Nama Obat</th>
                                    <th>Jml</th>
                                    <th>Aturan Pakai</th>
                                    <th>Jenis</th>
                                    <th>Stok Sistem</th>
                                    <th>Status Stok</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($resep)): ?>
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-muted">Tidak ada resep obat (mungkin
                                            hanya jasa/tindakan).</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($resep as $item): ?>
                                        <tr>
                                            <td class="ps-3 fw-bold">
                                                <?= $item['nama_obat'] ?>
                                            </td>
                                            <td>
                                                <?= $item['jumlah'] ?>
                                            </td>
                                            <td>
                                                <?= $item['aturan_pakai'] ?>
                                            </td>
                                            <td>
                                                <?php if ($item['jenis_resep'] == 'internal'): ?>
                                                    <span class="badge bg-success">Internal</span>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary">Resep Luar</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?= $item['stok'] ?>
                                            </td>
                                            <td>
                                                <?php if ($item['jenis_resep'] == 'eksternal'): ?>
                                                    <span class="text-muted small"><i class="fas fa-check"></i> Luar</span>
                                                <?php elseif ($item['stok'] >= $item['jumlah']): ?>
                                                    <span class="text-success small fw-bold"><i class="fas fa-check-circle"></i>
                                                        Tersedia</span>
                                                <?php else: ?>
                                                    <span class="text-danger small fw-bold"><i class="fas fa-times-circle"></i>
                                                        Kurang!</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="p-3 bg-light d-flex justify-content-between align-items-center">
                        <div class="text-muted small">
                            Klik tombol di kanan untuk memproses resep dan memotong stok.
                        </div>
                        <button type="submit" class="btn btn-success px-4" <?= empty($resep) ? '' : '' ?>>
                            <i class="fas fa-check-double me-2"></i> Konfirmasi & Serahkan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('formProses').addEventListener('submit', function (e) {
        e.preventDefault();

        Swal.fire({
            title: 'Konfirmasi Penyerahan',
            text: "Pastikan obat sudah disiapkan sesuai resep. Stok akan dikurangi otomatis.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#198754', // success color
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Proses & Serahkan',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                this.submit();
            }
        });
    });
</script>