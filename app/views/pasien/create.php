<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>Tambah Pasien Baru</h3>
    <a href="<?= base_url('?page=pasien') ?>" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="<?= base_url('?page=pasien&action=store') ?>" method="POST">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="nik" class="form-label">NIK (16 Digit)</label>
                    <input type="text" class="form-control" name="nik" required maxlength="16"
                        oninput="this.value = this.value.replace(/[^0-9]/g, '');" placeholder="Contoh: 3201...">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="nama" class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control" name="nama" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="tgl_lahir" class="form-label">Tanggal Lahir</label>
                    <input type="date" class="form-control" name="tgl_lahir" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                    <select class="form-select" name="jenis_kelamin" required>
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="agama" class="form-label">Agama</label>
                    <select class="form-select" name="agama">
                        <option value="">- Pilih -</option>
                        <option value="Islam">Islam</option>
                        <option value="Kristen">Kristen</option>
                        <option value="Katolik">Katolik</option>
                        <option value="Hindu">Hindu</option>
                        <option value="Buddha">Buddha</option>
                        <option value="Konghucu">Konghucu</option>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="status_pernikahan" class="form-label">Status Pernikahan</label>
                    <select class="form-select" name="status_pernikahan">
                        <option value="Belum Menikah">Belum Menikah</option>
                        <option value="Menikah">Menikah</option>
                        <option value="Janda">Janda</option>
                        <option value="Duda">Duda</option>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="pekerjaan" class="form-label">Pekerjaan</label>
                    <input type="text" class="form-control" name="pekerjaan">
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="no_hp" class="form-label">Nomor HP / WhatsApp</label>
                    <input type="text" class="form-control" name="no_hp">
                </div>
            </div>

            <div class="mb-3">
                <label for="alamat" class="form-label">Alamat</label>
                <textarea class="form-control" name="alamat" rows="3"></textarea>
            </div>

            <div class="mb-3">
                <label for="no_bpjs" class="form-label">No. BPJS (Opsional - 13 Digit)</label>
                <input type="text" class="form-control" name="no_bpjs" maxlength="13"
                    oninput="this.value = this.value.replace(/[^0-9]/g, '');" placeholder="Kosongkan jika pasien umum">
            </div>

            <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Simpan Data</button>
        </form>
    </div>
</div>