<?php ob_start(); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-cart-check"></i> Detail Pesanan #<?= htmlspecialchars($sale['order_number']) ?></h1>
    <div>
        <a href="<?= BASE_URL ?>sales" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
        <?php if ($sale['status'] == 'pending'): ?>
            <a href="<?= BASE_URL ?>sale/complete/<?= $sale['id'] ?>" class="btn btn-success"
               onclick="return confirm('Selesaikan pesanan? Stok akan dikurangi otomatis.')">
                <i class="bi bi-check-circle"></i> Selesaikan Pesanan
            </a>
        <?php endif; ?>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Item Pesanan</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Qty</th>
                                <th>Harga</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $subtotal = 0;
                            foreach ($items as $item):
                                $subtotal += $item['total_price'];
                            ?>
                            <tr>
                                <td><?= htmlspecialchars($item['product_name']) ?></td>
                                <td><?= number_format($item['quantity']) ?> pcs</td>
                                <td>Rp <?= number_format($item['unit_price'], 0, ',', '.') ?></td>
                                <td>Rp <?= number_format($item['total_price'], 0, ',', '.') ?></td>
                            </tr>
                            <?php endforeach; ?>
                            <tr class="table-primary fw-bold">
                                <td colspan="3">Subtotal</td>
                                <td>Rp <?= number_format($subtotal, 0, ',', '.') ?></td>
                            </tr>
                            <tr>
                                <td colspan="3">Diskon</td>
                                <td>- Rp <?= number_format($sale['discount'], 0, ',', '.') ?></td>
                            </tr>
                            <tr>
                                <td colspan="3">PPN/Pajak</td>
                                <td>+ Rp <?= number_format($sale['tax'], 0, ',', '.') ?></td>
                            </tr>
                            <tr class="table-success fw-bold">
                                <td colspan="3">GRAND TOTAL</td>
                                <td>Rp <?= number_format($sale['grand_total'], 0, ',', '.') ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Info Pelanggan</h5>
            </div>
            <div class="card-body">
                <p><strong><?= htmlspecialchars($customer['name']) ?></strong></p>
                <p><i class="bi bi-phone"></i> <?= htmlspecialchars($customer['phone']) ?></p>
                <?php if ($customer['email']): ?>
                    <p><i class="bi bi-envelope"></i> <?= htmlspecialchars($customer['email']) ?></p>
                <?php endif; ?>
                <?php if ($customer['address']): ?>
                    <p><?= nl2br(htmlspecialchars($customer['address'])) ?></p>
                <?php endif; ?>
                <p><strong>Poin: <?= $customer[' Loyalty_points'] ?? $customer['loyalty_points'] ?? 0 ?></strong></p>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">Status Pesanan</h5>
            </div>
            <div class="card-body">
                <p><strong>Tanggal Order:</strong><br><?= date('d/m/Y H:i', strtotime($sale['order_date'])) ?></p>
                <p><strong>Tenggat Kirim:</strong><br>
                    <?= $sale['delivery_date'] ? date('d/m/Y', strtotime($sale['delivery_date'])) : 'N/A' ?></p>
                <p><strong>Status:</strong><br>
                    <span class="badge bg-<?= $sale['status'] == 'completed' ? 'success' : ($sale['status'] == 'pending' ? 'warning' : 'secondary') ?>">
                        <?= ucfirst($sale['status']) ?>
                    </span>
                </p>
                <p><strong>Pembayaran:</strong><br>
                    <span class="badge bg-<?= $sale['payment_status'] == 'paid' ? 'success' : ($sale['payment_status'] == 'partial' ? 'warning' : 'danger') ?>">
                        <?= ucfirst($sale['payment_status']) ?>
                    </span>
                </p>
                <p><strong>Dibuat oleh:</strong> #<?= $sale['created_by'] ?></p>
                <?php if ($sale['notes']): ?>
                    <p><strong>Catatan:</strong><br><?= nl2br(htmlspecialchars($sale['notes'])) ?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
$title = 'Detail Pesanan';
$activePage = 'sales';
include 'views/layout.php';
?>
