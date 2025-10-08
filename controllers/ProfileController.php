<?php
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Order.php';

class ProfileController {
    private $db;
    private $userModel;
    private $orderModel;

    public function __construct() {
        $database = new Database();
        $this->db = $database->connect();
        $this->userModel = new User($this->db);
        $this->orderModel = new Order($this->db);
    }

    // Display profile
    public function index() {
        requireLogin();

        $user = $this->userModel->getById($_SESSION['user_id']);
        $orderCount = $this->orderModel->getCountByUser($_SESSION['user_id']);
        $totalSpent = $this->orderModel->getTotalSpent($_SESSION['user_id']);

        require_once __DIR__ . 'public/views/profile/index.php';
    }

    // Edit profile
    public function edit() {
        requireLogin();

        $user = $this->userModel->getById($_SESSION['user_id']);
        $error = '';
        $success = false;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $full_name = sanitize($_POST['full_name']);
            $email = sanitize($_POST['email']);
            $phone = sanitize($_POST['phone']);
            $address = sanitize($_POST['address']);

            // Validation
            if (empty($full_name)) {
                $error = 'Nama lengkap harus diisi';
            } elseif (empty($email)) {
                $error = 'Email harus diisi';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Format email tidak valid';
            } else {
                // Check if email already exists (except current user)
                if ($email !== $user['email'] && $this->userModel->emailExists($email)) {
                    $error = 'Email sudah digunakan';
                } else {
                    $data = [
                        'id' => $_SESSION['user_id'],
                        'full_name' => $full_name,
                        'email' => $email,
                        'phone' => $phone,
                        'address' => $address
                    ];

                    if ($this->userModel->update($data)) {
                        $_SESSION['full_name'] = $full_name;
                        $_SESSION['success'] = 'Profil berhasil diupdate';
                        redirect('profile');
                    } else {
                        $error = 'Gagal mengupdate profil';
                    }
                }
            }
        }

        require_once __DIR__ . 'public/views/profile/edit.php';
    }

    // Change password
    public function changePassword() {
        requireLogin();

        $error = '';
        $success = false;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $current_password = $_POST['current_password'];
            $new_password = $_POST['new_password'];
            $confirm_password = $_POST['confirm_password'];

            // Validation
            if (empty($current_password)) {
                $error = 'Password saat ini harus diisi';
            } elseif (empty($new_password)) {
                $error = 'Password baru harus diisi';
            } elseif (strlen($new_password) < 6) {
                $error = 'Password baru minimal 6 karakter';
            } elseif ($new_password !== $confirm_password) {
                $error = 'Konfirmasi password tidak cocok';
            } else {
                // Verify current password
                $user = $this->userModel->getById($_SESSION['user_id']);
                
                if (!password_verify($current_password, $user['password'])) {
                    $error = 'Password saat ini salah';
                } else {
                    $data = [
                        'id' => $_SESSION['user_id'],
                        'password' => password_hash($new_password, PASSWORD_DEFAULT)
                    ];

                    if ($this->userModel->updatePassword($data)) {
                        $_SESSION['success'] = 'Password berhasil diubah';
                        redirect('profile');
                    } else {
                        $error = 'Gagal mengubah password';
                    }
                }
            }
        }

        require_once __DIR__ . 'public/views/profile/change-password.php';
    }
}
?>
