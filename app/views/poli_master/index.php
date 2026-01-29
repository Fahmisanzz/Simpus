<div class="row mb-4 align-items-center">
    <div class="col-md-6">
        <h2 class="fw-bold text-dark mb-0 animate__animated animate__fadeInLeft">Manajemen Poliklinik</h2>
        <p class="text-muted small mb-0 animate__animated animate__fadeInLeft animate__delay-1s">
            Atur daftar poli, kode antrian, dan status layanan.
        </p>
    </div>
    <div class="col-md-6 text-md-end animate__animated animate__fadeInRight">
        <a href="<?= base_url('?page=poli_master&action=create') ?>"
            class="btn btn-primary rounded-pill shadow-lg px-4 py-2 fw-bold text-uppercase"
            style="background: linear-gradient(90deg, #4e73df 0%, #224abe 100%); border: none; transition: transform 0.2s;">
            <i class="fas fa-plus-circle me-2"></i> Tambah Poli Baru
        </a>
    </div>
</div>

<div class="card border-0 shadow-lg rounded-4 overflow-hidden animate__animated animate__fadeInUp">
    <div class="card-header border-0 py-3 px-4 d-flex justify-content-between align-items-center"
        style="background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);">
        <h6 class="m-0 fw-bold text-primary"><i class="fas fa-clinic-medical me-2"></i> Daftar Poliklinik Aktif</h6>
        <div class="input-group input-group-sm" style="width: 250px;">
            <span class="input-group-text bg-white border-end-0 rounded-start-pill text-muted"><i
                    class="fas fa-search"></i></span>
            <input type="text" class="form-control border-start-0 rounded-end-pill" placeholder="Cari Poli..."
                id="searchPoli">
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="poliTable">
                <thead class="bg-light text-secondary text-uppercase small fw-bold">
                    <tr>
                        <th class="px-4 py-3 border-0">Kode</th>
                        <th class="py-3 border-0">Nama Poli</th>
                        <th class="py-3 border-0">Biaya Jasa</th>
                        <th class="py-3 border-0">Status Operasional</th>
                        <th class="px-4 py-3 border-0 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($polis)): ?>
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="fas fa-clinic-medical fa-3x mb-3 text-gray-300"></i>
                                    <p class="mb-0 fw-bold">Belum ada data Poliklinik</p>
                                    <small>Klik tombol tambah untuk membuat baru.</small>
                                </div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($polis as $poli): ?>
                            <tr class="border-bottom border-light transition-hover">
                                <td class="px-4">
                                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-3 px-3 py-2 fw-bold"
                                        style="font-size: 0.9rem;">
                                        <?= $poli['kode_poli'] ?? substr($poli['nama_poli'], 0, 1) ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark fs-6"><?= htmlspecialchars($poli['nama_poli']) ?></div>
                                    <small class="text-muted">ID: #<?= $poli['id'] ?></small>
                                </td>
                                <td>
                                    <div class="fw-bold text-secondary">Rp
                                        <?= number_format($poli['biaya_jasa'] ?? 0, 0, ',', '.') ?></div>
                                </td>
                                <td>
                                    <?php if ($poli['status'] == 'buka'): ?>
                                        <span
                                            class="badge rounded-pill bg-success bg-opacity-10 text-success border border-success px-3 py-2">
                                            <i class="fas fa-check-circle me-1"></i> BUKA
                                        </span>
                                    <?php else: ?>
                                        <span
                                            class="badge rounded-pill bg-secondary bg-opacity-10 text-secondary border border-secondary px-3 py-2">
                                            <i class="fas fa-lock me-1"></i> TUTUP
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-4 text-end">
                                    <div class="btn-group shadow-sm rounded-pill overflow-hidden" role="group">
                                        <a href="<?= base_url('?page=poli_master&action=edit&id=' . $poli['id']) ?>"
                                            class="btn btn-sm btn-light text-primary fw-bold px-3 hover-primary">
                                            <i class="fas fa-edit me-1"></i> Edit
                                        </a>
                                        <a href="<?= base_url('?page=poli_master&action=delete&id=' . $poli['id']) ?>"
                                            class="btn btn-sm btn-light text-danger fw-bold px-3 hover-danger"
                                            onclick="return confirm('Hapus Poli <?= htmlspecialchars($poli['nama_poli']) ?>? Data kunjungan terkait mungkin akan error.')">
                                            <i class="fas fa-trash-alt"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    .rounded-4 {
        border-radius: 1rem !important;
    }

    .transition-hover {
        transition: background-color 0.2s ease;
    }

    .transition-hover:hover {
        background-color: #f8f9fc;
    }

    .hover-primary:hover {
        background-color: #4e73df !important;
        color: white !important;
    }

    .hover-danger:hover {
        background-color: #e74a3b !important;
        color: white !important;
    }

    /* Custom Search Filter logic simple */
</style>

<script>
    document.getElementById('searchPoli').addEventListener('keyup', function () {
        let filter = this.value.toUpperCase();
        let rows = document.getElementById('poliTable').getElementsByTagName('tr');
        for (let i = 1; i < rows.length; i++) {
            let txtValue = rows[i].textContent || rows[i].innerText;
            if (txtValue.toUpperCase().indexOf(filter) > -1) {
                rows[i].style.display = "";
            } else {
                rows[i].style.display = "none";
            }
        }
    });
</script>