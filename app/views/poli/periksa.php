<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>Pemeriksaan Pasien</h3>
    <a href="<?= base_url('?page=poli') ?>" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
</div>

<div class="row">
    <!-- Patient Info Side -->
    <div class="col-md-4 mb-4">
        <div class="card mb-4">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Data Pasien</h5>
                <div class="dropdown">
                    <button class="btn btn-outline-primary btn-sm dropdown-toggle" type="button"
                        data-bs-toggle="dropdown">
                        <i class="fas fa-print me-1"></i> Buat Surat
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item"
                                href="<?= base_url('?page=surat&action=create&type=sakit&id_pasien=' . $pasien['id_pasien']) ?>"
                                target="_blank">Surat Sakit</a></li>
                        <li><a class="dropdown-item"
                                href="<?= base_url('?page=surat&action=create&type=sehat&id_pasien=' . $pasien['id_pasien']) ?>"
                                target="_blank">Surat Sehat</a></li>
                        <li><a class="dropdown-item"
                                href="<?= base_url('?page=surat&action=create&type=rujukan&id_pasien=' . $pasien['id_pasien']) ?>"
                                target="_blank">Surat Rujukan</a></li>
                    </ul>
                </div>
            </div>
            <div class="card-body text-center">
                <div class="mb-3">
                    <div class="d-inline-flex align-items-center justify-content-center bg-light text-primary rounded-circle"
                        style="width: 80px; height: 80px; font-size: 30px;">
                        <i class="fas fa-user-injured"></i>
                    </div>
                </div>
                <h5 class="fw-bold">
                    <?= $pasien['nama_pasien'] ?>
                </h5>
                <p class="text-muted mb-1">
                    <?= $pasien['no_rm'] ?>
                </p>
                <span class="badge bg-info mb-3">
                    <?= $pasien['nama_poli'] ?>
                </span>

                <hr>

                <div class="text-start small">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">NIK</span>
                        <span class="fw-bold">
                            <?= $pasien['nik'] ?? '-' ?>
                        </span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Tgl Lahir</span>
                        <span class="fw-bold">
                            <?= date('d M Y', strtotime($pasien['tgl_lahir'])) ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm bg-warning-subtle border-warning">
            <div class="card-body">
                <h6 class="fw-bold text-warning-emphasis"><i class="fas fa-exclamation-circle me-1"></i> Keluhan Utama
                </h6>
                <p class="mb-0 mt-2">
                    <?= $pasien['keluhan'] ?>
                </p>
            </div>
        </div>
    </div>

    <!-- Examination Form -->
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold">Input Rekam Medis</div>
            <div class="card-body">
                <form action="<?= base_url('?page=poli&action=store_periksa') ?>" method="POST">
                    <input type="hidden" name="id_daftar_poli" value="<?= $pasien['id'] ?>">

                    <div class="mb-3 position-relative">
                        <label class="form-label fw-bold small text-muted">DIAGNOSA (ICD-10)</label>
                        <input type="hidden" name="kode_diagnosa" id="kode_diagnosa">
                        <input type="text" class="form-control" name="diagnosa" id="search_diagnosa" autocomplete="off"
                            required placeholder="Ketik kode atau nama penyakit (min 2 huruf)...">
                        <div id="diagnosa-results" class="list-group position-absolute w-100 shadow-sm"
                            style="z-index: 1000; max-height: 200px; overflow-y: auto; display: none;"></div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold small text-muted">TINDAKAN / CATATAN</label>
                        <textarea class="form-control" name="tindakan" rows="3"
                            placeholder="Tindakan yang dilakukan..."></textarea>
                    </div>

                    <hr>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="fw-bold m-0"><i class="fas fa-pills me-2"></i> Resep Obat</h6>
                        <button type="button" class="btn btn-sm btn-success" onclick="addObatRow()"><i
                                class="fas fa-plus"></i> Tambah Obat</button>
                    </div>

                    <div id="resep-container">
                        <!-- Dynamic Rows will appear here -->
                    </div>

                    <div class="text-end mt-4">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i> Simpan &
                            Selesai</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Template for JS -->
