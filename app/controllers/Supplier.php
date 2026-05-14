<?php
class Supplier extends Controller {
    private $model;

    public function __construct() {
        parent::__construct();
        $this->requireAuth();
        $this->model = new SupplierModel();
    }

    public function index() {
        $suppliers = $this->model->all();
        $this->render('suppliers/index', ['suppliers' => $suppliers]);
    }

    public function add() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'supplier_code' => $this->generateCode('SUP', 'suppliers', 'supplier_code'),
                'name' => sanitize($_POST['name']),
                'contact_person' => sanitize($_POST['contact_person']),
                'email' => sanitize($_POST['email']),
                'phone' => sanitize($_POST['phone']),
                'address' => sanitize($_POST['address']),
                'payment_terms' => sanitize($_POST['payment_terms'])
            ];

            if ($this->model->insert($data)) {
                $this->logActivity('add', 'supplier', $this->pdo->lastInsertId(), "Added supplier: {$data['name']}");
                $_SESSION['success'] = 'Supplier berhasil ditambahkan!';
                redirect(BASE_URL . 'suppliers');
            }
        }

        $this->render('suppliers/form', ['supplier' => null]);
    }

    public function edit($id) {
        $supplier = $this->model->find($id);
        if (!$supplier) {
            $_SESSION['error'] = 'Supplier tidak ditemukan!';
            redirect(BASE_URL . 'suppliers');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name' => sanitize($_POST['name']),
                'contact_person' => sanitize($_POST['contact_person']),
                'email' => sanitize($_POST['email']),
                'phone' => sanitize($_POST['phone']),
                'address' => sanitize($_POST['address']),
                'payment_terms' => sanitize($_POST['payment_terms'])
            ];

            if ($this->model->update($id, $data)) {
                $this->logActivity('edit', 'supplier', $id, "Updated supplier: {$data['name']}");
                $_SESSION['success'] = 'Supplier berhasil diperbarui!';
                redirect(BASE_URL . 'suppliers');
            }
        }

        $this->render('suppliers/form', ['supplier' => $supplier]);
    }

    public function delete($id) {
        $supplier = $this->model->find($id);
        if ($supplier) {
            // Check if supplier has ingredients
            $hasIngredients = $this->pdo->query("SELECT COUNT(*) FROM ingredients WHERE supplier_id = $id")->fetchColumn();

            if ($hasIngredients > 0) {
                $_SESSION['error'] = 'Supplier tidak dapat dihapus karena memiliki bahan terkait!';
            } else {
                $this->model->delete($id);
                $this->logActivity('delete', 'supplier', $id, "Deleted supplier: {$supplier['name']}");
                $_SESSION['success'] = 'Supplier berhasil dihapus!';
            }
        }
        redirect(BASE_URL . 'suppliers');
    }
}
