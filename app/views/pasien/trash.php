<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>Tempat Sampah Data Pasien</h3>
    <a href="<?= base_url('?page=pasien') ?>" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali ke
        Data Pasien</a>
</div>

<div class="card shadow-sm border-left-danger">
    <div class="card-body">
        <div class="alert alert-warning">
            <i class="fas fa-exclamation-triangle"></i> Data di sini sudah dihapus. Anda bisa memulihkannya atau
            menghapusnya secara permanen.
        </div>
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>No RM</th>
                        <th>NIK</th>
                        <th>Nama</th>
                        <th>Dihapus Pada</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($deletedPasiens)): ?>
                        <tr>
                            <td colspan="5" class="text-center">Tidak ada data di tempat sampah.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($deletedPasiens as $p): ?>
                            <tr>
                                <td>
                                    <?= $p['no_rm'] ?>
                                </td>
                                <td>
                                    <?= $p['nik'] ?>
                                </td>
                                <td>
                                    <?= $p['nama'] ?>
                                </td>
                                <td>
                                    <?= date('d/m/Y H:i', strtotime($p['deleted_at'])) ?>
                                </td>
                                <td>
                                    <a href="<?= base_url('?page=pasien&action=restore&id=' . $p['id']) ?>"
                                        class="btn btn-sm btn-success" title="Pulihkan Data"
                                        onclick="return confirm('Kembalikan data ini ke daftar aktif?')">
                                        <i class="fas fa-trash-restore"></i> Pulihkan
                                    </a>
                                    <a href="<?= base_url('?page=pasien&action=force_delete&id=' . $p['id']) ?>"
                                        class="btn btn-sm btn-danger" title="Hapus Permanen"
                                        onclick="return confirm('PERINGATAN: Data ini akan dihapus permanen dan TIDAK BISA DIKEMBALIKAN. Lanjutkan?')">
                                        <i class="fas fa-times"></i> Hapus Permanen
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