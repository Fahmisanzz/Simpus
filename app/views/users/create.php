<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Tambah User Baru</h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Form User Baru</h6>
        </div>
        <div class="card-body">
            <form action="<?= base_url('?page=user&action=store') ?>" method="POST">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="fullname" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <div class="input-group">
                        <input type="password" name="password" id="password" class="form-control" required>
                        <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <script>
                    document.getElementById('togglePassword').addEventListener('click', function () {
                        const passwordInput = document.getElementById('password');
                        const icon = this.querySelector('i');

                        if (passwordInput.type === 'password') {
                            passwordInput.type = 'text';
                            icon.classList.remove('fa-eye');
                            icon.classList.add('fa-eye-slash');
                        } else {
                            passwordInput.type = 'password';
                            icon.classList.remove('fa-eye-slash');
                            icon.classList.add('fa-eye');
                        }
                    });
                </script>

                <div class="form-group">
                    <label>Role</label>
                    <select name="role" id="roleSelect" class="form-control" required onchange="togglePoli()">
                        <option value="admin">Admin</option>
                        <option value="loket">Loket</option>
                        <option value="perawat">Perawat</option>
                        <option value="poli">Dokter Poli</option>
                        <option value="apoteker">Apoteker</option>
                    </select>
                </div>

                <div class="form-group" id="poliGroup" style="display: none;">
                    <label>Assigned Poli (Untuk Dokter)</label>
                    <select name="id_poli" class="form-control">
                        <option value="">-- Pilih Poli --</option>
                        <?php
                        // Fetch Polis for dropdown (Need to pass from controller, assume $polis exists if passed properly, else fetch here or handle in controller)
                        // In create() controller we didn't fetch polis yet. Let's fix controller too.
                        if (isset($polis)) {
                            foreach ($polis as $p) {
                                echo '<option value="' . $p['id'] . '">' . htmlspecialchars($p['nama_poli']) . '</option>';
                            }
                        }
                        ?>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="<?= base_url('?page=user') ?>" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>

<script>
    function togglePoli() {
        var role = document.getElementById('roleSelect').value;
        var poliGroup = document.getElementById('poliGroup');
        if (role === 'poli') {
            poliGroup.style.display = 'block';
        } else {
            poliGroup.style.display = 'none';
        }
    }
</script>