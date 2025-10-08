<?php
require_once __DIR__ . '/../models/User.php';

class AuthController {
    private $db;
    private $userModel;

    public function __construct() {
        $database = new Database();
        $this->db = $database->connect();
        $this->userModel = new User($this->db);
    }

    public function login() {
        // If already logged in, redirect to home
        if (isLoggedIn()) {
            redirect('home');
        }

        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = sanitize($_POST['email']);
            $password = $_POST['password'];

            if (empty($email) || empty($password)) {
                $error = 'Email dan password harus diisi';
            } else {
                $user = $this->userModel->login($email, $password);
                
                if ($user) {
                    // Set session
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['full_name'] = $user['full_name'];
                    $_SESSION['role'] = $user['role'];
                    
                    redirect('home');
                } else {
                    $error = 'Email atau password salah';
                }
            }
        }

        require_once __DIR__ . '/../public/views/auth/login.php';
    }

    public function register() {
        // If already logged in, redirect to home
        if (isLoggedIn()) {
            redirect('home');
        }

        $error = '';
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = sanitize($_POST['username']);
            $email = sanitize($_POST['email']);
            $password = $_POST['password'];
            $confirm_password = $_POST['confirm_password'];
            $full_name = sanitize($_POST['full_name']);
            $phone = sanitize($_POST['phone']);
            $address = sanitize($_POST['address']);
            $role = sanitize($_POST['role']);

            // Validation
            if (empty($username) || empty($email) || empty($password) || empty($full_name)) {
                $error = 'Semua field wajib diisi';
            } elseif ($password !== $confirm_password) {
                $error = 'Password tidak cocok';
            } elseif (strlen($password) < 6) {
                $error = 'Password minimal 6 karakter';
            } elseif ($this->userModel->emailExists($email)) {
                $error = 'Email sudah terdaftar';
            } elseif ($this->userModel->usernameExists($username)) {
                $error = 'Username sudah digunakan';
            } else {
                $data = [
                    'username' => $username,
                    'email' => $email,
                    'password' => $password,
                    'full_name' => $full_name,
                    'phone' => $phone,
                    'address' => $address,
                    'role' => $role
                ];

                if ($this->userModel->register($data)) {
                    $success = 'Registrasi berhasil! Silakan login.';
                } else {
                    $error = 'Registrasi gagal. Silakan coba lagi.';
                }
            }
        }

        require_once __DIR__ . '/../public/views/auth/register.php';
    }

    public function logout() {
        session_destroy();
        redirect('login');
    }
}
?>
