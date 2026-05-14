<?php ob_start(); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-file-earmark-text"></i> Faktur #<?= htmlspecialchars($invoice['invoice_number']) ?></h1>
    <div>
        <a href="<?= BASE_URL ?>invoices" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
        <?php if ($invoice['status'] != 'paid'): ?>
            <a href="<?= BASE_URL ?>invoice/pay/<?= $invoice['id'] ?>" class="btn btn-success">
                <i class="bi bi-cash"></i> Bayar
            </a>
        <?php endif; ?>
        <button class="btn btn-outline-primary" onclick="window.print()">
            <i class="bi bi-printer"></i> Print
        </button>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Detail Faktur</h5>
            </div>
            <div class="card-body">
                <div class="mb-4">
                    <strong>Invoice No:</strong> <?= htmlspecialchars($invoice['invoice_number']) ?><br>
                    <strong>Tanggal:</strong> <?= date('d/m/Y', strtotime($invoice['invoice_date'])) ?><br>
                    <strong>Jatuh Tempo:</strong> <?= date('d/m/Y', strtotime($invoice['due_date'])) ?><br>
                    <strong>Status:</strong>
                    <span class="badge bg-<?= $invoice['status'] == 'paid' ? 'success' : ($invoice['status'] == 'overdue' ? 'danger' : ($invoice['status'] == 'sent' ? 'primary' : 'warning')) ?>">
                        <?= ucfirst($invoice['status']) ?>
                    </span>
                </div>

                <?php if ($salesOrder): ?>
                <div class="mb-4">
                    <h6>Sales Order Terkait</h6>
                    <p><strong><?= htmlspecialchars($salesOrder['order_number']) ?></strong><br>
                       Tanggal: <?= date('d/m/Y', strtotime($salesOrder['order_date'])) ?></p>
                </div>
                <?php endif; ?>

                <table class="table">
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th class="text-end">Qty</th>
                            <th class="text-end">Harga</th>
                            <th class="text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $subtotal = $invoice['subtotal'];
                        ?>
                        <tr>
                            <td colspan="2">Subtotal</td>
                            <td class="text-end" colspan="2">Rp <?= number_format($subtotal, 0, ',', '.') ?></td>
                        </tr>
                        <tr>
                            <td colspan="2">Diskon</td>
                            <td class="text-end" colspan="2">- Rp <?= number_format($invoice['discount'] ?? 0, 0, ',', '.') ?></td>
                        </tr>
                        <tr>
                            <td colspan="2">PPN/Pajak</td>
                            <td class="text-end" colspan="2">+ Rp <?= number_format($invoice['tax'] ?? 0, 0, ',', '.') ?></td>
                        </tr>
                        <tr class="table-primary fw-bold">
                            <td colspan="2">TOTAL</td>
                            <td class="text-end" colspan="2">Rp <?= number_format($invoice['total'], 0, ',', '.') ?></td>
                        </tr>
                        <tr class="table-success">
                            <td colspan="2">Sudah Dibayar</td>
                            <td class="text-end" colspan="2">Rp <?= number_format($invoice['paid_amount'], 0, ',', '.') ?></td>
                        </tr>
                        <tr class="table-danger fw-bold">
                            <td colspan="2">SISA TAGIHAN</td>
                            <td class="text-end" colspan="2">Rp <?= number_format($invoice['total'] - $invoice['paid_amount'], 0, ',', '.') ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Pelanggan</h5>
            </div>
            <div class="card-body">
                <p><strong><?= htmlspecialchars($customer['name']) ?></strong></p>
                <p><?= htmlspecialchars($customer['phone']) ?></p>
                <?php if ($customer['email']): ?>
                    <p><?= htmlspecialchars($customer['email']) ?></p>
                <?php endif; ?>
                <?php if ($customer['address']): ?>
                    <p><?= nl2br(htmlspecialchars($customer['address'])) ?></p>
                <?php endif; ?>
                <p><strong>Poin: <?= $customer['Loyalty_points'] ?></strong></p>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">Riwayat Pembayaran</h5>
            </div>
            <div class="card-body">
                <?php if (empty($payments)): ?>
                    <p class="text-muted">Belum ada pembayaran.</p>
                <?php else: ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($payments as $payment): ?>
                        <div class="list-group-item px-0">
                            <div class="d-flex w-100 justify-content-between">
                                <strong>Rp <?= number_format($payment['amount'], 0, ',', '.') ?></strong>
                                <small><?= date('d/m/Y', strtotime($payment['payment_date'])) ?></small>
                            </div>
                            <small class="text-muted">
                                <?= ucfirst($payment['payment_method']) ?>
                                <?php if ($payment['reference']): ?>| Ref: <?= $payment['reference'] ?><?php endif; ?>
                            </small>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                <a href="<?= BASE_URL ?>invoice/pay/<?= $invoice['id'] ?>" class="btn btn-sm btn-success w-100 mt-2">
                    <i class="bi bi-plus"></i> Tambah Pembayaran
                </a>
            </div>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
$title = 'Faktur';
$activePage = 'invoices';
include 'views/layout.php';
?>
