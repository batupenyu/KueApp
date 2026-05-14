<?php ob_start(); ?>
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="bi bi-speedometer2"></i> Dashboard</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <span class="text-muted"><?= date('d F Y') ?></span>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card card-stat primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h3 class="mb-0"><?= number_format($totalProducts) ?></h3>
                        <small>Total Produk</small>
                    </div>
                    <div class="fs-1 opacity-50"><i class="bi bi-box-seam"></i></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-stat success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h3 class="mb-0"><?= number_format($totalCustomers) ?></h3>
                        <small>Pelanggan</small>
                    </div>
                    <div class="fs-1 opacity-50"><i class="bi bi-people"></i></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-stat warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h3 class="mb-0"><?= number_format($lowStock) ?></h3>
                        <small>Stok Rendah</small>
                    </div>
                    <div class="fs-1 opacity-50"><i class="bi bi-exclamation-triangle"></i></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-stat danger text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h3 class="mb-0">Rp <?= number_format($todaySales, 0, ',', '.') ?></h3>
                        <small>Penjualan Hari Ini</small>
                    </div>
                    <div class="fs-1 opacity-50"><i class="bi bi-cash-stack"></i></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <!-- Recent Sales -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-cart-check"></i> Pesanan Terbaru</h5>
            </div>
            <div class="card-body">
                <?php if (empty($recentSales)): ?>
                    <p class="text-muted">Belum ada pesanan.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>No. Order</th>
                                    <th>Pelanggan</th>
                                    <th>Tanggal</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentSales as $sale): ?>
                                <tr>
                                    <td><?= $sale['order_number'] ?></td>
                                    <td><?= htmlspecialchars($sale['customer_name']) ?></td>
                                    <td><?= date('d/m/Y', strtotime($sale['order_date'])) ?></td>
                                    <td>Rp <?= number_format($sale['grand_total'], 0, ',', '.') ?></td>
                                    <td>
                                        <span class="badge bg-<?= $sale['status'] == 'completed' ? 'success' : ($sale['status'] == 'pending' ? 'warning' : 'secondary') ?>">
                                            <?= ucfirst($sale['status']) ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Low Stock Alerts -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-exclamation-circle"></i> Peringatan Stok</h5>
            </div>
            <div class="card-body">
                <?php if (empty($lowStockItems)): ?>
                    <p class="text-muted">Semua stok aman.</p>
                <?php else: ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($lowStockItems as $item): ?>
                        <div class="list-group-item">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1"><?= htmlspecialchars($item['name']) ?></h6>
                                <small><?= $item['unit'] ?></small>
                            </div>
                            <small class="text-muted">
                                Stok: <?= number_format($item['current_stock']) ?> / Min: <?= number_format($item['min_stock']) ?>
                            </small>
                            <?php if ($item['supplier_name']): ?>
                                <br><small class="text-info"><?= $item['supplier_name'] ?></small>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                <a href="<?= BASE_URL ?>ingredients" class="btn btn-sm btn-outline-primary w-100 mt-2">
                    <i class="bi bi-eye"></i> Lihat Semua Bahan
                </a>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
$title = 'Dashboard';
$activePage = 'dashboard';
include 'views/layout.php';
?>
