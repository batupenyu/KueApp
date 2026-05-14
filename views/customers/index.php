<?php ob_start(); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-people"></i> Pelanggan</h1>
    <a href="<?= BASE_URL ?>customer/add" class="btn btn-primary">
        <i class="bi bi-plus"></i> Tambah Pelanggan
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
                        <th>Telepon</th>
                        <th>Email</th>
                        <th>Kota</th>
                        <th>Poin</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($customers as $c): ?>
                    <tr>
                        <td><code><?= $c['customer_code'] ?></code></td>
                        <td><strong><?= htmlspecialchars($c['name']) ?></strong></td>
                        <td><?= htmlspecialchars($c['phone']) ?></td>
                        <td><?= htmlspecialchars($c['email'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($c['city'] ?? '-') ?></td>
                        <td><span class="badge bg-info"><?= $c[' Loyalty_points'] ?? $c['loyalty_points'] ?? 0 ?> poin</span></td>
                        <td>
                            <a href="<?= BASE_URL ?>customer/edit/<?= $c['id'] ?>" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="<?= BASE_URL ?>customer/delete/<?= $c['id'] ?>" class="btn btn-sm btn-outline-danger"
                               onclick="return confirm('Hapus pelanggan ini?')">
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
$title = 'Pelanggan';
$activePage = 'customers';
include 'views/layout.php';
?>
