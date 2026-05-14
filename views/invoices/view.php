<?php ob_start(); ?>
<style>
@media print {
    .no-print { display: none !important; }
    .card { border: 1px solid #dee2e6 !important; }
}
</style>

<div class="d-flex justify-content-between align-items-center mb-3 no-print">
    <h5 class="mb-0"><i class="bi bi-file-earmark-text"></i> Faktur</h5>
    <div class="d-flex gap-2">
        <a href="<?= BASE_URL ?>invoices" class="btn btn-sm btn-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
        <?php if ($invoice['status'] != 'paid'): ?>
        <a href="<?= BASE_URL ?>invoice/pay/<?= $invoice['id'] ?>" class="btn btn-sm btn-success"><i class="bi bi-cash"></i> Bayar</a>
        <?php endif; ?>
        <button class="btn btn-sm btn-outline-primary" onclick="window.print()"><i class="bi bi-printer"></i> Print</button>
    </div>
</div>

<div class="card">
    <div class="card-body p-4">
        
        <div class="row mb-3">
            <div class="col-6">
                <h4 class="fw-bold"><?= APP_NAME ?></h4>
                <div class="text-muted small">Sistem ERP Usaha Kue</div>
            </div>
            <div class="col-6 text-end">
                <h5 class="fw-bold">FAKTUR</h5>
                <div><strong><?= htmlspecialchars($invoice['invoice_number']) ?></strong></div>
                <div class="small">Tgl: <?= date('d/m/Y', strtotime($invoice['invoice_date'])) ?> &nbsp;|&nbsp; Jatuh Tempo: <?= date('d/m/Y', strtotime($invoice['due_date'])) ?></div>
                <span class="badge bg-<?= $invoice['status'] == 'paid' ? 'success' : ($invoice['status'] == 'overdue' ? 'danger' : ($invoice['status'] == 'sent' ? 'primary' : 'warning')) ?>">
                    <?= ucfirst($invoice['status']) ?>
                </span>
            </div>
        </div>

        <hr class="my-2">

        
        <div class="row mb-3">
            <div class="col-6">
                <div class="small text-muted">TAGIHAN KEPADA</div>
                <strong><?= htmlspecialchars($customer['name']) ?></strong><br>
                <span class="small"><?= htmlspecialchars($customer['phone']) ?></span>
                <?php if ($customer['email']): ?><br><span class="small"><?= htmlspecialchars($customer['email']) ?></span><?php endif; ?>
                <?php if ($customer['address']): ?><br><span class="small"><?= nl2br(htmlspecialchars($customer['address'])) ?></span><?php endif; ?>
            </div>
            <?php if ($salesOrder): ?>
            <div class="col-6 text-end">
                <div class="small text-muted">SALES ORDER</div>
                <strong><?= htmlspecialchars($salesOrder['order_number']) ?></strong><br>
                <span class="small"><?= date('d/m/Y', strtotime($salesOrder['order_date'])) ?></span>
            </div>
            <?php endif; ?>
        </div>

        
        <table class="table table-sm table-bordered mb-3">
            <tbody>
                <tr><td>Subtotal</td><td class="text-end">Rp <?= number_format($invoice['subtotal'], 0, ',', '.') ?></td></tr>
                <tr><td>Diskon</td><td class="text-end">- Rp <?= number_format($invoice['discount'] ?? 0, 0, ',', '.') ?></td></tr>
                <tr><td>Pajak</td><td class="text-end">+ Rp <?= number_format($invoice['tax'] ?? 0, 0, ',', '.') ?></td></tr>
                <tr class="table-primary fw-bold"><td>TOTAL</td><td class="text-end">Rp <?= number_format($invoice['total'], 0, ',', '.') ?></td></tr>
                <tr class="table-success"><td>Dibayar</td><td class="text-end">Rp <?= number_format($invoice['paid_amount'], 0, ',', '.') ?></td></tr>
                <tr class="table-danger fw-bold"><td>SISA</td><td class="text-end">Rp <?= number_format($invoice['total'] - $invoice['paid_amount'], 0, ',', '.') ?></td></tr>
            </tbody>
        </table>

        
        <?php if (!empty($payments)): ?>
        <div class="small text-muted mb-1">RIWAYAT PEMBAYARAN</div>
        <table class="table table-sm table-striped mb-0">
            <thead><tr><th>Tanggal</th><th>Metode</th><th>Referensi</th><th class="text-end">Jumlah</th></tr></thead>
            <tbody>
                <?php foreach ($payments as $p): ?>
                <tr>
                    <td><?= date('d/m/Y', strtotime($p['payment_date'])) ?></td>
                    <td><?= ucfirst($p['payment_method']) ?></td>
                    <td><?= htmlspecialchars($p['reference'] ?? '-') ?></td>
                    <td class="text-end">Rp <?= number_format($p['amount'], 0, ',', '.') ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
        <div class="text-muted small">Belum ada pembayaran.</div>
        <?php endif; ?>
    </div>
</div>
<?php
$content = ob_get_clean();
$title = 'Faktur ' . $invoice['invoice_number'];
$activePage = 'invoices';
include 'views/layout.php';
?>