<template id="obat-row-template">
    <div class="row g-2 mb-2 obat-row align-items-end">
        <div class="col-md-4">
            <label class="form-label small text-muted mb-1">Nama Obat</label>
            <select class="form-select select2-obat" name="obat_id[]" required onchange="checkStock(this)">
                <option value="">-- Pilih Obat --</option>
                <?php foreach ($obatList as $obat): ?>
                    <option value="<?= $obat['id'] ?>" data-stok="<?= $obat['stok'] ?>">
                        <?= $obat['nama_obat'] ?> (Stok: <?= $obat['stok'] ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small text-muted mb-1">Jenis</label>
            <select class="form-select" name="jenis_resep[]" required>
                <option value="internal">Internal</option>
                <option value="eksternal">Resep Luar</option>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small text-muted mb-1">Jumlah</label>
            <input type="number" class="form-control" name="jumlah[]" min="1" value="1" required>
        </div>
        <div class="col-md-3">
            <label class="form-label small text-muted mb-1">Aturan Pakai</label>
            <input type="text" class="form-control" name="aturan_pakai[]" placeholder="3x1 Sesudah makan">
        </div>
        <div class="col-md-1">
            <button type="button" class="btn btn-outline-danger w-100" onclick="removeRow(this)"><i
                    class="fas fa-trash"></i></button>
        </div>
    </div>
</template>

<script>
    // Diagnosa Search Logic
    const searchInput = document.getElementById('search_diagnosa');
    const resultsDiv = document.getElementById('diagnosa-results');
    const kodeInput = document.getElementById('kode_diagnosa');

    searchInput.addEventListener('input', function () {
        const query = this.value;
        if (query.length < 2) {
            resultsDiv.style.display = 'none';
            return;
        }

        fetch('<?= base_url("?page=diagnosa&action=search") ?>&q=' + encodeURIComponent(query))
            .then(resp => resp.json())
            .then(data => {
                resultsDiv.innerHTML = '';
                if (data.length > 0) {
                    data.forEach(item => {
                        const a = document.createElement('a');
                        a.classList.add('list-group-item', 'list-group-item-action');
                        a.innerHTML = `<span class="fw-bold">${item.kode}</span> - ${item.nama_penyakit}`;
                        a.href = '#';
                        a.onclick = (e) => {
                            e.preventDefault();
                            searchInput.value = item.nama_penyakit;
                            kodeInput.value = item.kode;
                            resultsDiv.style.display = 'none';
                        };
                        resultsDiv.appendChild(a);
                    });
                    resultsDiv.style.display = 'block';
                } else {
                    resultsDiv.style.display = 'none';
                }
            });
    });

    // Close dropdown on click outside
    document.addEventListener('click', function (e) {
        if (!searchInput.contains(e.target) && !resultsDiv.contains(e.target)) {
            resultsDiv.style.display = 'none';
        }
    });

    function addObatRow() {
        const template = document.getElementById('obat-row-template');
        const clone = template.content.cloneNode(true);
        document.getElementById('resep-container').appendChild(clone);
    }

    function removeRow(btn) {
        btn.closest('.obat-row').remove();
    }

    // Add one row by default
    document.addEventListener('DOMContentLoaded', () => {
        addObatRow();
    });

    function checkStock(select) {
        const option = select.options[select.selectedIndex];
        const stok = parseInt(option.getAttribute('data-stok')) || 0;
        const row = select.closest('.obat-row');
        const jenisSelect = row.querySelector('select[name="jenis_resep[]"]');

        if (stok <= 0 && select.value !== "") {
            // Auto-switch to External if stock is 0
            if (jenisSelect) {
                jenisSelect.value = 'eksternal';
                // Optional warning
                // alert('Stok obat habis. Otomatis dialihkan ke Resep Luar.');
            }
        } else if (stok > 0) {
            // Default back to internal if stock exists? Maybe not, keep user choice if they manually changed it.
            // But if it was eksternal purely due to stock, maybe revert?
            // Let's just default to internal if it was previously auto-switched? 
            // Simple: Just defaulting to internal if user hasn't touched it is hard to track.
            // Let's just leave it or set to internal.
            if (jenisSelect && jenisSelect.value === 'eksternal') {
                // types: internal, eksternal
                // Don't force back to internal, user might want to buy outside anyway.
            }
        }
    }
</script>