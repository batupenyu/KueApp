<?php ob_start(); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><?= $supplier ? 'Edit' : 'Tambah' ?> Supplier</h1>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Nama Supplier *</label>
                        <input type="text" name="name" class="form-control"
                               value="<?= htmlspecialchars($supplier['name'] ?? '') ?>" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Kode Supplier</label>
                        <input type="text" class="form-control" value="<?= $supplier['supplier_code'] ?? 'AUTO' ?>" readonly>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Contact Person</label>
                        <input type="text" name="contact_person" class="form-control"
                               value="<?= htmlspecialchars($supplier['contact_person'] ?? '') ?>">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Telepon *</label>
                        <input type="text" name="phone" class="form-control"
                               value="<?= htmlspecialchars($supplier['phone'] ?? '') ?>" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control"
                               value="<?= htmlspecialchars($supplier['email'] ?? '') ?>">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Payment Terms</label>
                        <input type="text" name="payment_terms" class="form-control"
                               value="<?= htmlspecialchars($supplier['payment_terms'] ?? '') ?>" placeholder="e.g., 30 Hari">
                    </div>
                </div>
                <div class="col-12">
                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea name="address" class="form-control" rows="3"><?= htmlspecialchars($supplier['address'] ?? '') ?></textarea>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="<?= BASE_URL ?>suppliers" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Simpan
                </button>
            </div>
        </form>
    </div>
</div>
<?php
$content = ob_get_clean();
$title = ($supplier ?? null) ? 'Edit Supplier' : 'Tambah Supplier';
include 'views/layout.php';
?>
