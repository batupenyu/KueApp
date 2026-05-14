<?php
class Ingredient extends Controller {
    private $model;

    public function __construct() {
        parent::__construct();
        $this->requireAuth();
        $this->model = new IngredientModel();
    }

    public function index() {
        $ingredients = $this->model->getWithSupplier();
        $lowStock = $this->model->getLowStock();
        $this->render('ingredients/index', [
            'ingredients' => $ingredients,
            'lowStock' => $lowStock
        ]);
    }

    public function add() {
        $suppliers = $this->pdo->query("SELECT id, name FROM suppliers ORDER BY name")->fetchAll();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'ingredient_code' => $this->generateCode('ING', 'ingredients', 'ingredient_code'),
                'name' => sanitize($_POST['name']),
                'description' => sanitize($_POST['description']),
                'unit' => $_POST['unit'],
                'current_stock' => 0,
                'min_stock' => str_replace(',', '', $_POST['min_stock']),
                'cost_per_unit' => str_replace(',', '', $_POST['cost_per_unit']),
                'supplier_id' => !empty($_POST['supplier_id']) ? $_POST['supplier_id'] : null
            ];

            if ($this->model->insert($data)) {
                $this->logActivity('add', 'ingredient', $this->pdo->lastInsertId(), "Added ingredient: {$data['name']}");
                $_SESSION['success'] = 'Bahan berhasil ditambahkan!';
                redirect(BASE_URL . 'ingredients');
            }
        }

        $this->render('ingredients/form', [
            'ingredient' => null,
            'suppliers' => $suppliers
        ]);
    }

    public function edit($id) {
        $ingredient = $this->model->find($id);
        if (!$ingredient) {
            $_SESSION['error'] = 'Bahan tidak ditemukan!';
            redirect(BASE_URL . 'ingredients');
        }

        $suppliers = $this->pdo->query("SELECT id, name FROM suppliers ORDER BY name")->fetchAll();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name' => sanitize($_POST['name']),
                'description' => sanitize($_POST['description']),
                'unit' => $_POST['unit'],
                'min_stock' => str_replace(',', '', $_POST['min_stock']),
                'cost_per_unit' => str_replace(',', '', $_POST['cost_per_unit']),
                'supplier_id' => !empty($_POST['supplier_id']) ? $_POST['supplier_id'] : null
            ];

            if ($this->model->update($id, $data)) {
                $this->logActivity('edit', 'ingredient', $id, "Updated ingredient: {$data['name']}");
                $_SESSION['success'] = 'Bahan berhasil diperbarui!';
                redirect(BASE_URL . 'ingredients');
            }
        }

        $this->render('ingredients/form', [
            'ingredient' => $ingredient,
            'suppliers' => $suppliers
        ]);
    }

    public function delete($id) {
        $ingredient = $this->model->find($id);
        if ($ingredient) {
            $this->model->delete($id);
            $this->logActivity('delete', 'ingredient', $id, "Deleted ingredient: {$ingredient['name']}");
            $_SESSION['success'] = 'Bahan berhasil dihapus!';
        }
        redirect(BASE_URL . 'ingredients');
    }

    public function stockAdjustment() {
        $this->requireAuth();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ingredientId = $_POST['ingredient_id'];
            $quantity = str_replace(',', '', $_POST['quantity']);
            $type = $_POST['type'];
            $notes = sanitize($_POST['notes']);
            $userId = $_SESSION['user_id'];

            $ingredient = $this->model->find($ingredientId);
            if (!$ingredient) {
                $_SESSION['error'] = 'Bahan tidak ditemukan!';
                redirect(BASE_URL . 'stock-adjustment');
            }

            $this->pdo->beginTransaction();

            try {
                if ($type === 'in') {
                    // Increase stock
                    $newStock = $ingredient['current_stock'] + $quantity;
                    $this->model->update($ingredientId, ['current_stock' => $newStock]);

                    $stmt = $this->pdo->prepare("
                        INSERT INTO stock_in (reference_type, ingredient_id, quantity, unit_cost, notes, created_by)
                        VALUES ('adjustment', ?, ?, ?, ?, ?)
                    ");
                    $stmt->execute([$ingredientId, $quantity, $ingredient['cost_per_unit'], $notes, $userId]);
                } else {
                    // Decrease stock
                    $newStock = $ingredient['current_stock'] - $quantity;
                    if ($newStock < 0) {
                        throw new Exception('Stok tidak mencukupi!');
                    }
                    $this->model->update($ingredientId, ['current_stock' => $newStock]);

                    $stmt = $this->pdo->prepare("
                        INSERT INTO stock_out (reference_type, ingredient_id, quantity, notes, created_by)
                        VALUES ('adjustment', ?, ?, ?, ?)
                    ");
                    $stmt->execute([$ingredientId, $quantity, $notes, $userId]);
                }

                $this->pdo->commit();
                $this->logActivity('stock_adjustment', 'inventory', $ingredientId, "Stock adjusted: {$type} {$quantity} {$ingredient['unit']}");
                $_SESSION['success'] = 'Stok berhasil disesuaikan!';
            } catch (Exception $e) {
                $this->pdo->rollback();
                $_SESSION['error'] = $e->getMessage();
            }

            redirect(BASE_URL . 'stock-adjustment');
        }

        $ingredients = $this->model->getWithSupplier();
        $this->render('ingredients/adjustment', ['ingredients' => $ingredients]);
    }
}
