<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>Buat Surat Keterangan
        <?= ucfirst($type) ?>
    </h3>
    <a href="<?= base_url('?page=poli') ?>" class="btn btn-secondary">Kembali</a>
</div>

<div class="card shadow-sm" style="max-width: 700px; margin: 0 auto;">
    <div class="card-body">
        <div class="mb-4 p-3 bg-light rounded">
            <strong>Pasien:</strong>
            <?= $pasien['nama'] ?> (
            <?= $pasien['no_rm'] ?>)<br>
            <strong>Umur:</strong>
            <?= date_diff(date_create($pasien['tgl_lahir']), date_create('today'))->y ?> Tahun<br>
            <strong>Alamat:</strong>
            <?= $pasien['alamat'] ?>
        </div>

        <form action="<?= base_url('?page=surat&action=print') ?>" method="POST" target="_blank">
            <input type="hidden" name="type" value="<?= $type ?>">
            <input type="hidden" name="id_pasien" value="<?= $pasien['id'] ?>">

            <?php if ($type == 'sakit'): ?>
                <div class="mb-3">
                    <label class="form-label">Diagnosa / Keluhan</label>
                    <input type="text" name="keterangan" class="form-control" required placeholder="Contoh: Demam Tifoid">
                </div>
                <div class="mb-3">
                    <label class="form-label">Lama Istirahat (Hari)</label>
                    <input type="number" name="lama" class="form-control" required value="3">
                </div>
                <div class="mb-3">
                    <label class="form-label">Mulai Tanggal</label>
                    <input type="date" name="tgl_mulai" class="form-control" required value="<?= date('Y-m-d') ?>">
                </div>
            <?php elseif ($type == 'sehat'): ?>
                <div class="mb-3">
                    <label class="form-label">Keperluan</label>
                    <input type="text" name="keperluan" class="form-control" required
                        placeholder="Contoh: Melamar Pekerjaan">
                </div>
                <div class="mb-3">
                    <label class="form-label">Berat Badan (Kg)</label>
                    <input type="number" name="bb" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Tinggi Badan (Cm)</label>
                    <input type="number" name="tb" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Golongan Darah</label>
                    <select name="gol_darah" class="form-select">
                        <option value="-">-</option>
                        <option value="A">A</option>
                        <option value="B">B</option>
                        <option value="AB">AB</option>
                        <option value="O">O</option>
                    </select>
                </div>
            <?php elseif ($type == 'rujukan'): ?>
                <div class="mb-3">
                    <label class="form-label">Diagnosa Sementara</label>
                    <input type="text" name="diagnosa" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Tujuan Rujukan (RS/Klinik)</label>
                    <input type="text" name="tujuan" class="form-control" required placeholder="Contoh: RSUD Fakfak">
                </div>
                <div class="mb-3">
                    <label class="form-label">Alasan Rujukan</label>
                    <textarea name="alasan" class="form-control" rows="3"></textarea>
                </div>
            <?php endif; ?>

            <div class="text-end">
                <button type="submit" class="btn btn-primary"><i class="fas fa-print me-2"></i> Cetak Surat</button>
            </div>
        </form>
    </div>
</div>