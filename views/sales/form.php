<?php ob_start(); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-cart-plus"></i> Buat Pesanan Baru</h1>
    <a href="<?= BASE_URL ?>sales" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<form method="POST" action="" id="saleForm">
    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Daftar Produk</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th width="40%">Produk</th>
                                    <th width="15%">Harga</th>
                                    <th width="15%">Qty</th>
                                    <th width="20%">Total</th>
                                    <th width="10%"></th>
                                </tr>
                            </thead>
                            <tbody id="items-body">
                                <tr class="item-row">
                                    <td>
                                        <select name="product_id[]" class="form-select product-select" required>
                                            <option value="">-- Pilih Produk --</option>
                                            <?php foreach ($products as $p): ?>
                                                <option value="<?= $p['id'] ?>"
                                                        data-price="<?= $p['price'] ?>"
                                                        data-stock="<?= $p['current_stock'] ?? 9999 ?>">
                                                    <?= htmlspecialchars($p['name']) ?> (Rp <?= number_format($p['price'], 0, ',', '.') ?>)
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </td>
                                    <td>
                                        <input type="text" name="price[]" class="form-control price-field" readonly>
                                    </td>
                                    <td>
                                        <input type="number" name="quantity[]" class="form-control qty-field" value="1" min="1" required>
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
                            <i class="bi bi-plus"></i> Tambah Produk
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Informasi Pesanan</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Pelanggan *</label>
                        <select name="customer_id" class="form-select" required>
                            <option value="">-- Pilih Pelanggan --</option>
                            <?php foreach ($customers as $c): ?>
                                <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?> (<?= $c['phone'] ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tanggal Order *</label>
                        <input type="date" name="order_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tanggal Kirim</label>
                        <input type="date" name="delivery_date" class="form-control" value="<?= date('Y-m-d', strtotime('+1 day')) ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Catatan</label>
                        <textarea name="notes" class="form-control" rows="3"></textarea>
                    </div>
                    <hr>
                    <div class="mb-3">
                        <label class="form-label">Diskon (Rp)</label>
                        <input type="text" name="discount" class="form-control number-format" value="0">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Pajak (Rp)</label>
                        <input type="text" name="tax" class="form-control number-format" value="0">
                    </div>
                    <hr>
                    <div class="mb-3">
                        <h4>Total: Rp <span id="grand-total">0</span></h4>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-save"></i> Simpan Pesanan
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
        const price = parseFloat(row.querySelector('.price-field').value) || 0;
        const qty = parseFloat(row.querySelector('.qty-field').value) || 0;
        const total = price * qty;
        row.querySelector('.line-total').value = formatNumber(total);
        return total;
    }

    function updateGrandTotal() {
        let grandTotal = 0;
        document.querySelectorAll('.line-total').forEach(el => {
            grandTotal += parseFloat(el.value.replace(/[^\d]/g, '')) || 0;
        });
        const discount = parseFloat(document.querySelector('input[name="discount"]').value.replace(/[^\d]/g, '')) || 0;
        const tax = parseFloat(document.querySelector('input[name="tax"]').value.replace(/[^\d]/g, '')) || 0;
        grandTotal = grandTotal + tax - discount;
        document.getElementById('grand-total').textContent = formatNumber(grandTotal);
    }

    // Product selection
    document.querySelectorAll('.product-select').forEach(select => {
        select.addEventListener('change', function() {
            const selected = this.options[this.selectedIndex];
            const price = selected.dataset.price || 0;
            const row = this.closest('.item-row');
            row.querySelector('.price-field').value = price;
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

    // Discount/tax change
    document.querySelector('input[name="discount"], input[name="tax"]').forEach(el => {
        el.addEventListener('input', updateGrandTotal);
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

        // Re-attach listeners
        newRow.querySelector('.product-select').addEventListener('change', function() {
            const selected = this.options[this.selectedIndex];
            const price = selected.dataset.price || 0;
            const row = this.closest('.item-row');
            row.querySelector('.price-field').value = price;
            calculateRow(row);
            updateGrandTotal();
        });
        newRow.querySelector('.qty-field').addEventListener('input', function() {
            const row = this.closest('.item-row');
            calculateRow(row);
            updateGrandTotal();
        });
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
$title = 'Buat Pesanan';
$activePage = 'sales';
include 'views/layout.php';
?>
