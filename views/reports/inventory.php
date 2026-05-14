<?php ob_start(); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-box"></i> Laporan Stok</h1>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Kode</th>
                        <th>Nama Bahan</th>
                        <th>Unit</th>
                        <th>Stok Saat Ini</th>
                        <th>Min Stok</th>
                        <th>Harga/Unit</th>
                        <th>Supplier</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($inventory as $item): ?>
                    <tr class="<?= $item['status'] == 'LOW' ? 'table-danger' : '' ?>">
                        <td><code><?= $item['ingredient_code'] ?></code></td>
                        <td>
                            <strong><?= htmlspecialchars($item['name']) ?></strong>
                            <?php if ($item['status'] == 'LOW'): ?>
                                <span class="badge bg-danger ms-1">⚠️ Low Stock</span>
                            <?php endif; ?>
                        </td>
                        <td><?= $item['unit'] ?></td>
                        <td class="<?= $item['current_stock'] < $item['min_stock'] ? 'text-danger fw-bold' : '' ?>">
                            <?= number_format($item['current_stock'], 2) ?>
                        </td>
                        <td><?= number_format($item['min_stock'], 2) ?></td>
                        <td>Rp <?= number_format($item['cost_per_unit'], 0, ',', '.') ?></td>
                        <td><?= $item['supplier_name'] ?? '-' ?></td>
                        <td>
                            <?php if ($item['status'] == 'LOW'): ?>
                                <span class="badge bg-danger">Perlu Restock</span>
                            <?php else: ?>
                                <span class="badge bg-success">Aman</span>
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
$title = 'Laporan Stok';
$activePage = 'reports';
include 'views/layout.php';
?>
