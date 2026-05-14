<?php
class Auth extends Controller {
    private $userModel;

    public function __construct() {
        parent::__construct();
        $this->userModel = new UserModel();
    }

    public function login() {
        // If already logged in, redirect to dashboard
        if ($this->isLoggedIn()) {
            redirect(BASE_URL . 'dashboard');
        }

        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = sanitize($_POST['username']);
            $password = sanitize($_POST['password']);

            $user = $this->userModel->verifyLogin($username, $password);

            if ($user) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['role'] = $user['role'];

                $this->logActivity('login', 'auth', $user['id'], "User logged in");

                redirect(BASE_URL . 'dashboard');
            } else {
                $error = 'Username atau password salah!';
            }
        }

        $this->render('auth/login', ['error' => $error]);
    }

    public function logout() {
        if (isset($_SESSION['user_id'])) {
            $this->logActivity('logout', 'auth', $_SESSION['user_id'], "User logged out");
        }
        session_destroy();
        redirect(BASE_URL . 'login');
    }

    public function profile() {
        $this->requireAuth();

        $message = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'full_name' => sanitize($_POST['full_name']),
                'email' => sanitize($_POST['email']),
                'phone' => sanitize($_POST['phone']),
            ];

            if (!empty($_POST['new_password'])) {
                if ($_POST['new_password'] === $_POST['confirm_password']) {
                    $data['password'] = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
                } else {
                    $message = 'Password baru dan konfirmasi tidak cocok!';
                }
            }

            if (empty($message)) {
                if (isset($data['password'])) {
                    $this->userModel->update($this->user['id'], $data);
                } else {
                    unset($data['password']);
                    $this->userModel->update($this->user['id'], $data);
                }
                $message = 'Profil berhasil diperbarui!';
            }
        }

        $this->render('auth/profile', [
            'user' => $this->user,
            'message' => $message
        ]);
    }
}
