<?php ob_start(); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-arrow-left-right"></i> Penyesuaian Stok</h1>
</div>

<div class="alert alert-info">
    <i class="bi bi-info-circle"></i> Gunakan halaman ini untuk menyesuaikan stok bahan baku secara manual.
</div>

<div class="card">
    <div class="card-header bg-white">
        <h5 class="mb-0">Form Penyesuaian</h5>
    </div>
    <div class="card-body">
        <form method="POST" action="">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Bahan *</label>
                        <select name="ingredient_id" id="ingredientSelect" class="form-select" required>
                            <option value="">-- Pilih Bahan --</option>
                            <?php foreach ($ingredients as $ing): ?>
                                <option value="<?= $ing['id'] ?>"
                                    data-stock="<?= $ing['current_stock'] ?>"
                                    data-unit="<?= $ing['unit'] ?>"
                                    data-min="<?= $ing['min_stock'] ?>">
                                    <?= htmlspecialchars($ing['name']) ?> (Stok: <?= number_format($ing['current_stock']) ?> <?= $ing['unit'] ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Jenis *</label>
                        <select name="type" class="form-select" required>
                            <option value="in">Stok Masuk (+)</option>
                            <option value="out">Stok Keluar (-)</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Quantity *</label>
                        <input type="text" name="quantity" class="form-control number-format" required>
                        <small class="text-muted">Masukkan jumlah yang akan ditambah/dikurangi</small>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Catatan</label>
                        <textarea name="notes" class="form-control" rows="3" placeholder="Opsional..."></textarea>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle"></i> Proses Penyesuaian
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('ingredientSelect').addEventListener('change', function() {
    const selected = this.options[this.selectedIndex];
    const stock = selected.dataset.stock || 0;
    const unit = selected.dataset.unit || '';
    console.log('Current stock:', stock, unit);
});
</script>
<?php
$content = ob_get_clean();
$title = 'Penyesuaian Stok';
$activePage = 'stock-adjustment';
include 'views/layout.php';
?>
