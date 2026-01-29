<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Manajemen User</h2>
    <a href="<?= base_url('?page=user&action=create') ?>" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah
        User</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Fullname</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Dibuat Pada</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($users)): ?>
                        <tr>
                            <td colspan="6" class="text-center">Tidak ada user found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($users as $k => $u): ?>
                            <tr>
                                <td>
                                    <?= $k + 1 ?>
                                </td>
                                <td>
                                    <div class="fw-bold">
                                        <?= htmlspecialchars($u['fullname']) ?>
                                    </div>
                                    <div class="small text-muted">ID:
                                        <?= $u['id'] ?>
                                    </div>
                                </td>
                                <td>
                                    <?= htmlspecialchars($u['username']) ?>
                                </td>
                                <td>
                                    <?php
                                    $badges = [
                                        'admin' => 'bg-danger',
                                        'loket' => 'bg-info',
                                        'poli' => 'bg-success',
                                        'apoteker' => 'bg-warning'
                                    ];
                                    $badge = $badges[$u['role']] ?? 'bg-secondary';
                                    ?>
                                    <span class="badge <?= $badge ?> rounded-pill">
                                        <?= ucfirst($u['role']) ?>
                                    </span>
                                </td>
                                <td>
                                    <?= date('d M Y H:i', strtotime($u['created_at'])) ?>
                                </td>
                                <td>
                                    <a href="<?= base_url('?page=user&action=edit&id=' . $u['id']) ?>"
                                        class="btn btn-sm btn-info text-white me-1"><i class="fas fa-edit"></i></a>
                                    <?php if ($u['id'] != $_SESSION['user_id']): ?>
                                        <a href="<?= base_url('?page=user&action=delete&id=' . $u['id']) ?>"
                                            class="btn btn-sm btn-danger"
                                            onclick="return confirm('Hapus user ini? Data tidak bisa dikembalikan.')"><i
                                                class="fas fa-trash"></i></a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>