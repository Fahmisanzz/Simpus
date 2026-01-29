<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>Tambah Obat Baru</h3>
    <a href="<?= base_url('?page=obat') ?>" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="<?= base_url('?page=obat&action=store') ?>" method="POST">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="kode_obat" class="form-label">Kode Obat</label>
                    <input type="text" class="form-control" name="kode_obat" required placeholder="Ex: OB-001">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="nama_obat" class="form-label">Nama Obat</label>
                    <input type="text" class="form-control" name="nama_obat" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="stok" class="form-label">Stok Awal</label>
                    <input type="number" class="form-control" name="stok" required min="0">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="harga" class="form-label">Harga Satuan (Rp)</label>
                    <input type="number" class="form-control" name="harga" required min="0">
                </div>
            </div>

            <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Simpan Data</button>
        </form>
    </div>
</div>