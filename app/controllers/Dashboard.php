<?php
class Dashboard extends Controller {
    public function __construct() {
        parent::__construct();
        $this->requireAuth();
    }

    public function index() {
        // Today's summary
        $today = date('Y-m-d');

        // Total products
        $totalProducts = $this->pdo->query("SELECT COUNT(*) FROM products WHERE is_active = 1")->fetchColumn();

        // Total customers
        $totalCustomers = $this->pdo->query("SELECT COUNT(*) FROM customers")->fetchColumn();

        // Low stock items
        $lowStock = $this->pdo->query("
            SELECT COUNT(*) FROM ingredients
            WHERE current_stock <= min_stock AND min_stock > 0
        ")->fetchColumn();

        // Today's orders
        $stmt = $this->pdo->prepare("
            SELECT COUNT(*) as count, SUM(grand_total) as total
            FROM sales_orders
            WHERE order_date = ?
        ");
        $stmt->execute([$today]);
        $todaySales = $stmt->fetch();

        // Recent sales
        $recentSales = $this->pdo->query("
            SELECT so.*, c.name as customer_name
            FROM sales_orders so
            JOIN customers c ON so.customer_id = c.id
            ORDER BY so.created_at DESC LIMIT 5
        ")->fetchAll();

        // Low stock alerts
        $lowStockItems = $this->pdo->query("
            SELECT i.*, s.name as supplier_name
            FROM ingredients i
            LEFT JOIN suppliers s ON i.supplier_id = s.id
            WHERE i.current_stock <= i.min_stock AND i.min_stock > 0
            ORDER BY i.current_stock ASC LIMIT 5
        ")->fetchAll();

        $this->render('dashboard/index', [
            'totalProducts' => $totalProducts,
            'totalCustomers' => $totalCustomers,
            'lowStock' => $lowStock,
            'todayOrders' => $todaySales['count'] ?? 0,
            'todaySales' => $todaySales['total'] ?? 0,
            'recentSales' => $recentSales,
            'lowStockItems' => $lowStockItems
        ]);
    }
}
