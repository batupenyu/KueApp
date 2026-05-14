<?php
// Base Controller class

class Controller {
    protected $pdo;
    protected $user;

    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;

        // Check authentication
        if (isset($_SESSION['user_id'])) {
            $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id = ?");
            $stmt->execute([$_SESSION['user_id']]);
            $this->user = $stmt->fetch();
        }
    }

    protected function isLoggedIn() {
        return isset($this->user);
    }

    protected function requireAuth() {
        if (!$this->isLoggedIn()) {
            redirect(BASE_URL . 'login');
        }
    }

    protected function hasPermission($requiredRole) {
        $roles = ['admin' => 3, 'manager' => 2, 'staff' => 1];
        return $roles[$this->user['role']] >= $roles[$requiredRole];
    }

    protected function render($view, $data = []) {
        extract($data);
        require "views/{$view}.php";
    }

    protected function json($data) {
        header('Content-Type: application/json');
        echo json_encode($data);
        exit();
    }

    protected function logActivity($action, $module, $recordId = null, $details = null) {
        if (isset($_SESSION['user_id'])) {
            $stmt = $this->pdo->prepare("
                INSERT INTO audit_logs (user_id, action, module, record_id, details, ip_address)
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $_SESSION['user_id'],
                $action,
                $module,
                $recordId,
                $details,
                $_SERVER['REMOTE_ADDR'] ?? null
            ]);
        }
    }

    protected function generateCode($prefix, $table, $column) {
        $last = $this->pdo->query("
            SELECT {$column} FROM {$table}
            WHERE {$column} LIKE '{$prefix}%'
            ORDER BY id DESC LIMIT 1
        ")->fetch();

        if ($last) {
            $num = (int)substr($last[$column], strlen($prefix)) + 1;
        } else {
            $num = 1;
        }
        return $prefix . str_pad($num, 5, '0', STR_PAD_LEFT);
    }
}
