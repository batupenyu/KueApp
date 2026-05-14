<?php ob_start(); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><?= $customer ? 'Edit' : 'Tambah' ?> Pelanggan</h1>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Nama Pelanggan *</label>
                        <input type="text" name="name" class="form-control"
                               value="<?= htmlspecialchars($customer['name'] ?? '') ?>" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Kode Pelanggan</label>
                        <input type="text" class="form-control" value="<?= $customer['customer_code'] ?? 'AUTO' ?>" readonly>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Telepon *</label>
                        <input type="text" name="phone" class="form-control"
                               value="<?= htmlspecialchars($customer['phone'] ?? '') ?>" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control"
                               value="<?= htmlspecialchars($customer['email'] ?? '') ?>">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea name="address" class="form-control" rows="3"><?= htmlspecialchars($customer['address'] ?? '') ?></textarea>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Kota</label>
                        <input type="text" name="city" class="form-control"
                               value="<?= htmlspecialchars($customer['city'] ?? '') ?>">
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="<?= BASE_URL ?>customers" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Simpan
                </button>
            </div>
        </form>
    </div>
</div>
<?php
$content = ob_get_clean();
$title = ($customer ?? null) ? 'Edit Pelanggan' : 'Tambah Pelanggan';
include 'views/layout.php';
?>
