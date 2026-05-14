<?php ob_start(); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-gear"></i> Laporan Produksi</h1>
    <form class="d-flex gap-2" method="GET">
        <input type="date" name="start_date" value="<?= $startDate ?>" class="form-control">
        <input type="date" name="end_date" value="<?= $endDate ?>" class="form-control">
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-filter"></i> Filter
        </button>
    </form>
</div>

<div class="card">
    <div class="card-body">
        <?php if (empty($data)): ?>
            <p class="text-muted">Tidak ada data produksi pada periode ini.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Tanggal</th>
                            <th>Produk</th>
                            <th>Jumlah Produksi</th>
                            <th>Jumlah Batch</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $grandQty = 0;
                        $grandBatch = 0;
                        foreach ($data as $row):
                            $grandQty += $row['total_quantity'];
                            $grandBatch += $row['batch_count'];
                        ?>
                        <tr>
                            <td><?= date('d/m/Y', strtotime($row['production_date'])) ?></td>
                            <td><strong><?= htmlspecialchars($row['product_name']) ?></strong></td>
                            <td><?= number_format($row['total_quantity']) ?> pcs</td>
                            <td><?= $row['batch_count'] ?> batch</td>
                        </tr>
                        <?php endforeach; ?>
                        <tr class="table-primary fw-bold">
                            <td colspan="2">TOTAL</td>
                            <td><?= number_format($grandQty) ?> pcs</td>
                            <td><?= $grandBatch ?> batch</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php
$content = ob_get_clean();
$title = 'Laporan Produksi';
$activePage = 'reports';
include 'views/layout.php';
?>
