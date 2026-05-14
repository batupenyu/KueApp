<?php ob_start(); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-cash-stack"></i> Penjualan</h1>
    <a href="<?= BASE_URL ?>sale/add" class="btn btn-primary">
        <i class="bi bi-plus"></i> Buat Pesanan
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>No. Order</th>
                        <th>Pelanggan</th>
                        <th>Tanggal</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Pembayaran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($sales as $s): ?>
                    <tr>
                        <td><code><?= $s['order_number'] ?></code></td>
                        <td>
                            <strong><?= htmlspecialchars($s['customer_name']) ?></strong><br>
                            <small><?= htmlspecialchars($s['customer_phone']) ?></small>
                        </td>
                        <td><?= date('d/m/Y', strtotime($s['order_date'])) ?></td>
                        <td>Rp <?= number_format($s['grand_total'], 0, ',', '.') ?></td>
                        <td>
                            <span class="badge bg-<?= $s['status'] == 'completed' ? 'success' : ($s['status'] == 'pending' ? 'warning' : 'secondary') ?>">
                                <?= ucfirst($s['status']) ?>
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-<?= $s['payment_status'] == 'paid' ? 'success' : ($s['payment_status'] == 'partial' ? 'warning' : 'danger') ?>">
                                <?= ucfirst($s['payment_status']) ?>
                            </span>
                        </td>
                        <td>
                            <a href="<?= BASE_URL ?>sale/view/<?= $s['id'] ?>" class="btn btn-sm btn-outline-info">
                                <i class="bi bi-eye"></i>
                            </a>
                            <?php if ($s['status'] == 'pending'): ?>
                                <a href="<?= BASE_URL ?>sale/complete/<?= $s['id'] ?>" class="btn btn-sm btn-success"
                                   onclick="return confirm('Selesaikan pesanan ini? Stok akan dikurangi.')">
                                    <i class="bi bi-check"></i> Selesai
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
$title = 'Penjualan';
$activePage = 'sales';
include 'views/layout.php';
?>
