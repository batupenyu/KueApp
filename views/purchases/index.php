<?php ob_start(); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-cart-plus"></i> Purchase Orders</h1>
    <a href="<?= BASE_URL ?>purchase/add" class="btn btn-primary">
        <i class="bi bi-plus"></i> Buat PO
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>No. PO</th>
                        <th>Supplier</th>
                        <th>Tanggal</th>
                        <th>Expected</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($purchases as $p): ?>
                    <tr>
                        <td><code><?= $p['po_number'] ?></code></td>
                        <td>
                            <strong><?= htmlspecialchars($p['supplier_name']) ?></strong><br>
                            <small><?= htmlspecialchars($p['supplier_phone']) ?></small>
                        </td>
                        <td><?= date('d/m/Y', strtotime($p['order_date'])) ?></td>
                        <td><?= $p['expected_date'] ? date('d/m/Y', strtotime($p['expected_date'])) : '-' ?></td>
                        <td>Rp <?= number_format($p['total_amount'], 0, ',', '.') ?></td>
                        <td>
                            <span class="badge bg-<?= $p['status'] == 'received' ? 'success' : ($p['status'] == 'ordered' ? 'primary' : 'warning') ?>">
                                <?= ucfirst($p['status']) ?>
                            </span>
                        </td>
                        <td>
                            <a href="<?= BASE_URL ?>purchase/view/<?= $p['id'] ?>" class="btn btn-sm btn-outline-info">
                                <i class="bi bi-eye"></i>
                            </a>
                            <?php if ($p['status'] == 'ordered'): ?>
                                <a href="<?= BASE_URL ?>purchase/receive/<?= $p['id'] ?>" class="btn btn-sm btn-success">
                                    <i class="bi bi-check"></i> Terima
                                </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
$title = 'Purchase Orders';
$activePage = 'purchases';
include 'views/layout.php';
?>
