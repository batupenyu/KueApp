<?php
class Category extends Controller {
    private $model;

    public function __construct() {
        parent::__construct();
        $this->requireAuth();
        $this->model = new CategoryModel();
    }

    public function index() {
        $categories = $this->model->all();
        $this->render('categories/index', ['categories' => $categories]);
    }

    public function add() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name' => sanitize($_POST['name']),
                'description' => sanitize($_POST['description'])
            ];

            if ($this->model->insert($data)) {
                $this->logActivity('add', 'category', $this->pdo->lastInsertId(), "Added category: {$data['name']}");
                $_SESSION['success'] = 'Kategori berhasil ditambahkan!';
                redirect(BASE_URL . 'categories');
            }
        }

        $this->render('categories/form', ['category' => null]);
    }

    public function edit($id) {
        $category = $this->model->find($id);
        if (!$category) {
            $_SESSION['error'] = 'Kategori tidak ditemukan!';
            redirect(BASE_URL . 'categories');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name' => sanitize($_POST['name']),
                'description' => sanitize($_POST['description'])
            ];

            if ($this->model->update($id, $data)) {
                $this->logActivity('edit', 'category', $id, "Updated category: {$data['name']}");
                $_SESSION['success'] = 'Kategori berhasil diperbarui!';
                redirect(BASE_URL . 'categories');
            }
        }

        $this->render('categories/form', ['category' => $category]);
    }

    public function delete($id) {
        $category = $this->model->find($id);
        if ($category) {
            // Check if category is used
            $inUse = $this->pdo->query("SELECT COUNT(*) FROM products WHERE category_id = $id")->fetchColumn();

            if ($inUse > 0) {
                $_SESSION['error'] = 'Kategori tidak dapat dihapus karena digunakan!';
            } else {
                $this->model->delete($id);
                $this->logActivity('delete', 'category', $id, "Deleted category: {$category['name']}");
                $_SESSION['success'] = 'Kategori berhasil dihapus!';
            }
        }
        redirect(BASE_URL . 'categories');
    }
}
