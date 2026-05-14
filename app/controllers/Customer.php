<?php
class Customer extends Controller {
    private $model;

    public function __construct() {
        parent::__construct();
        $this->requireAuth();
        $this->model = new CustomerModel();
    }

    public function index() {
        $customers = $this->model->all();
        $this->render('customers/index', ['customers' => $customers]);
    }

    public function add() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'customer_code' => $this->generateCode('CUS', 'customers', 'customer_code'),
                'name' => sanitize($_POST['name']),
                'email' => sanitize($_POST['email']),
                'phone' => sanitize($_POST['phone']),
                'address' => sanitize($_POST['address']),
                'city' => sanitize($_POST['city'])
            ];

            if ($this->model->insert($data)) {
                $this->logActivity('add', 'customer', $this->pdo->lastInsertId(), "Added customer: {$data['name']}");
                $_SESSION['success'] = 'Pelanggan berhasil ditambahkan!';
                redirect(BASE_URL . 'customers');
            }
        }

        $this->render('customers/form', ['customer' => null]);
    }

    public function edit($id) {
        $customer = $this->model->find($id);
        if (!$customer) {
            $_SESSION['error'] = 'Pelanggan tidak ditemukan!';
            redirect(BASE_URL . 'customers');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name' => sanitize($_POST['name']),
                'email' => sanitize($_POST['email']),
                'phone' => sanitize($_POST['phone']),
                'address' => sanitize($_POST['address']),
                'city' => sanitize($_POST['city'])
            ];

            if ($this->model->update($id, $data)) {
                $this->logActivity('edit', 'customer', $id, "Updated customer: {$data['name']}");
                $_SESSION['success'] = 'Pelanggan berhasil diperbarui!';
                redirect(BASE_URL . 'customers');
            }
        }

        $this->render('customers/form', ['customer' => $customer]);
    }

    public function delete($id) {
        $customer = $this->model->find($id);
        if ($customer) {
            // Check if customer has orders
            $hasOrders = $this->pdo->query("SELECT COUNT(*) FROM sales_orders WHERE customer_id = $id")->fetchColumn();

            if ($hasOrders > 0) {
                $_SESSION['error'] = 'Pelanggan tidak dapat dihapus karena memiliki riwayat pesanan!';
            } else {
                $this->model->delete($id);
                $this->logActivity('delete', 'customer', $id, "Deleted customer: {$customer['name']}");
                $_SESSION['success'] = 'Pelanggan berhasil dihapus!';
            }
        }
        redirect(BASE_URL . 'customers');
    }
}
