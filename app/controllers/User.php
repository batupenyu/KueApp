<?php
class User extends Controller {
    private $model;

    public function __construct() {
        parent::__construct();
        $this->requireAuth();
        $this->model = new UserModel();

        // Only admin can access
        if (!$this->hasPermission('admin')) {
            $_SESSION['error'] = 'Akses ditolak!';
            redirect(BASE_URL . 'dashboard');
        }
    }

    public function index() {
        $users = $this->pdo->query("SELECT * FROM users ORDER BY role, username")->fetchAll();
        $this->render('users/index', ['users' => $users]);
    }

    public function add() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'username' => sanitize($_POST['username']),
                'password' => $_POST['password'],
                'full_name' => sanitize($_POST['full_name']),
                'email' => sanitize($_POST['email']),
                'phone' => sanitize($_POST['phone']),
                'role' => $_POST['role']
            ];

            // Validate password confirmation
            if ($data['password'] !== $_POST['confirm_password']) {
                $_SESSION['error'] = 'Password dan konfirmasi tidak cocok!';
                $this->render('users/form', ['user' => null]);
                return;
            }

            if (strlen($data['password']) < 6) {
                $_SESSION['error'] = 'Password minimal 6 karakter!';
                $this->render('users/form', ['user' => null]);
                return;
            }

            // Check if username exists
            $existing = $this->model->findBy('username', $data['username']);
            if ($existing) {
                $_SESSION['error'] = 'Username sudah digunakan!';
                $this->render('users/form', ['user' => null]);
                return;
            }

            $userId = $this->model->create($data);
            $this->logActivity('add', 'user', $userId, "Added user: {$data['username']}");
            $_SESSION['success'] = 'Pengguna berhasil ditambahkan!';
            redirect(BASE_URL . 'users');
        }

        $this->render('users/form', ['user' => null]);
    }

    public function edit($id) {
        // Prevent editing self or admin
        if ($id == $_SESSION['user_id']) {
            $_SESSION['error'] = 'Anda tidak dapat mengedit akun sendiri!';
            redirect(BASE_URL . 'users');
        }

        $user = $this->model->find($id);
        if (!$user) {
            $_SESSION['error'] = 'Pengguna tidak ditemukan!';
            redirect(BASE_URL . 'users');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'full_name' => sanitize($_POST['full_name']),
                'email' => sanitize($_POST['email']),
                'phone' => sanitize($_POST['phone']),
                'role' => $_POST['role']
            ];

            if (!empty($_POST['password'])) {
                if ($_POST['password'] !== $_POST['confirm_password']) {
                    $_SESSION['error'] = 'Password dan konfirmasi tidak cocok!';
                    redirect(BASE_URL . 'user/edit/' . $id);
                }
                $data['password'] = password_hash($_POST['password'], PASSWORD_DEFAULT);
            }

            $this->model->update($id, $data);
            $this->logActivity('edit', 'user', $id, "Updated user: {$user['username']}");
            $_SESSION['success'] = 'Pengguna berhasil diperbarui!';
            redirect(BASE_URL . 'users');
        }

        $this->render('users/form', ['user' => $user]);
    }
}
