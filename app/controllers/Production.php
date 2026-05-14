<?php
class Production extends Controller {
    private $productModel;
    private $ingredientModel;

    public function __construct() {
        parent::__construct();
        $this->requireAuth();
        $this->productModel = new ProductModel();
        $this->ingredientModel = new IngredientModel();
    }

    public function index() {
        $productions = $this->pdo->query("
            SELECT p.*, pr.name as product_name
            FROM productions p
            JOIN products pr ON p.product_id = pr.id
            ORDER BY p.production_date DESC
            LIMIT 50
        ")->fetchAll();

        $this->render('productions/index', ['productions' => $productions]);
    }

    public function add() {
        $products = $this->productModel->getActive();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $productId = $_POST['product_id'];
            $quantity = str_replace(',', '', $_POST['quantity']);
            $productionDate = $_POST['production_date'];
            $expiryDate = !empty($_POST['expiry_date']) ? $_POST['expiry_date'] : null;
            $notes = sanitize($_POST['notes']);

            $this->pdo->beginTransaction();

            try {
                $productionNumber = $this->generateCode('PRD', 'productions', 'production_number');

                // Get BOM for product
                $bomStmt = $this->pdo->prepare("
                    SELECT ingredient_id, quantity
                    FROM bom WHERE product_id = ?
                ");
                $bomStmt->execute([$productId]);
                $bomItems = $bomStmt->fetchAll();

                if (empty($bomItems)) {
                    throw new Exception('Produk belum memiliki resep (Bill of Materials).');
                }

                // Check stock availability
                foreach ($bomItems as $bom) {
                    $required = $bom['quantity'] * $quantity;
                    $ingredient = $this->ingredientModel->find($bom['ingredient_id']);

                    if ($ingredient['current_stock'] < $required) {
                        throw new Exception("Stok {$ingredient['name']} tidak mencukupi! (Tersedia: {$ingredient['current_stock']} {$ingredient['unit']}, Dibutuhkan: {$required} {$ingredient['unit']})");
                    }
                }

                // Deduct ingredients from stock
                foreach ($bomItems as $bom) {
                    $deductQty = $bom['quantity'] * $quantity;

                    $this->pdo->prepare("
                        INSERT INTO stock_out (reference_type, reference_id, ingredient_id, quantity, notes, created_by)
                        VALUES ('production', LAST_INSERT_ID(), ?, ?, ?, ?)
                    ")->execute([
                        $bom['ingredient_id'],
                        $deductQty,
                        "Production #{$productionNumber}",
                        $_SESSION['user_id']
                    ]);

                    $this->pdo->exec("
                        UPDATE ingredients
                        SET current_stock = current_stock - {$deductQty}
                        WHERE id = {$bom['ingredient_id']}
                    ");
                }

                // Create production record
                $stmt = $this->pdo->prepare("
                    INSERT INTO productions
                    (production_number, product_id, quantity, production_date, expiry_date, notes, created_by)
                    VALUES (?, ?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([
                    $productionNumber, $productId, $quantity, $productionDate,
                    $expiryDate, $notes, $_SESSION['user_id']
                ]);

                $this->pdo->commit();
                $this->logActivity('add', 'production', $this->pdo->lastInsertId(), "Production: $productionNumber");
                $_SESSION['success'] = 'Produksi berhasil dicatat! Saya';
                redirect(BASE_URL . 'productions');
            } catch (Exception $e) {
                $this->pdo->rollback();
                $_SESSION['error'] = $e->getMessage();
            }
        }

        $this->render('productions/form', ['products' => $products]);
    }
}
