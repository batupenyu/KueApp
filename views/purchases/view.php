<?php ob_start(); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-cart-plus"></i> Purchase Order #<?= htmlspecialchars($po['po_number']) ?></h1>
    <div>
        <a href="<?= BASE_URL ?>purchases" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
        <?php if ($po['status'] == 'ordered'): ?>
            <a href="<?= BASE_URL ?>purchase/receive/<?= $po['id'] ?>" class="btn btn-success">
                <i class="bi bi-check-circle"></i> Terima Barang
            </a>
        <?php endif; ?>
        <a href="#" class="btn btn-outline-primary" onclick="window.print()">
            <i class="bi bi-printer"></i> Print
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Item Pembelian</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Bahan</th>
                                <th>Unit</th>
                                <th>Qty Dipesan</th>
                                <th>Harga/Unit</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $i = 1;
                            foreach ($items as $item):
                            ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td><?= htmlspecialchars($item['ingredient_name']) ?></td>
                                <td><?= $item['unit'] ?></td>
                                <td><?= number_format($item['quantity'], 2) ?></td>
                                <td>Rp <?= number_format($item['unit_price'], 0, ',', '.') ?></td>
                                <td>Rp <?= number_format($item['total_price'], 0, ',', '.') ?></td>
                            </tr>
                            <?php endforeach; ?>
                            <tr class="table-primary fw-bold">
                                <td colspan="5" class="text-end">TOTAL</td>
                                <td>Rp <?= number_format($po['total_amount'], 0, ',', '.') ?></td>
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
                <h5 class="mb-0">Info Supplier</h5>
            </div>
            <div class="card-body">
                <p><strong><?= htmlspecialchars($supplier['name']) ?></strong></p>
                <?php if ($supplier['contact_person']): ?>
                    <p>CP: <?= htmlspecialchars($supplier['contact_person']) ?></p>
                <?php endif; ?>
                <p><i class="bi bi-telephone"></i> <?= htmlspecialchars($supplier['phone']) ?></p>
                <?php if ($supplier['email']): ?>
                    <p><i class="bi bi-envelope"></i> <?= htmlspecialchars($supplier['email']) ?></p>
                <?php endif; ?>
                <?php if ($supplier['payment_terms']): ?>
                    <p><i class="bi bi-calendar"></i> <?= htmlspecialchars($supplier['payment_terms']) ?></p>
                <?php endif; ?>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">Detail PO</h5>
            </div>
            <div class="card-body">
                <p><strong>Tanggal Order:</strong><br><?= date('d/m/Y', strtotime($po['order_date'])) ?></p>
                <p><strong>Expected Date:</strong><br>
                    <?= $po['expected_date'] ? date('d/m/Y', strtotime($po['expected_date'])) : 'N/A' ?></p>
                <p><strong>Status:</strong><br>
                    <span class="badge bg-<?= $po['status'] == 'received' ? 'success' : ($po['status'] == 'ordered' ? 'primary' : 'warning') ?>">
                        <?= ucfirst($po['status']) ?>
                    </span>
                </p>
                <p><strong>Dibuat oleh:</strong> #<?= $po['created_by'] ?? 'System' ?></p>
                <?php if ($po['notes']): ?>
                    <p><strong>Catatan:</strong><br><?= nl2br(htmlspecialchars($po['notes'])) ?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
$title = 'Purchase Order';
$activePage = 'purchases';
include 'views/layout.php';
?>
