<?php ob_start(); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-cart-plus"></i> Buat Purchase Order</h1>
    <a href="<?= BASE_URL ?>purchases" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<form method="POST" action="" id="poForm">
    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Item Pembelian</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th width="35%">Bahan</th>
                                    <th width="15%">Qty</th>
                                    <th width="20%">Harga/Unit</th>
                                    <th width="20%">Total</th>
                                    <th width="10%"></th>
                                </tr>
                            </thead>
                            <tbody id="items-body">
                                <tr class="item-row">
                                    <td>
                                        <select name="ingredient_id[]" class="form-select ing-select" required>
                                            <option value="">-- Pilih Bahan --</option>
                                            <?php foreach ($ingredients as $ing): ?>
                                                <option value="<?= $ing['id'] ?>"
                                                        data-cost="<?= $ing['cost_per_unit'] ?>"
                                                        data-unit="<?= $ing['unit'] ?>">
                                                    <?= htmlspecialchars($ing['name']) ?> (Rp <?= number_format($ing['cost_per_unit'], 0, ',', '.') ?>/<?= $ing['unit'] ?>)
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </td>
                                    <td>
                                        <input type="number" step="0.01" name="quantity[]" class="form-control qty-field" value="1" min="1" required>
                                    </td>
                                    <td>
                                        <input type="text" name="unit_price[]" class="form-control price-field" readonly>
                                    </td>
                                    <td>
                                        <input type="text" name="line_total[]" class="form-control line-total" readonly>
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-danger btn-sm remove-item" style="display:none;">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <button type="button" class="btn btn-outline-primary btn-sm" id="add-item">
                            <i class="bi bi-plus"></i> Tambah Bahan
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Info Purchase Order</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Supplier *</label>
                        <select name="supplier_id" class="form-select" required>
                            <option value="">-- Pilih Supplier --</option>
                            <?php foreach ($suppliers as $s): ?>
                                <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tanggal Order *</label>
                        <input type="date" name="order_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Expected Date</label>
                        <input type="date" name="expected_date" class="form-control" value="<?= date('Y-m-d', strtotime('+3 days')) ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Catatan</label>
                        <textarea name="notes" class="form-control" rows="3"></textarea>
                    </div>
                    <hr>
                    <div class="mb-3">
                        <h4>Total: Rp <span id="grand-total">0</span></h4>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-save"></i> Buat PO
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
document.addEventListener('DOMContentLoaded', function() {
    function formatNumber(num) {
        return Number(num).toLocaleString('id-ID');
    }

    function calculateRow(row) {
        const qty = parseFloat(row.querySelector('.qty-field').value) || 0;
        const price = parseFloat(row.querySelector('.price-field').value) || 0;
        const total = qty * price;
        row.querySelector('.line-total').value = formatNumber(total);
        return total;
    }

    function updateGrandTotal() {
        let grandTotal = 0;
        document.querySelectorAll('.line-total').forEach(el => {
            grandTotal += parseFloat(el.value.replace(/[^\d]/g, '')) || 0;
        });
        document.getElementById('grand-total').textContent = formatNumber(grandTotal);
    }

    // Ingredient selection
    document.querySelectorAll('.ing-select').forEach(select => {
        select.addEventListener('change', function() {
            const selected = this.options[this.selectedIndex];
            const cost = selected.dataset.cost || 0;
            const row = this.closest('.item-row');
            row.querySelector('.price-field').value = cost;
            calculateRow(row);
            updateGrandTotal();
        });
    });

    // Quantity change
    document.querySelectorAll('.qty-field').forEach(input => {
        input.addEventListener('input', function() {
            const row = this.closest('.item-row');
            calculateRow(row);
            updateGrandTotal();
        });
    });

    // Add new row
    document.getElementById('add-item').addEventListener('click', function() {
        const firstRow = document.querySelector('.item-row');
        const newRow = firstRow.cloneNode(true);
        newRow.querySelectorAll('input').forEach(input => input.value = '');
        newRow.querySelector('.price-field').value = '';
        newRow.querySelector('.line-total').value = '';
        newRow.querySelector('.remove-item').style.display = 'inline-block';
        document.getElementById('items-body').appendChild(newRow);
    });

    // Remove row
    document.addEventListener('click', function(e) {
        if (e.target.closest('.remove-item')) {
            const row = e.target.closest('.item-row');
            if (document.querySelectorAll('.item-row').length > 1) {
                row.remove();
                updateGrandTotal();
            }
        }
    });
});
</script>
<?php
$content = ob_get_clean();
$title = 'Purchase Order';
$activePage = 'purchases';
include 'views/layout.php';
?>
