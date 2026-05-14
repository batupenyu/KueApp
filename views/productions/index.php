<?php ob_start(); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-gear"></i> Produksi</h1>
    <a href="<?= BASE_URL ?>production/add" class="btn btn-primary">
        <i class="bi bi-plus"></i> Buat Produksi
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>No. Produksi</th>
                        <th>Produk</th>
                        <th>Quantity</th>
                        <th>Tanggal Produksi</th>
                        <th>Expiry</th>
                        <th>Oleh</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($productions as $p): ?>
                    <tr>
                        <td><code><?= $p['production_number'] ?></code></td>
                        <td><strong><?= htmlspecialchars($p['product_name']) ?></strong></td>
                        <td><?= number_format($p['quantity']) ?> pcs</td>
                        <td><?= date('d/m/Y', strtotime($p['production_date'])) ?></td>
                        <td><?= $p['expiry_date'] ? date('d/m/Y', strtotime($p['expiry_date'])) : '-' ?></td>
                        <td><?= htmlspecialchars($p['created_by'] ?? '-') ?></td>
                        <td>
                            <a href="#" class="btn btn-sm btn-outline-info">
                                <i class="bi bi-eye"></i>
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
$title = 'Produksi';
$activePage = 'productions';
include 'views/layout.php';
?>
