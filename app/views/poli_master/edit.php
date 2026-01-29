<div class="row justify-content-center animate__animated animate__fadeInUp">
    <div class="col-lg-8">
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="card-header border-0 py-4 px-4"
                style="background: linear-gradient(135deg, #f6c23e 0%, #fd7e14 100%);">
                <div class="d-flex align-items-center">
                    <div class="bg-white bg-opacity-25 rounded-circle p-3 me-3 text-white">
                        <i class="fas fa-edit fa-2x"></i>
                    </div>
                    <div>
                        <h5 class="m-0 fw-bold text-white">Edit Data Poli</h5>
                        <p class="m-0 text-white-50 small">Perbarui informasi poliklinik di bawah ini.</p>
                    </div>
                </div>
            </div>
            <div class="card-body p-5">
                <form action="<?= base_url('?page=poli_master&action=update') ?>" method="POST">
                    <input type="hidden" name="id" value="<?= $poli['id'] ?>">

                    <div class="mb-4">
                        <label class="form-label fw-bold text-dark small text-uppercase">Nama Poliklinik</label>
                        <div class="input-group input-group-lg shadow-sm rounded-3 overflow-hidden">
                            <span class="input-group-text bg-light border-0"><i
                                    class="fas fa-clinic-medical text-muted"></i></span>
                            <input type="text" name="nama_poli" class="form-control border-0 bg-light"
                                value="<?= htmlspecialchars($poli['nama_poli']) ?>" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-bold text-dark small text-uppercase">Kode Poli</label>
                            <div class="input-group shadow-sm rounded-3 overflow-hidden">
                                <span class="input-group-text bg-light border-0"><i
                                        class="fas fa-tag text-muted"></i></span>
                                <input type="text" name="kode_poli" class="form-control border-0 bg-light" maxlength="1"
                                    style="text-transform: uppercase;"
                                    value="<?= htmlspecialchars($poli['kode_poli'] ?? 'A') ?>" required>
                            </div>
                            <small class="text-muted ms-1">Maksimal 1 karakter huruf.</small>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-bold text-dark small text-uppercase">Biaya Jasa Dokter</label>
                            <div class="input-group shadow-sm rounded-3 overflow-hidden">
                                <span class="input-group-text bg-light border-0 fw-bold text-muted">Rp</span>
                                <input type="number" name="biaya_jasa" class="form-control border-0 bg-light"
                                    value="<?= htmlspecialchars($poli['biaya_jasa'] ?? 50000) ?>" required>
                            </div>
                        </div>
                    </div>

                    <div class="mb-5">
                        <label class="form-label fw-bold text-dark small text-uppercase">Status Operasional</label>
                        <div class="d-flex gap-3">
                            <div class="form-check custom-radio-card flex-fill">
                                <input class="form-check-input d-none" type="radio" name="status" id="statusBuka"
                                    value="buka" <?= $poli['status'] == 'buka' ? 'checked' : '' ?>>
                                <label class="form-check-label card p-3 border-2 text-center h-100 cursor-pointer"
                                    for="statusBuka">
                                    <i class="fas fa-door-open fa-2x mb-2 text-success"></i>
                                    <div class="fw-bold">Buka</div>
                                    <small class="text-muted">Layanan aktif</small>
                                </label>
                            </div>
                            <div class="form-check custom-radio-card flex-fill">
                                <input class="form-check-input d-none" type="radio" name="status" id="statusTutup"
                                    value="tutup" <?= $poli['status'] == 'tutup' ? 'checked' : '' ?>>
                                <label class="form-check-label card p-3 border-2 text-center h-100 cursor-pointer"
                                    for="statusTutup">
                                    <i class="fas fa-door-closed fa-2x mb-2 text-secondary"></i>
                                    <div class="fw-bold">Tutup</div>
                                    <small class="text-muted">Sementara tidak aktif</small>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                        <a href="<?= base_url('?page=poli_master') ?>"
                            class="btn btn-light text-muted fw-bold px-4 rounded-pill">
                            <i class="fas fa-arrow-left me-2"></i> Batal
                        </a>
                        <button type="submit"
                            class="btn btn-warning btn-lg rounded-pill px-5 fw-bold shadow-lg text-white"
                            style="background: linear-gradient(90deg, #f6c23e 0%, #fd7e14 100%); border: none;">
                            <i class="fas fa-save me-2"></i> Update Poli
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .rounded-4 {
        border-radius: 1rem !important;
    }

    .custom-radio-card .card {
        transition: all 0.2s ease;
        border-color: #eaecf4;
    }

    .custom-radio-card input:checked+.card {
        border-color: #f6c23e;
        background-color: #fffbf2;
        box-shadow: 0 0.5rem 1rem rgba(246, 194, 62, 0.15) !important;
    }

    .custom-radio-card input:checked+.card i {
        transform: scale(1.1);
        transition: transform 0.2s;
    }

    .cursor-pointer {
        cursor: pointer;
    }

    /* Remove default focus outline and add custom subtle shadow */
    .form-control:focus {
        box-shadow: none;
        background-color: #fff !important;
    }

    .input-group:focus-within {
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1) !important;
        background-color: #fff;
    }

    .input-group:focus-within .input-group-text,
    .input-group:focus-within .form-control {
        background-color: #fff !important;
    }
</style>