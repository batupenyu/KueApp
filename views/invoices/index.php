<?php ob_start(); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-file-earmark-text"></i> Faktur</h1>
    <a href="<?= BASE_URL ?>invoice/add" class="btn btn-primary">
        <i class="bi bi-plus"></i> Buat Faktur
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>No. Faktur</th>
                        <th>Pelanggan</th>
                        <th>Tanggal</th>
                        <th>Jatuh Tempo</th>
                        <th>Total</th>
                        <th>Dibayar</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($invoices as $inv): ?>
                    <tr>
                        <td><code><?= $inv['invoice_number'] ?></code></td>
                        <td><strong><?= htmlspecialchars($inv['customer_name']) ?></strong></td>
                        <td><?= date('d/m/Y', strtotime($inv['invoice_date'])) ?></td>
                        <td><?= date('d/m/Y', strtotime($inv['due_date'])) ?></td>
                        <td>Rp <?= number_format($inv['total'], 0, ',', '.') ?></td>
                        <td>Rp <?= number_format($inv['paid_amount'], 0, ',', '.') ?></td>
                        <td>
                            <span class="badge bg-<?= $inv['status'] == 'paid' ? 'success' : ($inv['status'] == 'overdue' ? 'danger' : ($inv['status'] == 'sent' ? 'primary' : 'warning')) ?>">
                                <?= ucfirst($inv['status']) ?>
                            </span>
                        </td>
                        <td>
                            <a href="<?= BASE_URL ?>invoice/view/<?= $inv['id'] ?>" class="btn btn-sm btn-outline-info">
                                <i class="bi bi-eye"></i>
                            </a>
                            <?php if ($inv['status'] != 'paid'): ?>
                                    <a href="<?= BASE_URL ?>invoice/pay/<?= $inv['id'] ?>" class="btn btn-sm btn-success">
                                    <i class="bi bi-cash"></i> Bayar
                                </a>
                            <?php endif; ?>
                            <a href="<?= BASE_URL ?>invoice/print/<?= $inv['id'] ?>" class="btn btn-sm btn-outline-secondary" target="_blank">
                                <i class="bi bi-printer"></i>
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
$title = 'Faktur';
$activePage = 'invoices';
include 'views/layout.php';
?>
