<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Edit User</h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Edit User: <?= htmlspecialchars($user['username']) ?></h6>
        </div>
        <div class="card-body">
            <form action="<?= base_url('?page=user&action=update') ?>" method="POST">
                <input type="hidden" name="id" value="<?= $user['id'] ?>">

                <div class="form-group">
                    <label>Username</label>
                    <input type="text" class="form-control" value="<?= htmlspecialchars($user['username']) ?>" readonly>
                    <small class="text-muted">Username tidak dapat diubah.</small>
                </div>

                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="fullname" class="form-control"
                        value="<?= htmlspecialchars($user['fullname']) ?>" required>
                </div>

                <div class="form-group">
                    <label>Password Baru</label>
                    <div class="input-group">
                        <input type="password" name="password" id="password" class="form-control"
                            placeholder="Kosongkan jika tidak ingin mengubah password">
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
                        <option value="admin" <?= $user['role'] == 'admin' ? 'selected' : '' ?>>Admin</option>
                        <option value="loket" <?= $user['role'] == 'loket' ? 'selected' : '' ?>>Loket</option>
                        <option value="perawat" <?= $user['role'] == 'perawat' ? 'selected' : '' ?>>Perawat</option>
                        <option value="poli" <?= $user['role'] == 'poli' ? 'selected' : '' ?>>Dokter Poli</option>
                        <option value="apoteker" <?= $user['role'] == 'apoteker' ? 'selected' : '' ?>>Apoteker</option>
                    </select>
                </div>

                <div class="form-group" id="poliGroup" style="display: none;">
                    <label>Assigned Poli (Untuk Dokter)</label>
                    <select name="id_poli" class="form-control">
                        <option value="">-- Pilih Poli --</option>
                        <?php foreach ($polis as $p): ?>
                            <option value="<?= $p['id'] ?>" <?= $user['id_poli'] == $p['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($p['nama_poli']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">Update User</button>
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
            poliGroup.querySelector('select').value = '';
        }
    }
    // Run on load
    togglePoli();
</script>