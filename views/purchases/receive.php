<?php ob_start(); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-box-seam"></i> Terima Barang - PO #<?= htmlspecialchars($po['po_number']) ?></h1>
    <a href="<?= BASE_URL ?>purchase/view/<?= $po['id'] ?>" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Batal
    </a>
</div>

<div class="card mb-4">
    <div class="card-body">
        <div class="alert alert-info">
            <i class="bi bi-info-circle"></i>
            Masukkan kuantitas yang diterima untuk setiap item.
            Stok akan otomatis ditambahkan.
        </div>

        <form method="POST" action="">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Bahan</th>
                            <th>Ordered</th>
                            <th>Received</th>
                            <th>Sisa</th>
                            <th>Harga/Unit</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $i = 1;
                        foreach ($items as $item):
                            $sisa = $item['quantity'];
                        ?>
                        <tr>
                            <td><?= $i++ ?></td>
                            <td>
                                <strong><?= htmlspecialchars($item['ingredient_name']) ?></strong>
                                <input type="hidden" name="ingredient_id[<?= $item['id'] ?>]" value="<?= $item['ingredient_id'] ?>">
                            </td>
                            <td><?= number_format($item['quantity'], 2) ?> <?= $item['unit'] ?></td>
                            <td>
                                <input type="number" step="0.01" name="received_qty[<?= $item['id'] ?>]"
                                       class="form-control" value="<?= $item['quantity'] ?>"
                                       min="0" max="<?= $item['quantity'] ?>" required>
                            </td>
                            <td>
                                <span class="badge bg-warning">
                                    Sisa: <?= number_format($sisa, 2) ?> <?= $item['unit'] ?>
                                </span>
                            </td>
                            <td>Rp <?= number_format($item['unit_price'], 0, ',', '.') ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-check-circle"></i> Konfirmasi Penerimaan
                </button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header bg-white">
        <h5 class="mb-0">Ringkasan</h5>
    </div>
    <div class="card-body">
        <p><strong>Total PO:</strong> Rp <?= number_format($po['total_amount'], 0, ',', '.') ?></p>
        <p><strong>Tanggal Order:</strong> <?= date('d/m/Y', strtotime($po['order_date'])) ?></p>
        <p><strong>Supplier:</strong> <?= htmlspecialchars($supplier['name'] ?? '') ?></p>
    </div>
</div>
<?php
$content = ob_get_clean();
$title = 'Terima Barang';
$activePage = 'purchases';
include 'views/layout.php';
?>
