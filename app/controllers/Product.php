<?php
class Product extends Controller {
    private $model;

    public function __construct() {
        parent::__construct();
        $this->requireAuth();
        $this->model = new ProductModel();
    }

    public function index() {
        $products = $this->model->getWithCategory();
        $this->render('products/index', ['products' => $products]);
    }

    public function add() {
        $categories = $this->pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'product_code' => $this->generateCode('PRD', 'products', 'product_code'),
                'name' => sanitize($_POST['name']),
                'description' => sanitize($_POST['description']),
                'category_id' => !empty($_POST['category_id']) ? $_POST['category_id'] : null,
                'price' => str_replace(['.', ','], '', $_POST['price']),
                'cost' => str_replace(['.', ','], '', $_POST['cost']),
                'is_active' => isset($_POST['is_active']) ? 1 : 0
            ];

            if ($this->model->insert($data)) {
                $this->logActivity('add', 'product', $this->pdo->lastInsertId(), "Added product: {$data['name']}");
                $_SESSION['success'] = 'Product berhasil ditambahkan!';
                redirect(BASE_URL . 'products');
            }
        }

        $this->render('products/form', [
            'product' => null,
            'categories' => $categories
        ]);
    }

    public function edit($id) {
        $product = $this->model->find($id);
        if (!$product) {
            $_SESSION['error'] = 'Produk tidak ditemukan!';
            redirect(BASE_URL . 'products');
        }

        $categories = $this->pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name' => sanitize($_POST['name']),
                'description' => sanitize($_POST['description']),
                'category_id' => !empty($_POST['category_id']) ? $_POST['category_id'] : null,
                'price' => str_replace(['.', ','], '', $_POST['price']),
                'cost' => str_replace(['.', ','], '', $_POST['cost']),
                'is_active' => isset($_POST['is_active']) ? 1 : 0
            ];

            if ($this->model->update($id, $data)) {
                $this->logActivity('edit', 'product', $id, "Updated product: {$data['name']}");
                $_SESSION['success'] = 'Product berhasil diperbarui!';
                redirect(BASE_URL . 'products');
            }
        }

        $this->render('products/form', [
            'product' => $product,
            'categories' => $categories
        ]);
    }

    public function delete($id) {
        $product = $this->model->find($id);
        if ($product) {
            // Check if product is used in sales orders or production
            $inUse = $this->pdo->query("
                SELECT COUNT(*) FROM so_items WHERE product_id = $id
                UNION
                SELECT COUNT(*) FROM productions WHERE product_id = $id
            ")->fetchColumn();

            if ($inUse > 0) {
                $_SESSION['error'] = 'Produk tidak dapat dihapus karena sedang digunakan!';
            } else {
                $this->model->delete($id);
                $this->logActivity('delete', 'product', $id, "Deleted product: {$product['name']}");
                $_SESSION['success'] = 'Produk berhasil dihapus!';
            }
        }
        redirect(BASE_URL . 'products');
    }

    // BOM Management
    public function addBom($productId) {
        $product = $this->model->find($productId);
        if (!$product) {
            $_SESSION['error'] = 'Produk tidak ditemukan!';
            redirect(BASE_URL . 'products');
        }

        $ingredientId = $_POST['ingredient_id'];
        $quantity = str_replace(',', '', $_POST['quantity']);
        $wastePercent = str_replace(',', '', $_POST['waste_percent'] ?? 0);

        // Check if already exists
        $existing = $this->pdo->prepare("SELECT id FROM bom WHERE product_id = ? AND ingredient_id = ?");
        $existing->execute([$productId, $ingredientId]);
        if ($existing->fetch()) {
            $_SESSION['error'] = 'Bahan sudah ada di resep!';
            redirect(BASE_URL . "product/edit/$productId");
        }

        $stmt = $this->pdo->prepare("
            INSERT INTO bom (product_id, ingredient_id, quantity, waste_percent)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([$productId, $ingredientId, $quantity, $wastePercent]);

        $this->logActivity('add_bom', 'product', $productId, "Added ingredient #$ingredientId to BOM");
        $_SESSION['success'] = 'Bahan berhasil ditambahkan ke resep!';
        redirect(BASE_URL . "product/edit/$productId");
    }

    public function deleteBom($productId, $ingredientId) {
        $product = $this->model->find($productId);
        if (!$product) {
            $_SESSION['error'] = 'Produk tidak ditemukan!';
            redirect(BASE_URL . 'products');
        }

        $stmt = $this->pdo->prepare("DELETE FROM bom WHERE product_id = ? AND ingredient_id = ?");
        $stmt->execute([$productId, $ingredientId]);

        $this->logActivity('delete_bom', 'product', $productId, "Removed ingredient #$ingredientId from BOM");
        $_SESSION['success'] = 'Bahan berhasil dihapus dari resep!';
        redirect(BASE_URL . "product/edit/$productId");
    }
}
