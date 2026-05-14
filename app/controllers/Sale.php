<?php
class Sale extends Controller {
    private $saleModel;
    private $productModel;
    private $customerModel;

    public function __construct() {
        parent::__construct();
        $this->requireAuth();
        $this->saleModel = new SaleModel();
        $this->productModel = new ProductModel();
        $this->customerModel = new CustomerModel();
    }

    public function index() {
        $sales = $this->saleModel->getWithCustomer();
        $this->render('sales/index', ['sales' => $sales]);
    }

    public function add() {
        $customers = $this->customerModel->all();
        $products = $this->productModel->getActive();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->pdo->beginTransaction();

            try {
                $soNumber = $this->generateCode('SO', 'sales_orders', 'order_number');
                $customerId = $_POST['customer_id'];
                $orderDate = $_POST['order_date'];
                $deliveryDate = !empty($_POST['delivery_date']) ? $_POST['delivery_date'] : null;
                $notes = sanitize($_POST['notes']);
                $discount = str_replace(',', '', $_POST['discount']);
                $tax = str_replace(',', '', $_POST['tax']);

                // Calculate subtotal
                $subtotal = 0;
                $items = [];
                foreach ($_POST['product_id'] as $index => $productId) {
                    $quantity = $_POST['quantity'][$index];
                    $price = str_replace(',', '', $_POST['price'][$index]);
                    $total = $quantity * $price;
                    $subtotal += $total;
                    $items[] = [
                        'product_id' => $productId,
                        'quantity' => $quantity,
                        'unit_price' => $price,
                        'total_price' => $total
                    ];
                }

                $grandTotal = $subtotal + str_replace(',', '', $_POST['tax']) - str_replace(',', '', $_POST['discount']);

                // Create sales order
                $stmt = $this->pdo->prepare("
                    INSERT INTO sales_orders
                    (order_number, customer_id, order_date, delivery_date, status, payment_status, total_amount, discount, tax, grand_total, notes, created_by)
                    VALUES (?, ?, ?, ?, 'pending', 'unpaid', ?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([
                    $soNumber, $customerId, $orderDate, $deliveryDate,
                    $subtotal, $discount, $tax, $grandTotal, $notes,
                    $_SESSION['user_id']
                ]);

                $soId = $this->pdo->lastInsertId();

                // Insert order items and check stock
                foreach ($items as $item) {
                    // Get product BOM to check ingredient availability
                    $bomItems = $this->pdo->prepare("
                        SELECT ingredient_id, quantity
                        FROM bom WHERE product_id = ?
                    ");
                    $bomItems->execute([$item['product_id']]);
                    $bomList = $bomItems->fetchAll();

                    foreach ($bomList as $bom) {
                        $required = $bom['quantity'] * $item['quantity'];
                        $ingredient = $this->pdo->query("SELECT current_stock FROM ingredients WHERE id = {$bom['ingredient_id']}")->fetch();

                        if ($ingredient['current_stock'] < $required) {
                            throw new Exception("Stok {$bom['ingredient_name']} tidak mencukupi!");
                        }
                    }

                    $this->pdo->prepare("
                        INSERT INTO so_items (so_id, product_id, quantity, unit_price, total_price)
                        VALUES (?, ?, ?, ?, ?)
                    ")->execute([
                        $soId,
                        $item['product_id'],
                        $item['quantity'],
                        $item['unit_price'],
                        $item['total_price']
                    ]);
                }

                $this->logActivity('add', 'sales_order', $soId, "Created sales order: $soNumber");
                $this->pdo->commit();

                $_SESSION['success'] = 'Pesanan penjualan berhasil dibuat!';
                redirect(BASE_URL . 'sale/view/' . $soId);
            } catch (Exception $e) {
                $this->pdo->rollback();
                $_SESSION['error'] = $e->getMessage();
            }
        }

        $this->render('sales/form', [
            'customers' => $customers,
            'products' => $products
        ]);
    }

    public function view($id) {
        $sale = $this->saleModel->find($id);
        if (!$sale) {
            $_SESSION['error'] = 'Pesanan tidak ditemukan!';
            redirect(BASE_URL . 'sales');
        }

        $customer = $this->customerModel->find($sale['customer_id']);
        $items = $this->saleModel->getItems($id);
        $items->execute([$id]);

        $this->render('sales/view', [
            'sale' => $sale,
            'customer' => $customer,
            'items' => $items->fetchAll()
        ]);
    }

    public function complete($id) {
        $sale = $this->saleModel->find($id);
        if ($sale && $sale['status'] === 'pending') {
            $this->pdo->beginTransaction();
            try {
                // Deduct ingredients from stock
                $items = $this->pdo->prepare("SELECT product_id, quantity FROM so_items WHERE so_id = ?");
                $items->execute([$id]);
                $orderItems = $items->fetchAll();

                foreach ($orderItems as $item) {
                    // Get BOM for product
                    $bom = $this->pdo->prepare("
                        SELECT ingredient_id, quantity
                        FROM bom WHERE product_id = ?
                    ");
                    $bom->execute([$item['product_id']]);
                    $bomItems = $bom->fetchAll();

                    foreach ($bomItems as $bomItem) {
                        // Reduce stock
                        $this->pdo->exec("
                            UPDATE ingredients
                            SET current_stock = current_stock - ({$bomItem['quantity']} * {$item['quantity']})
                            WHERE id = {$bomItem['ingredient_id']}
                        ");

                        // Record stock out
                        $this->pdo->prepare("
                            INSERT INTO stock_out (reference_type, reference_id, ingredient_id, quantity, notes, created_by)
                            VALUES ('production', ?, ?, ?, ?, ?)
                        ")->execute([
                            $id,
                            $bomItem['ingredient_id'],
                            $bomItem['quantity'] * $item['quantity'],
                            "Sales Order #{$sale['order_number']}",
                            $_SESSION['user_id']
                        ]);
                    }
                }

                // Update sale status
                $this->saleModel->update($id, ['status' => 'completed']);

                // Auto-generate invoice if not exists
                $existingInvoice = $this->pdo->query("SELECT id FROM invoices WHERE so_id = $id")->fetch();
                if (!$existingInvoice) {
                    $invoiceNumber = $this->generateCode('INV', 'invoices', 'invoice_number');
                    $dueDate = date('Y-m-d', strtotime('+7 days', strtotime($sale['order_date'])));

                    $this->pdo->prepare("
                        INSERT INTO invoices
                        (invoice_number, so_id, customer_id, invoice_date, due_date, status, subtotal, tax, discount, total, created_at)
                        VALUES (?, ?, ?, ?, ?, 'draft', ?, ?, ?, ?, NOW())
                    ")->execute([
                        $invoiceNumber, $id, $sale['customer_id'], $sale['order_date'],
                        $dueDate,
                        $sale['total_amount'], $sale['tax'], $sale['discount'],
                        $sale['grand_total']
                    ]);
                }

                $this->pdo->commit();
                $this->logActivity('complete', 'sales_order', $id, "Completed order: {$sale['order_number']}");
                $_SESSION['success'] = 'Pesanan berhasil diselesaikan!';
            } catch (Exception $e) {
                $this->pdo->rollback();
                $_SESSION['error'] = 'Gagal menyelesaikan pesanan: ' . $e->getMessage();
            }
        }
        redirect(BASE_URL . 'sale/view/' . $id);
    }
}
