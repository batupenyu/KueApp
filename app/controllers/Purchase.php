<?php
class Purchase extends Controller {
    private $model;
    private $ingredientModel;

    public function __construct() {
        parent::__construct();
        $this->requireAuth();
        $this->model = new PurchaseModel();
        $this->ingredientModel = new IngredientModel();
    }

    public function index() {
        $purchases = $this->model->getWithSupplier();
        $this->render('purchases/index', ['purchases' => $purchases]);
    }

    public function add() {
        $suppliers = $this->pdo->query("SELECT id, name FROM suppliers ORDER BY name")->fetchAll();
        $ingredients = $this->ingredientModel->all();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $poNumber = $this->generateCode('PO', 'purchase_orders', 'po_number');
            $supplierId = $_POST['supplier_id'];
            $orderDate = $_POST['order_date'];
            $expectedDate = !empty($_POST['expected_date']) ? $_POST['expected_date'] : null;
            $notes = sanitize($_POST['notes']);

            $this->pdo->beginTransaction();

            try {
                // Calculate total
                $total = 0;
                foreach ($_POST['ingredient_id'] as $index => $ingId) {
                    $qty = str_replace(',', '', $_POST['quantity'][$index]);
                    $price = str_replace(',', '', $_POST['unit_price'][$index]);
                    $total += $qty * $price;
                }

                $stmt = $this->pdo->prepare("
                    INSERT INTO purchase_orders
                    (po_number, supplier_id, order_date, expected_date, status, total_amount, notes, created_by)
                    VALUES (?, ?, ?, ?, 'pending', ?, ?, ?)
                ");
                $stmt->execute([$poNumber, $supplierId, $orderDate, $expectedDate, $total, $notes, $_SESSION['user_id']]);
                $poId = $this->pdo->lastInsertId();

                // Insert items
                foreach ($_POST['ingredient_id'] as $index => $ingId) {
                    $qty = str_replace(',', '', $_POST['quantity'][$index]);
                    $price = str_replace(',', '', $_POST['unit_price'][$index]);
                    $lineTotal = $qty * $price;

                    $this->pdo->prepare("
                        INSERT INTO po_items (po_id, ingredient_id, quantity, unit_price, total_price)
                        VALUES (?, ?, ?, ?, ?)
                    ")->execute([$poId, $ingId, $qty, $price, $lineTotal]);
                }

                $this->pdo->commit();
                $this->logActivity('add', 'purchase_order', $poId, "Created PO: $poNumber");
                $_SESSION['success'] = 'Purchase Order berhasil dibuat!';
                redirect(BASE_URL . 'purchases');
            } catch (Exception $e) {
                $this->pdo->rollback();
                $_SESSION['error'] = $e->getMessage();
            }
        }

        $this->render('purchases/form', [
            'suppliers' => $suppliers,
            'ingredients' => $ingredients,
            'po' => null
        ]);
    }

    public function view($id) {
        $po = $this->model->find($id);
        if (!$po) {
            $_SESSION['error'] = 'PO tidak ditemukan!';
            redirect(BASE_URL . 'purchases');
        }

        $supplier = $this->pdo->query("SELECT * FROM suppliers WHERE id = {$po['supplier_id']}")->fetch();
        $itemsStmt = $this->model->getItems($id);
        $itemsStmt->execute([$id]);

        $this->render('purchases/view', [
            'po' => $po,
            'supplier' => $supplier,
            'items' => $itemsStmt->fetchAll()
        ]);
    }

    public function receive($id) {
        $po = $this->model->find($id);
        if (!$po || $po['status'] === 'received') {
            $_SESSION['error'] = 'PO tidak valid atau sudah diterima!';
            redirect(BASE_URL . 'purchases');
        }

        $itemsStmt = $this->model->getItems($id);
        $itemsStmt->execute([$id]);
        $items = $itemsStmt->fetchAll();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->pdo->beginTransaction();

            try {
                foreach ($items as $item) {
                    $receivedQty = str_replace(',', '', $_POST['received_qty'][$item['id']]);

                    // Update ingredient stock
                    $this->pdo->prepare("
                        INSERT INTO stock_in (reference_type, reference_id, ingredient_id, quantity, unit_cost, created_by)
                        VALUES ('purchase', ?, ?, ?, ?, ?)
                    ")->execute([
                        $id,
                        $item['ingredient_id'],
                        $receivedQty,
                        $item['unit_price'],
                        $_SESSION['user_id']
                    ]);

                    // Update current stock
                    $this->pdo->exec("
                        UPDATE ingredients
                        SET current_stock = current_stock + {$receivedQty}
                        WHERE id = {$item['ingredient_id']}
                    ");
                }

                // Update PO status
                $this->model->update($id, ['status' => 'received']);

                $this->pdo->commit();
                $this->logActivity('receive', 'purchase_order', $id, "Received PO: {$po['po_number']}");
                $_SESSION['success'] = 'Barang berhasil diterima!';
            } catch (Exception $e) {
                $this->pdo->rollback();
                $_SESSION['error'] = $e->getMessage();
            }

            redirect(BASE_URL . 'purchase/view/' . $id);
        }

        $this->render('purchases/receive', [
            'po' => $po,
            'items' => $items
        ]);
    }
}
