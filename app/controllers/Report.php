<?php
class Report extends Controller {
    public function __construct() {
        parent::__construct();
        $this->requireAuth();
    }

    public function sales() {
        $startDate = $_GET['start_date'] ?? date('Y-m-01');
        $endDate = $_GET['end_date'] ?? date('Y-m-t');

        $salesData = $this->pdo->prepare("
            SELECT DATE(so.order_date) as date,
                   COUNT(*) as orders,
                   SUM(so.grand_total) as revenue,
                   SUM(soi.quantity) as items
            FROM sales_orders so
            LEFT JOIN so_items soi ON so.id = soi.so_id
            WHERE so.order_date BETWEEN ? AND ?
              AND so.status = 'completed'
            GROUP BY DATE(so.order_date)
            ORDER BY date ASC
        ");
        $salesData->execute([$startDate, $endDate]);

        $this->render('reports/sales', [
            'salesData' => $salesData->fetchAll(),
            'startDate' => $startDate,
            'endDate' => $endDate
        ]);
    }

    public function inventory() {
        $inventory = $this->pdo->query("
            SELECT i.*, s.name as supplier_name,
                   CASE WHEN i.current_stock <= i.min_stock AND i.min_stock > 0 THEN 'LOW' ELSE 'OK' END as status
            FROM ingredients i
            LEFT JOIN suppliers s ON i.supplier_id = s.id
            ORDER BY i.name ASC
        ")->fetchAll();

        $this->render('reports/inventory', ['inventory' => $inventory]);
    }

    public function financial() {
        $month = $_GET['month'] ?? date('m');
        $year = $_GET['year'] ?? date('Y');

        // Revenue
        $revenue = $this->pdo->prepare("
            SELECT COALESCE(SUM(grand_total), 0) as total
            FROM sales_orders
            WHERE MONTH(order_date) = ? AND YEAR(order_date) = ?
              AND status = 'completed'
        ");
        $revenue->execute([$month, $year]);
        $totalRevenue = $revenue->fetch()['total'];

        // Costs (ingredients used in production)
        $cost = $this->pdo->prepare("
            SELECT COALESCE(SUM(soi.quantity * b.quantity * i.cost_per_unit), 0) as total
            FROM sales_orders so
            JOIN so_items soi ON so.id = soi.so_id
            JOIN bom b ON soi.product_id = b.product_id
            JOIN ingredients i ON b.ingredient_id = i.id
            WHERE MONTH(so.order_date) = ? AND YEAR(so.order_date) = ?
              AND so.status = 'completed'
        ");
        $cost->execute([$month, $year]);
        $totalCost = $cost->fetch()['total'];

        // Top products
        $topProducts = $this->pdo->prepare("
            SELECT p.name, p.product_code, SUM(soi.quantity) as total_sold,
                   SUM(soi.total_price) as total_revenue
            FROM so_items soi
            JOIN products p ON soi.product_id = p.id
            JOIN sales_orders so ON soi.so_id = so.id
            WHERE MONTH(so.order_date) = ? AND YEAR(so.order_date) = ?
              AND so.status = 'completed'
            GROUP BY p.id
            ORDER BY total_sold DESC
            LIMIT 10
        ");
        $topProducts->execute([$month, $year]);

        $this->render('reports/financial', [
            'totalRevenue' => $totalRevenue,
            'totalCost' => $totalCost,
            'profit' => $totalRevenue - $totalCost,
            'topProducts' => $topProducts->fetchAll(),
            'month' => $month,
            'year' => $year
        ]);
    }

    public function production() {
        $startDate = $_GET['start_date'] ?? date('Y-m-01');
        $endDate = $_GET['end_date'] ?? date('Y-m-t');

        $data = $this->pdo->prepare("
            SELECT p.production_date, pr.name as product_name,
                   SUM(p.quantity) as total_quantity, COUNT(*) as batch_count
            FROM productions p
            JOIN products pr ON p.product_id = pr.id
            WHERE p.production_date BETWEEN ? AND ?
            GROUP BY p.production_date, pr.name
            ORDER BY p.production_date DESC, pr.name ASC
        ");
        $data->execute([$startDate, $endDate]);

        $this->render('reports/production', [
            'data' => $data->fetchAll(),
            'startDate' => $startDate,
            'endDate' => $endDate
        ]);
    }
}
