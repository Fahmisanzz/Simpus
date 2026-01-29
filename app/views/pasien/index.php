<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold text-dark mb-0">Data Pasien</h3>
        <p class="text-muted small mb-0">Kelola data pasien dan kartu identitas</p>
    </div>
    <div class="d-flex gap-2">
        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
            <a href="<?= base_url('?page=pasien&action=regenerate') ?>" class="btn btn-outline-warning"
                onclick="return confirm('Ini akan membuat ulang SEMUA barcode pasien. Lanjutkan?')"><i
                    class="fas fa-sync me-1"></i>
                Fix Barcodes</a>
        <?php endif; ?>
        <a href="<?= base_url('?page=pasien&action=create') ?>" class="btn btn-primary rounded-pill px-4">
            <i class="fas fa-user-plus me-2"></i> Tambah Pasien
        </a>
    </div>
</div>

<!-- Search & Filter Card -->
<div class="card shadow-sm border-0 rounded-4 mb-4">
    <div class="card-body p-3">
        <form action="<?= base_url() ?>" method="GET" class="row g-2 align-items-center">
            <input type="hidden" name="page" value="pasien">
            <div class="col-md">
                <div class="input-group">
                    <span class="input-group-text bg-light border-0"><i class="fas fa-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control bg-light border-0"
                        placeholder="Cari berdasarkan Nama, No RM, atau NIK..."
                        value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
                </div>
            </div>
            <div class="col-md-auto">
                <button type="submit" class="btn btn-dark w-100">Cari Data</button>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm border-0 rounded-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="min-width: 800px;">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 py-3 text-uppercase text-muted small fw-bold">Pasien</th>
                        <th class="py-3 text-uppercase text-muted small fw-bold">NIK & Umur</th>
                        <th class="py-3 text-uppercase text-muted small fw-bold">Gender</th>
                        <th class="py-3 text-uppercase text-muted small fw-bold">Penjamin</th>
                        <th class="pe-4 py-3 text-uppercase text-muted small fw-bold text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($pasiens)): ?>
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <img src="<?= base_url('assets/img/no-data.svg') ?>" alt="Empty"
                                    style="width: 80px; opacity: 0.5;"
                                    onerror="this.style.display='none'; this.nextElementSibling.innerHTML='<i class=\'fas fa-user-slash fa-3x mb-3\'></i>';">
                                <p class="mt-2">Data pasien tidak ditemukan.</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($pasiens as $p): ?>
                            <tr>
                                <td class="ps-4 py-3">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-circle bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center me-3 fw-bold"
                                            style="width: 40px; height: 40px; font-size: 1.1em;">
                                            <?= substr(strtoupper($p['nama']), 0, 1) ?>
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark"><?= $p['nama'] ?></div>
                                            <div class="d-flex align-items-center gap-2">
                                                <span
                                                    class="badge bg-light text-secondary border border-secondary-subtle font-monospace">
                                                    <?= $p['no_rm'] ?>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="text-dark"><?= $p['nik'] ?></div>
                                    <small class="text-muted">
                                        <?= date_diff(date_create($p['tgl_lahir']), date_create('today'))->y ?> Tahun
                                    </small>
                                </td>
                                <td>
                                    <?php if ($p['jenis_kelamin'] == 'L'): ?>
                                        <span class="badge bg-blue-subtle text-blue rounded-pill">
                                            <i class="fas fa-mars me-1"></i> Pria
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-pink-subtle text-pink rounded-pill">
                                            <i class="fas fa-venus me-1"></i> Wanita
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($p['no_bpjs']): ?>
                                        <span
                                            class="badge bg-success-subtle text-success border border-success-subtle rounded-pill">
                                            <i class="fas fa-check-circle me-1"></i> BPJS
                                        </span>
                                    <?php else: ?>
                                        <span
                                            class="badge bg-secondary-subtle text-secondary border border-secondary-subtle rounded-pill">
                                            Umum
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="pe-4 text-end">
                                    <div class="btn-group">
                                        <a href="<?= base_url('?page=pasien&action=show&id=' . $p['id']) ?>"
                                            class="btn btn-sm btn-light text-primary" data-bs-toggle="tooltip"
                                            title="Lihat Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="<?= base_url('?page=pasien&action=edit&id=' . $p['id']) ?>"
                                            class="btn btn-sm btn-light text-warning" data-bs-toggle="tooltip"
                                            title="Edit Data">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="<?= base_url('?page=pasien&action=cetakKartu&id=' . $p['id']) ?>"
                                            class="btn btn-sm btn-light text-dark" title="Cetak Kartu" target="_blank">
                                            <i class="fas fa-id-card"></i>
                                        </a>
                                        <a href="<?= base_url('?page=pasien&action=delete&id=' . $p['id']) ?>"
                                            class="btn btn-sm btn-light text-danger" title="Hapus Data"
                                            onclick="return confirm('Yakin ingin menghapus data pasien ini?')">
                                            <i class="fas fa-trash"></i>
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
    /* Helper classes for badges if not in main css */
    .bg-blue-subtle {
        background-color: #dbeafe !important;
    }

    .text-blue {
        color: #1e40af !important;
    }

    .bg-pink-subtle {
        background-color: #fce7f3 !important;
    }

    .text-pink {
        color: #be185d !important;
    }
</style>