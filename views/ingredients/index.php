<?php ob_start(); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-egg-fried"></i> Bahan Baku</h1>
    <a href="<?= BASE_URL ?>ingredient/add" class="btn btn-primary">
        <i class="bi bi-plus"></i> Tambah Bahan
    </a>
    <a href="<?= BASE_URL ?>stock-adjustment" class="btn btn-warning">
        <i class="bi bi-arrow-left-right"></i> Stok Adjustment
    </a>
</div>

<?php if (!empty($lowStock)): ?>
<div class="alert alert-warning">
    <i class="bi bi-exclamation-triangle"></i>
    Ada <?= $lowStock ?> bahan dengan stok rendah!
</div>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>Unit</th>
                        <th>Stok Saat Ini</th>
                        <th>Min Stok</th>
                        <th>Harga/Unit</th>
                        <th>Supplier</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($ingredients as $ing): ?>
                    <tr class="<?= $ing['current_stock'] <= $ing['min_stock'] ? 'table-danger' : '' ?>">
                        <td><code><?= $ing['ingredient_code'] ?></code></td>
                        <td>
                            <strong><?= htmlspecialchars($ing['name']) ?></strong>
                            <?php if ($ing['current_stock'] <= $ing['min_stock']): ?>
                                <span class="badge bg-danger ms-1">Low!</span>
                            <?php endif; ?>
                        </td>
                        <td><?= $ing['unit'] ?></td>
                        <td>
                            <strong class="<?= $ing['current_stock'] < $ing['min_stock'] ? 'text-danger' : '' ?>">
                                <?= number_format($ing['current_stock'], 2) ?>
                            </strong>
                        </td>
                        <td><?= number_format($ing['min_stock'], 2) ?></td>
                        <td>Rp <?= number_format($ing['cost_per_unit'], 0, ',', '.') ?></td>
                        <td><?= $ing['supplier_name'] ?? '-' ?></td>
                        <td>
                            <span class="badge bg-<?= $ing['current_stock'] > $ing['min_stock'] ? 'success' : 'danger' ?>">
                                <?= $ing['current_stock'] > $ing['min_stock'] ? 'Aman' : 'Habis' ?>
                            </span>
                        </td>
                        <td>
                            <a href="<?= BASE_URL ?>ingredient/edit/<?= $ing['id'] ?>" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="<?= BASE_URL ?>ingredient/delete/<?= $ing['id'] ?>" class="btn btn-sm btn-outline-danger"
                               onclick="return confirm('Hapus bahan ini?')">
                                <i class="bi bi-trash"></i>
                            </a>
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
$title = 'Bahan Baku';
$activePage = 'ingredients';
include 'views/layout.php';
?>
