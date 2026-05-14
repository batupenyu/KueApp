<?php ob_start(); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-box-seam"></i> Produk</h1>
    <a href="<?= BASE_URL ?>product/add" class="btn btn-primary">
        <i class="bi bi-plus"></i> Tambah Produk
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>Kategori</th>
                        <th>Harga Jual</th>
                        <th>Biaya</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $p): ?>
                    <tr>
                        <td><code><?= $p['product_code'] ?></code></td>
                        <td>
                            <strong><?= htmlspecialchars($p['name']) ?></strong>
                            <?php if ($p['image']): ?>
                                <img src="<?= BASE_URL ?>uploads/products/<?= $p['image'] ?>" width="30" class="ms-2 rounded">
                            <?php endif; ?>
                        </td>
                        <td><?= $p['category_name'] ?? '-' ?></td>
                        <td>Rp <?= number_format($p['price'], 0, ',', '.') ?></td>
                        <td>Rp <?= number_format($p['cost'], 0, ',', '.') ?></td>
                        <td>
                            <span class="badge bg-<?= $p['is_active'] ? 'success' : 'secondary' ?>">
                                <?= $p['is_active'] ? 'Aktif' : 'Nonaktif' ?>
                            </span>
                        </td>
                        <td>
                            <a href="<?= BASE_URL ?>product/edit/<?= $p['id'] ?>" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="<?= BASE_URL ?>product/delete/<?= $p['id'] ?>" class="btn btn-sm btn-outline-danger"
                               onclick="return confirm('Hapus produk ini?')">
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
$title = 'Produk';
$activePage = 'products';
include 'views/layout.php';
?>
