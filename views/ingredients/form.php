<?php ob_start(); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><?= $ingredient ? 'Edit' : 'Tambah' ?> Bahan Baku</h1>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Nama Bahan *</label>
                        <input type="text" name="name" class="form-control"
                               value="<?= htmlspecialchars($ingredient['name'] ?? '') ?>" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Kode Bahan</label>
                        <input type="text" class="form-control" value="<?= $ingredient['ingredient_code'] ?? 'AUTO' ?>" readonly>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Unit *</label>
                        <select name="unit" class="form-select" required>
                            <option value="pcs" <?= (isset($ingredient['unit']) && $ingredient['unit'] == 'pcs') ? 'selected' : '' ?>>Pcs (Piece)</option>
                            <option value="kg" <?= (isset($ingredient['unit']) && $ingredient['unit'] == 'kg') ? 'selected' : '' ?>>Kilogram</option>
                            <option value="gram" <?= (isset($ingredient['unit']) && $ingredient['unit'] == 'gram') ? 'selected' : '' ?>>Gram</option>
                            <option value="liter" <?= (isset($ingredient['unit']) && $ingredient['unit'] == 'liter') ? 'selected' : '' ?>>Liter</option>
                            <option value="ml" <?= (isset($ingredient['unit']) && $ingredient['unit'] == 'ml') ? 'selected' : '' ?>>Mililiter</option>
                            <option value="box" <?= (isset($ingredient['unit']) && $ingredient['unit'] == 'box') ? 'selected' : '' ?>>Box</option>
                            <option value="pack" <?= (isset($ingredient['unit']) && $ingredient['unit'] == 'pack') ? 'selected' : '' ?>>Pack</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Minimal Stok *</label>
                        <input type="text" name="min_stock" class="form-control number-format"
                               value="<?= number_format($ingredient['min_stock'] ?? 0, 2, ',', '.') ?>" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Harga per Unit (Rp) *</label>
                        <input type="text" name="cost_per_unit" class="form-control number-format"
                               value="<?= number_format($ingredient['cost_per_unit'] ?? 0, 0, ',', '.') ?>" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Supplier</label>
                        <select name="supplier_id" class="form-select">
                            <option value="">-- Pilih Supplier --</option>
                            <?php foreach ($suppliers as $s): ?>
                                <option value="<?= $s['id'] ?>"
                                    <?= (isset($ingredient['supplier_id']) && $ingredient['supplier_id'] == $s['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($s['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="col-12">
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($ingredient['description'] ?? '') ?></textarea>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="<?= BASE_URL ?>ingredients" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Simpan
                </button>
            </div>
        </form>
    </div>
</div>
<?php
$content = ob_get_clean();
$title = ($ingredient ?? null) ? 'Edit Bahan' : 'Tambah Bahan';
include 'views/layout.php';
?>
