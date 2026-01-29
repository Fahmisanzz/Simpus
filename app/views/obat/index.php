<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>Data Obat & Alkes</h3>
    <a href="<?= base_url('?page=obat&action=create') ?>" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah
        Obat</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Obat</th>
                        <th>Stok</th>
                        <th>Harga</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($obats as $o): ?>
                        <tr class="<?= $o['stok'] < 10 ? 'table-danger' : '' ?>">
                            <td>
                                <?= $o['kode_obat'] ?>
                            </td>
                            <td>
                                <?= $o['nama_obat'] ?>
                            </td>
                            <td>
                                <?php if ($o['stok'] < 10): ?>
                                    <span class="badge bg-danger">
                                        <?= $o['stok'] ?>
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-success">
                                        <?= $o['stok'] ?>
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td>Rp
                                <?= number_format($o['harga'], 0, ',', '.') ?>
                            </td>
                            <td>
                                <a href="<?= base_url('?page=obat&action=edit&id=' . $o['id']) ?>"
                                    class="btn btn-sm btn-warning text-white"><i class="fas fa-edit"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>