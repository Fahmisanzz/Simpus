<div class="container-fluid py-4">
    <!-- Header Card -->
    <div class="card border-0 shadow-sm mb-4"
        style="border-radius: 20px; background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);">
        <div class="card-body p-4 text-white d-flex align-items-center justify-content-between">
            <div>
                <h4 class="fw-bold mb-1"><i class="fas fa-file-medical-alt me-2"></i>Screening Awal Pasien</h4>
                <p class="mb-0 opacity-75">Input Tanda-Tanda Vital & Keluhan Awal</p>
            </div>
            <div class="bg-white text-primary rounded-pill px-4 py-2 fw-bold shadow-sm">
                <i class="fas fa-clinic-medical me-2"></i> <?= htmlspecialchars($visit['nama_poli']) ?>
            </div>
        </div>
    </div>

    <!-- Main Form Layout -->
    <div class="row">
        <!-- Sidebar: Patient Info -->
        <div class="col-lg-4 mb-4">
            <div class="card border-0 shadow-lg" style="border-radius: 20px;">
                <div class="card-body text-center p-5">
                    <div class="avatar-initial rounded-circle bg-light text-primary fw-bold d-flex justify-content-center align-items-center mx-auto mb-4 shadow-sm align-middle"
                        style="width: 100px; height: 100px; font-size: 3rem; border: 4px solid #f8f9fc;">
                        <?= strtoupper(substr($visit['nama'], 0, 1)) ?>
                    </div>
                    <h4 class="fw-bold text-dark mb-1"><?= htmlspecialchars($visit['nama']) ?></h4>
                    <p class="text-muted mb-4"><?= htmlspecialchars($visit['no_rm']) ?></p>

                    <div class="d-flex justify-content-center gap-2 mb-4">
                        <span class="badge bg-light text-dark border px-3 py-2 rounded-pill">
                            <i class="fas fa-calendar-alt me-1"></i> <?= $visit['tgl_lahir'] ?>
                        </span>
                        <span class="badge bg-light text-dark border px-3 py-2 rounded-pill">
                            <i class="fas fa-user-clock me-1"></i>
                            <?= date_diff(date_create($visit['tgl_lahir']), date_create('today'))->y ?> Tahun
                        </span>
                    </div>

                    <div class="alert alert-info border-0 bg-opacity-10 mb-0" style="border-radius: 15px;">
                        <small class="text-uppercase fw-bold text-info" style="font-size: 0.7rem;">STATUS SAAT
                            INI</small>
                        <div class="fw-bold fs-5 mt-1 text-info"><i class="fas fa-clock me-2"></i> Menunggu Screening
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form: Screening Inputs -->
        <div class="col-lg-8">
            <form action="<?= base_url('?page=screening&action=store') ?>" method="POST">
                <input type="hidden" name="id_daftar_poli" value="<?= $visit['id'] ?>">

                <div class="card border-0 shadow-lg mb-4" style="border-radius: 20px;">
                    <div class="card-header bg-white border-0 py-3 px-4">
                        <h6 class="fw-bold text-primary mb-0"><i class="fas fa-heartbeat me-2"></i> Tanda - Tanda Vital
                            (TTV)</h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label text-muted fw-bold small">BERAT BADAN (KG)</label>
                                <div class="input-group shadow-sm">
                                    <span class="input-group-text bg-light border-0"><i
                                            class="fas fa-weight"></i></span>
                                    <input type="number" step="0.1" name="berat_badan"
                                        class="form-control border-0 bg-light" placeholder="0.0" required
                                        style="height: 50px;">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted fw-bold small">TINGGI BADAN (CM)</label>
                                <div class="input-group shadow-sm">
                                    <span class="input-group-text bg-light border-0"><i
                                            class="fas fa-ruler-vertical"></i></span>
                                    <input type="number" step="0.1" name="tinggi_badan"
                                        class="form-control border-0 bg-light" placeholder="0.0" required
                                        style="height: 50px;">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted fw-bold small">SUHU TUBUH (°C)</label>
                                <div class="input-group shadow-sm">
                                    <span class="input-group-text bg-light border-0"><i
                                            class="fas fa-thermometer-half text-danger"></i></span>
                                    <input type="number" step="0.1" name="suhu_tubuh"
                                        class="form-control border-0 bg-light" placeholder="36.5" required
                                        style="height: 50px;">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted fw-bold small">TEKANAN DARAH (mmHg)</label>
                                <div class="input-group shadow-sm">
                                    <span class="input-group-text bg-light border-0"><i
                                            class="fas fa-heart text-danger"></i></span>
                                    <input type="text" name="tekanan_darah" class="form-control border-0 bg-light"
                                        placeholder="120/80" required style="height: 50px;">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-lg mb-4" style="border-radius: 20px;">
                    <div class="card-header bg-white border-0 py-3 px-4">
                        <h6 class="fw-bold text-dark mb-0"><i class="fas fa-comment-medical me-2 text-warning"></i>
                            Anamnesa & Keluhan</h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="form-group mb-4">
                            <label class="form-label text-muted fw-bold small">KELUHAN UTAMA</label>
                            <textarea name="keluhan_utama" class="form-control border-0 bg-light shadow-sm" rows="3"
                                placeholder="Jelaskan keluhan utama pasien secara detail..." required
                                style="border-radius: 15px; padding: 15px;"></textarea>
                        </div>

                        <!-- Conditional Fields -->
                        <?php if (stripos($visit['nama_poli'], 'KIA') !== false): ?>
                            <div class="alert alert-success border-0 bg-opacity-10 rounded-3 p-4">
                                <h6 class="fw-bold text-success mb-3"><i class="fas fa-baby-carriage me-2"></i>Pemeriksaan
                                    Khusus KIA (Ibu & Anak)</h6>
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="small fw-bold text-muted">HPHT (Hari Pertama Haid Terakhir)</label>
                                        <input type="date" name="hpht" class="form-control border-0 shadow-sm">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="small fw-bold text-muted">Lingkar Lengan Atas (LiLA) - cm</label>
                                        <input type="number" step="0.1" name="lingkar_lengan"
                                            class="form-control border-0 shadow-sm" placeholder="23.5">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="small fw-bold text-muted">DJJ (Detak Jantung Janin)</label>
                                        <input type="text" name="djj" class="form-control border-0 shadow-sm"
                                            placeholder="x/menit">
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>

                        <?php if (stripos($visit['nama_poli'], 'Gigi') !== false): ?>
                            <div class="alert alert-primary border-0 bg-opacity-10 rounded-3 p-4">
                                <h6 class="fw-bold text-primary mb-3"><i class="fas fa-tooth me-2"></i>Pemeriksaan Khusus
                                    Gigi & Mulut</h6>
                                <div class="form-group">
                                    <label class="small fw-bold text-muted">Riwayat Sakit Gigi / Kondisi Awal</label>
                                    <textarea name="riwayat_sakit_gigi" class="form-control border-0 shadow-sm" rows="2"
                                        placeholder="Contoh: Gigi berlubang kanan bawah, gusi bengkak sejak 2 hari lalu..."></textarea>
                                </div>
                            </div>
                        <?php endif; ?>

                        <?php if (stripos($visit['nama_poli'], 'Lansia') !== false): ?>
                            <div class="alert alert-warning border-0 bg-opacity-10 rounded-3 p-4">
                                <h6 class="fw-bold text-warning-dark mb-3"><i class="fas fa-blind me-2"></i>Geriatri /
                                    Lansia</h6>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="small fw-bold text-muted">Status Mental</label>
                                        <select name="status_mental" class="form-select border-0 shadow-sm">
                                            <option value="Sadar" selected>Sadar Penuh</option>
                                            <option value="Sedikit Bingung">Sedikit Bingung</option>
                                            <option value="Bingung">Bingung / Disorientasi</option>
                                            <option value="Tidak Sadar">Tidak Respon</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="small fw-bold text-muted">Resiko Jatuh</label>
                                        <select name="resiko_jatuh" class="form-select border-0 shadow-sm">
                                            <option value="Rendah" selected>Resiko Rendah</option>
                                            <option value="Sedang">Resiko Sedang</option>
                                            <option value="Tinggi">Resiko Tinggi (Perlu Alat Bantu)</option>
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <label class="small fw-bold text-muted">Catatan Tambahan (Alergi / Obat
                                            Rutin)</label>
                                        <input type="text" name="catatan_lansia" class="form-control border-0 shadow-sm"
                                            placeholder="Contoh: Alergi Antibiotik, Rutin obat hipertensi...">
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>

                        <?php if (stripos($visit['nama_poli'], 'Gizi') !== false): ?>
                            <div class="alert alert-success border-0 bg-opacity-10 rounded-3 p-4">
                                <h6 class="fw-bold text-success mb-3"><i class="fas fa-apple-alt me-2"></i>Pemeriksaan Gizi
                                </h6>
                                <div class="row g-3">
                                    <div class="col-12">
                                        <label class="small fw-bold text-muted">Riwayat Alergi Makanan</label>
                                        <input type="text" name="alergi_makanan" class="form-control border-0 shadow-sm"
                                            placeholder="Contoh: Seafood, Kacang-kacangan, Telur...">
                                    </div>
                                    <div class="col-12">
                                        <label class="small fw-bold text-muted">Pantangan / Pola Makan</label>
                                        <textarea name="pantangan_makanan" class="form-control border-0 shadow-sm" rows="2"
                                            placeholder="Contoh: Rendah Garam, Tidak makan daging merah..."></textarea>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>

                    </div>
                </div>

                <div class="d-flex gap-3">
                    <button type="submit" class="btn btn-primary btn-lg flex-grow-1 shadow-sm fw-bold"
                        style="border-radius: 50px; padding: 15px;">
                        <i class="fas fa-paper-plane me-2"></i> SIMPAN & KIRIM KE DOKTER
                    </button>
                    <a href="<?= base_url('?page=screening') ?>"
                        class="btn btn-light btn-lg shadow-sm text-muted fw-bold"
                        style="border-radius: 50px; padding: 15px 30px;">
                        BATAL
                    </a>
                </div>

            </form>
        </div>
    </div>
</div>