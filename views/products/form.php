<?php ob_start(); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><?= $product ? 'Edit' : 'Tambah' ?> Produk</h1>
</div>

<form method="POST" action="" id="productForm">
    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label">Nama Produk *</label>
                <input type="text" name="name" class="form-control"
                       value="<?= htmlspecialchars($product['name'] ?? '') ?>" required>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label">Kode Produk</label>
                <input type="text" class="form-control" value="<?= $product['product_code'] ?? 'AUTO' ?>" readonly>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <select name="category_id" class="form-select">
                    <option value="">-- Pilih Kategori --</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>"
                            <?= (isset($product['category_id']) && $product['category_id'] == $cat['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label">Harga Jual (Rp) *</label>
                <input type="text" name="price" class="form-control number-format"
                       value="<?= number_format($product['price'] ?? 0, 0, ',', '.') ?>" required>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label">Biaya Produksi (Rp)</label>
                <input type="text" name="cost" class="form-control number-format"
                       value="<?= number_format($product['cost'] ?? 0, 0, ',', '.') ?>">
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="is_active" class="form-select">
                    <option value="1" <?= (isset($product['is_active']) && $product['is_active'] == 1) ? 'selected' : '' ?>>Aktif</option>
                    <option value="0" <?= (isset($product['is_active']) && $product['is_active'] == 0) ? 'selected' : '' ?>>Nonaktif</option>
                </select>
            </div>
        </div>
        <div class="col-12">
            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="description" class="form-control" rows="2"><?= htmlspecialchars($product['description'] ?? '') ?></textarea>
            </div>
        </div>
    </div>

    <!-- BOM Section -->
    <div class="card mb-4">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="bi bi-list-check"></i> Bill of Materials (Resep)</h5>
            <?php if ($product): ?>
                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addBomModal">
                    <i class="bi bi-plus"></i> Tambah Bahan
                </button>
            <?php endif; ?>
        </div>
        <div class="card-body">
            <?php if ($product): ?>
                <?php
                $bomItems = $this->pdo->prepare("
                    SELECT b.*, i.name as ingredient_name, i.unit
                    FROM bom b
                    JOIN ingredients i ON b.ingredient_id = i.id
                    WHERE b.product_id = ?
                ");
                $bomItems->execute([$product['id']]);
                $bomList = $bomItems->fetchAll();
                ?>
                <?php if (empty($bomList)): ?>
                    <p class="text-muted">Belum ada bahan dalam resep.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Bahan</th>
                                    <th>Qty</th>
                                    <th>Unit</th>
                                    <th>Waste %</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($bomList as $bom): ?>
                                <tr>
                                    <td><?= htmlspecialchars($bom['ingredient_name']) ?></td>
                                    <td><?= number_format($bom['quantity'], 2) ?></td>
                                    <td><?= $bom['unit'] ?></td>
                                    <td><?= number_format($bom['waste_percent'], 2) ?>%</td>
                                    <td>
                                        <a href="<?= BASE_URL ?>product/delete-bom/<?= $product['id'] ?>/<?= $bom['ingredient_id'] ?>" class="btn btn-sm btn-outline-danger"
                                           onclick="return confirm('Hapus dari resep?')">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <p class="text-muted">Simpan produk terlebih dahulu sebelum menambahkan BOM.</p>
            <?php endif; ?>
        </div>
    </div>

    <div class="d-flex justify-content-end gap-2">
        <a href="<?= BASE_URL ?>products" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-save"></i> Simpan
        </button>
    </div>
</form>

<!-- Add BOM Modal (only for existing products) -->
<?php if ($product): ?>
<div class="modal fade" id="addBomModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="<?= BASE_URL ?>product/add-bom/<?= $product['id'] ?>">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Bahan ke Resep</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Pilih Bahan *</label>
                        <select name="ingredient_id" class="form-select" required>
                            <option value="">-- Pilih Bahan --</option>
                            <?php
                            // Get ingredients not yet in BOM
                            $usedIds = array_column($bomList, 'ingredient_id');
                            $stmt = $this->pdo->query("SELECT id, name, unit, cost_per_unit FROM ingredients ORDER BY name");
                            while ($ing = $stmt->fetch()):
                                if (in_array($ing['id'], $usedIds)) continue;
                            ?>
                                <option value="<?= $ing['id'] ?>">
                                    <?= htmlspecialchars($ing['name']) ?> (<?= $ing['unit'] ?>)
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Quantity *</label>
                        <input type="text" name="quantity" class="form-control number-format" placeholder="0.00" required>
                        <small class="text-muted">Jumlah per unit produk</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Waste % (opsional)</label>
                        <input type="text" name="waste_percent" class="form-control number-format" placeholder="0">
                        <small class="text-muted">Persentase pemborosan/residu</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Tambah</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
document.querySelectorAll('.number-format').forEach(el => {
    el.addEventListener('blur', function() {
        const val = parseFloat(this.value.replace(/[^\d.]/g, '')) || 0;
        this.value = val.toFixed(2);
    });
});
</script>
<?php
$content = ob_get_clean();
$title = ($product ?? null) ? 'Edit Produk' : 'Tambah Produk';
include 'views/layout.php';
?>
