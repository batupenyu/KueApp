<?php
require_once 'app/Model.php';

class UserModel extends Model {
    public function __construct() {
        parent::__construct();
        $this->table = 'users';
    }

    public function create($data) {
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        return $this->insert($data);
    }

    public function verifyLogin($username, $password) {
        $user = $this->findBy('username', $username);
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }
}

class CustomerModel extends Model {
    public function __construct() {
        parent::__construct();
        $this->table = 'customers';
    }

    public function search($keyword) {
        $stmt = $this->pdo->prepare("
            SELECT * FROM customers
            WHERE name LIKE ? OR phone LIKE ? OR customer_code LIKE ?
            ORDER BY name ASC
        ");
        $stmt->execute(["%$keyword%", "%$keyword%", "%$keyword%"]);
        return $stmt->fetchAll();
    }
}

class ProductModel extends Model {
    public function __construct() {
        parent::__construct();
        $this->table = 'products';
    }

    public function getWithCategory() {
        return $this->pdo->query("
            SELECT p.*, c.name as category_name
            FROM products p
            LEFT JOIN categories c ON p.category_id = c.id
            ORDER BY p.name ASC
        ")->fetchAll();
    }

    public function getActive() {
        return $this->pdo->query("
            SELECT * FROM products WHERE is_active = 1 ORDER BY name ASC
        ")->fetchAll();
    }

    public function getBOM($productId) {
        return $this->pdo->prepare("
            SELECT b.*, i.name as ingredient_name, i.unit
            FROM bom b
            JOIN ingredients i ON b.ingredient_id = i.id
            WHERE b.product_id = ?
        ");
    }
}

class CategoryModel extends Model {
    public function __construct() {
        parent::__construct();
        $this->table = 'categories';
    }
}

class IngredientModel extends Model {
    public function __construct() {
        parent::__construct();
        $this->table = 'ingredients';
    }

    public function getLowStock() {
        return $this->pdo->query("
            SELECT * FROM ingredients
            WHERE current_stock <= min_stock AND min_stock > 0
        ")->fetchAll();
    }

    public function getWithSupplier() {
        return $this->pdo->query("
            SELECT i.*, s.name as supplier_name
            FROM ingredients i
            LEFT JOIN suppliers s ON i.supplier_id = s.id
            ORDER BY i.name ASC
        ")->fetchAll();
    }
}

class SupplierModel extends Model {
    public function __construct() {
        parent::__construct();
        $this->table = 'suppliers';
    }
}

class PurchaseModel extends Model {
    public function __construct() {
        parent::__construct();
        $this->table = 'purchase_orders';
    }

    public function getWithSupplier() {
        return $this->pdo->query("
            SELECT po.*, s.name as supplier_name, s.phone as supplier_phone
            FROM purchase_orders po
            JOIN suppliers s ON po.supplier_id = s.id
            ORDER BY po.order_date DESC
        ")->fetchAll();
    }

    public function getItems($poId) {
        return $this->pdo->prepare("
            SELECT pi.*, i.name as ingredient_name, i.unit
            FROM po_items pi
            JOIN ingredients i ON pi.ingredient_id = i.id
            WHERE pi.po_id = ?
        ");
    }
}

class SaleModel extends Model {
    public function __construct() {
        parent::__construct();
        $this->table = 'sales_orders';
    }

    public function getWithCustomer() {
        return $this->pdo->query("
            SELECT so.*, c.name as customer_name, c.phone as customer_phone
            FROM sales_orders so
            JOIN customers c ON so.customer_id = c.id
            ORDER BY so.order_date DESC
        ")->fetchAll();
    }

    public function getItems($soId) {
        return $this->pdo->prepare("
            SELECT si.*, p.name as product_name
            FROM so_items si
            JOIN products p ON si.product_id = p.id
            WHERE si.so_id = ?
        ");
    }
}

class InvoiceModel extends Model {
    public function __construct() {
        parent::__construct();
        $this->table = 'invoices';
    }

    public function getWithCustomer() {
        return $this->pdo->query("
            SELECT i.*, c.name as customer_name
            FROM invoices i
            JOIN customers c ON i.customer_id = c.id
            ORDER BY i.invoice_date DESC
        ")->fetchAll();
    }
}

class PaymentModel extends Model {
    public function __construct() {
        parent::__construct();
        $this->table = 'payments';
    }
}

class ProductionModel extends Model {
    public function __construct() {
        parent::__construct();
        $this->table = 'productions';
    }
}
