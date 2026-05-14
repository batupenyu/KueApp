<?php ob_start(); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-cash"></i> Input Pembayaran</h1>
    <a href="<?= BASE_URL ?>invoice/view/<?= $invoice['id'] ?>" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Batal
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="alert alert-info">
            <strong>Faktur:</strong> <?= htmlspecialchars($invoice['invoice_number']) ?><br>
            <strong>Pelanggan:</strong> <?= htmlspecialchars($customer['name']) ?><br>
            <strong>Total Tagihan:</strong> Rp <?= number_format($invoice['total'], 0, ',', '.') ?><br>
            <strong>Sisa Tagihan:</strong> Rp <?= number_format($invoice['total'] - $invoice['paid_amount'], 0, ',', '.') ?>
        </div>

        <?php if ($invoice['status'] == 'paid'): ?>
            <div class="alert alert-success">
                Faktur ini sudah lunas.
            </div>
        <?php else: ?>
            <form method="POST" action="">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Jumlah Pembayaran (Rp) *</label>
                            <input type="text" name="amount" class="form-control number-format" required
                                   value="<?= number_format($invoice['total'] - $invoice['paid_amount'], 0, ',', '.') ?>">
                            <small class="text-muted">Maksimal: Rp <?= number_format($invoice['total'] - $invoice['paid_amount'], 0, ',', '.') ?></small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Metode Pembayaran *</label>
                            <select name="payment_method" class="form-select" required>
                                <option value="cash">Cash</option>
                                <option value="transfer">Transfer Bank</option>
                                <option value="card">Kartu Debit/Kredit</option>
                                <option value="other">Lainnya</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Tanggal Pembayaran *</label>
                            <input type="date" name="payment_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">No. Referensi</label>
                            <input type="text" name="reference" class="form-control" placeholder="No. Bukti transfer, dll">
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="mb-3">
                            <label class="form-label">Catatan</label>
                            <textarea name="notes" class="form-control" rows="2"></textarea>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="<?= BASE_URL ?>invoice/view/<?= $invoice['id'] ?>" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-circle"></i> Proses Pembayaran
                    </button>
                </div>
            </form>
        <?php endif; ?>
    </div>
</div>
<?php
$content = ob_get_clean();
$title = 'Bayar Faktur';
$activePage = 'invoices';
include 'views/layout.php';
?>
