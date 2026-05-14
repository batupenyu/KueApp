<?php ob_start(); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-gear"></i> Buat Produksi</h1>
    <a href="<?= BASE_URL ?>productions" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Produk *</label>
                        <select name="product_id" id="productSelect" class="form-select" required>
                            <option value="">-- Pilih Produk --</option>
                            <?php foreach ($products as $p): ?>
                                <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Jumlah *</label>
                        <input type="number" name="quantity" class="form-control" value="1" min="1" required>
                        <small class="text-muted" id="stock-info"></small>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Tanggal Produksi *</label>
                        <input type="date" name="production_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Expiry Date</label>
                        <input type="date" name="expiry_date" class="form-control"
                               value="<?= date('Y-m-d', strtotime('+7 days')) ?>">
                    </div>
                </div>
                <div class="col-12">
                    <div class="mb-3">
                        <label class="form-label">Catatan</label>
                        <textarea name="notes" class="form-control" rows="3" placeholder="Opsional..."></textarea>
                    </div>
                </div>
            </div>

            <div class="alert alert-warning" id="bom-warning" style="display:none;">
                <i class="bi bi-exclamation-triangle"></i>
                <strong>BOM belum diset!</strong> Produk ini belum memiliki resep (Bill of Materials).
                Silakan tambahkan BOM di database sebelum melakukan produksi.
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="<?= BASE_URL ?>productions" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-gear"></i> Mulai Produksi
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('productSelect').addEventListener('change', function() {
    // This could fetch BOM via AJAX in future
    const productId = this.value;
    if (productId) {
        // Check if BOM exists (placeholder)
        // For now, assume BOM exists or will be handled by server-side validation
    }
});
</script>
<?php
$content = ob_get_clean();
$title = 'Produksi';
$activePage = 'productions';
include 'views/layout.php';
?>
