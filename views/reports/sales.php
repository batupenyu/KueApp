<?php ob_start(); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-bar-chart"></i> Laporan Penjualan</h1>
    <form class="d-flex gap-2" method="GET">
        <input type="date" name="start_date" value="<?= $startDate ?>" class="form-control">
        <input type="date" name="end_date" value="<?= $endDate ?>" class="form-control">
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-filter"></i> Filter
        </button>
    </form>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">Grafik Penjualan Harian</h5>
            </div>
            <div class="card-body">
                <?php if (empty($salesData)): ?>
                    <p class="text-muted">Tidak ada data penjualan pada periode ini.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Orders</th>
                                    <th>Qty Items</th>
                                    <th>Total Penjualan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $grandTotal = 0;
                                $grandOrders = 0;
                                $grandItems = 0;
                                foreach ($salesData as $row):
                                    $grandTotal += $row['revenue'];
                                    $grandOrders += $row['orders'];
                                    $grandItems += $row['items'];
                                ?>
                                <tr>
                                    <td><?= date('d/m/Y', strtotime($row['date'])) ?></td>
                                    <td><?= number_format($row['orders']) ?></td>
                                    <td><?= number_format($row['items']) ?></td>
                                    <td>Rp <?= number_format($row['revenue'], 0, ',', '.') ?></td>
                                </tr>
                                <?php endforeach; ?>
                                <tr class="table-primary fw-bold">
                                    <td>TOTAL</td>
                                    <td><?= number_format($grandOrders) ?></td>
                                    <td><?= number_format($grandItems) ?></td>
                                    <td>Rp <?= number_format($grandTotal, 0, ',', '.') ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
$title = 'Laporan Penjualan';
$activePage = 'reports';
include 'views/layout.php';
?>
