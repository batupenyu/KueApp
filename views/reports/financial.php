<?php ob_start(); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-bar-chart"></i> Laporan Keuangan</h1>
    <form class="d-flex gap-2" method="GET">
        <select name="month" class="form-select">
            <?php for($m=1;$m<=12;$m++): ?>
            <option value="<?= $m ?>" <?= $m == $month ? 'selected' : '' ?>>
                <?= date('F', mktime(0,0,0,$m,1,2000)) ?>
            </option>
            <?php endfor; ?>
        </select>
        <select name="year" class="form-select">
            <?php for($y=date('Y')-2;$y<=date('Y');$y++): ?>
            <option value="<?= $y ?>" <?= $y == $year ? 'selected' : '' ?>><?= $y ?></option>
            <?php endfor; ?>
        </select>
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-filter"></i> Filter
        </button>
    </form>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card text-white bg-success h-100">
            <div class="card-body">
                <h5 class="card-title">Total Penjualan</h5>
                <h2 class="card-text">Rp <?= number_format($totalRevenue, 0, ',', '.') ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-danger h-100">
            <div class="card-body">
                <h5 class="card-title">Total Biaya</h5>
                <h2 class="card-text">Rp <?= number_format($totalCost, 0, ',', '.') ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-info h-100">
            <div class="card-body">
                <h5 class="card-title">Profit</h5>
                <h2 class="card-text">Rp <?= number_format($profit, 0, ',', '.') ?></h2>
                <small>Margin: <?= $totalRevenue > 0 ? round(($profit/$totalRevenue)*100, 2) : 0 ?>%</small>
            </div>
        </div>
    </div>
</div>

<div class="card mt-4">
    <div class="card-header bg-white">
        <h5 class="mb-0"><i class="bi bi-trophy"></i> Produk Terlaris</h5>
    </div>
    <div class="card-body">
        <?php if (empty($topProducts)): ?>
            <p class="text-muted">Tidak ada data penjualan pada periode ini.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Produk</th>
                            <th>Qty Terjual</th>
                            <th>Pendapatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($topProducts as $p): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($p['name']) ?></strong><br><small><?= $p['product_code'] ?></small></td>
                            <td><?= number_format($p['total_sold']) ?> pcs</td>
                            <td>Rp <?= number_format($p['total_revenue'], 0, ',', '.') ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php
$content = ob_get_clean();
$title = 'Laporan Keuangan';
$activePage = 'reports';
include 'views/layout.php';
?>
