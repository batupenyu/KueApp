<?php
class Invoice extends Controller {
    private $model;

    public function __construct() {
        parent::__construct();
        $this->requireAuth();
        $this->model = new InvoiceModel();
    }

    public function index() {
        $invoices = $this->model->getWithCustomer();
        $this->render('invoices/index', ['invoices' => $invoices]);
    }

    public function view($id) {
        $invoice = $this->model->find($id);
        if (!$invoice) {
            $_SESSION['error'] = 'Invoice tidak ditemukan!';
            redirect(BASE_URL . 'invoices');
        }

        $customer = $this->pdo->query("SELECT * FROM customers WHERE id = {$invoice['customer_id']}")->fetch();
        $salesOrder = null;
        if ($invoice['so_id']) {
            $salesOrder = $this->pdo->query("SELECT * FROM sales_orders WHERE id = {$invoice['so_id']}")->fetch();
        }

        $payments = $this->pdo->query("
            SELECT * FROM payments WHERE invoice_id = $id ORDER BY payment_date DESC
        ")->fetchAll();

        $this->render('invoices/view', [
            'invoice' => $invoice,
            'customer' => $customer,
            'salesOrder' => $salesOrder,
            'payments' => $payments
        ]);
    }

    public function pay($id) {
        $invoice = $this->model->find($id);
        if (!$invoice) {
            $_SESSION['error'] = 'Invoice tidak ditemukan!';
            redirect(BASE_URL . 'invoices');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $amount = str_replace(',', '', $_POST['amount']);
            $paymentMethod = $_POST['payment_method'];
            $paymentDate = $_POST['payment_date'];
            $reference = sanitize($_POST['reference']);
            $notes = sanitize($_POST['notes']);

            if ($amount > ($invoice['total'] - $invoice['paid_amount'])) {
                $_SESSION['error'] = 'Jumlah pembayaran melebihi sisa tagihan!';
                redirect(BASE_URL . 'invoice/pay/' . $id);
            }

            $paymentNumber = $this->generateCode('PAY', 'payments', 'payment_number');

            $this->pdo->beginTransaction();
            try {
                // Insert payment
                $this->pdo->prepare("
                    INSERT INTO payments
                    (payment_number, invoice_id, customer_id, amount, payment_method, payment_date, reference, notes, created_by)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
                ")->execute([
                    $paymentNumber, $id, $invoice['customer_id'], $amount,
                    $paymentMethod, $paymentDate, $reference, $notes,
                    $_SESSION['user_id'] ?? null
                ]);

                // Update invoice
                $newPaid = $invoice['paid_amount'] + $amount;
                $status = 'paid';
                if ($newPaid < $invoice['total']) {
                    $status = 'partial';
                }

                $this->model->update($id, ['paid_amount' => $newPaid]);

                // Update invoices table status
                $this->pdo->prepare("UPDATE invoices SET status = ? WHERE id = ?")
                    ->execute([$status, $id]);

                $this->pdo->commit();
                $this->logActivity('payment', 'invoice', $id, "Payment received: $paymentNumber");
                $_SESSION['success'] = 'Pembayaran berhasil dicatat!';
            } catch (Exception $e) {
                $this->pdo->rollback();
                $_SESSION['error'] = $e->getMessage();
            }

            redirect(BASE_URL . 'invoice/view/' . $id);
        }

        $this->render('invoices/pay', [
            'invoice' => $invoice,
            'customer' => $this->pdo->query("SELECT * FROM customers WHERE id = {$invoice['customer_id']}")->fetch()
        ]);
    }
}
