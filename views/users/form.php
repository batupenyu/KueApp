<?php ob_start(); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><?= $user ? 'Edit' : 'Tambah' ?> Pengguna</h1>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Username *</label>
                        <input type="text" name="username" class="form-control"
                               value="<?= htmlspecialchars($user['username'] ?? '') ?>" required
                               <?= $user ? 'readonly' : '' ?>>
                        <?php if ($user): ?>
                            <small class="text-muted">Username tidak dapat diubah</small>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap *</label>
                        <input type="text" name="full_name" class="form-control"
                               value="<?= htmlspecialchars($user['full_name'] ?? '') ?>" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Email *</label>
                        <input type="email" name="email" class="form-control"
                               value="<?= htmlspecialchars($user['email'] ?? '') ?>" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Telepon</label>
                        <input type="text" name="phone" class="form-control"
                               value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Password <?= $user ? '( Kosongkan jika tidak diubah )' : '*' ?></label>
                        <input type="password" name="password" class="form-control" <?= $user ? '' : 'required' ?>>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Konfirmasi Password <?= $user ? '' : '*' ?></label>
                        <input type="password" name="confirm_password" class="form-control" <?= $user ? '' : 'required' ?>>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Role *</label>
                        <select name="role" class="form-select">
                            <option value="staff" <?= (isset($user['role']) && $user['role'] == 'staff') ? 'selected' : '' ?>>Staff</option>
                            <option value="manager" <?= (isset($user['role']) && $user['role'] == 'manager') ? 'selected' : '' ?>>Manager</option>
                            <option value="admin" <?= (isset($user['role']) && $user['role'] == 'admin') ? 'selected' : '' ?>>Admin</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="<?= BASE_URL ?>users" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Simpan
                </button>
            </div>
        </form>
    </div>
</div>
<?php
$content = ob_get_clean();
$title = ($user ?? null) ? 'Edit Pengguna' : 'Tambah Pengguna';
include 'views/layout.php';
?>
