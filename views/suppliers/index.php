<?php ob_start(); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-truck"></i> Supplier</h1>
    <a href="<?= BASE_URL ?>supplier/add" class="btn btn-primary">
        <i class="bi bi-plus"></i> Tambah Supplier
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
                        <th>Contact Person</th>
                        <th>Telepon</th>
                        <th>Email</th>
                        <th>Payment Terms</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($suppliers as $s): ?>
                    <tr>
                        <td><code><?= $s['supplier_code'] ?></code></td>
                        <td><strong><?= htmlspecialchars($s['name']) ?></strong></td>
                        <td><?= htmlspecialchars($s['contact_person'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($s['phone']) ?></td>
                        <td><?= htmlspecialchars($s['email'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($s['payment_terms'] ?? '-') ?></td>
                        <td>
                            <a href="<?= BASE_URL ?>supplier/edit/<?= $s['id'] ?>" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="<?= BASE_URL ?>supplier/delete/<?= $s['id'] ?>" class="btn btn-sm btn-outline-danger"
                               onclick="return confirm('Hapus supplier ini?')">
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
$title = 'Supplier';
$activePage = 'suppliers';
include 'views/layout.php';
?>
