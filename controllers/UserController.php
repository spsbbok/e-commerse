<?php
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Order.php';

class UserController {
    private $db;
    private $userModel;
    private $orderModel;
    
    public function __construct() {
        $database = new Database();
        $this->db = $database->connect();
        $this->userModel = new User($this->db);
        $this->orderModel = new Order($this->db);
    }
    
    public function profile() {
        // Check if user is logged in
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=login');
            exit;
        }
        
        // Handle form submission
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST['action'])) {
                if ($_POST['action'] === 'update_profile') {
                    $this->updateProfile();
                } elseif ($_POST['action'] === 'change_password') {
                    $this->changePassword();
                }
            }
        }
        
        $user = $this->userModel->getById($_SESSION['user_id']);
        
        $orders = $this->orderModel->getByUser($_SESSION['user_id']);
        $orderCount = count($orders);
        
        $totalSpent = (float) $this->orderModel->getTotalSpent($_SESSION['user_id']);
        
        require_once __DIR__ .  '/../public/views/profile/index.php';
    }
    
    private function updateProfile() {
        $full_name = trim($_POST['full_name']);
        $email = trim($_POST['email']);
        $phone = trim($_POST['phone']);
        $address = trim($_POST['address']);
        
        // Validation
        if (empty($full_name) || empty($email)) {
            $_SESSION['error'] = 'Nama dan email harus diisi';
            header('Location: index.php?page=profile');
            exit;
        }
        
        // Check if email already exists (except current user)
        if ($this->userModel->emailExists($email)) {
            $existingUser = $this->userModel->getById($_SESSION['user_id']);
            if ($existingUser['email'] != $email) {
                $_SESSION['error'] = 'Email sudah digunakan';
                header('Location: index.php?page=profile');
                exit;
            }
        }
        
        $updated = $this->userModel->update([
            'id' => $_SESSION['user_id'],
            'full_name' => $full_name,
            'email' => $email,
            'phone' => $phone,
            'address' => $address
        ]);
        
        if ($updated) {
            $_SESSION['success'] = 'Profil berhasil diupdate';
            $_SESSION['full_name'] = $full_name;
        } else {
            $_SESSION['error'] = 'Gagal update profil';
        }
        
        header('Location: index.php?page=profile');
        exit;
    }
    
    public function changePassword() {
        // Check if user is logged in
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=login');
            exit;
        }
        
        // Handle POST request (form submission)
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $currentPassword = $_POST['current_password'];
            $newPassword = $_POST['new_password'];
            $confirmPassword = $_POST['confirm_password'];
            
            // Validation
            if (empty($currentPassword) || empty($newPassword) || empty($confirmPassword)) {
                $_SESSION['error'] = 'Semua field password harus diisi';
                require_once 'views/profile/change-password.php';
                return;
            }
            
            if ($newPassword !== $confirmPassword) {
                $_SESSION['error'] = 'Password baru tidak cocok';
                require_once 'views/profile/change-password.php';
                return;
            }
            
            if (strlen($newPassword) < 6) {
                $_SESSION['error'] = 'Password minimal 6 karakter';
                require_once 'views/profile/change-password.php';
                return;
            }
            
            $user = $this->userModel->getById($_SESSION['user_id']);
            if (!password_verify($currentPassword, $user['password'])) {
                $_SESSION['error'] = 'Password lama salah';
                require_once 'views/profile/change-password.php';
                return;
            }
            
            $updated = $this->userModel->updatePassword([
                'id' => $_SESSION['user_id'],
                'password' => $newPassword
            ]);
            
            if ($updated) {
                $_SESSION['success'] = 'Password berhasil diubah';
                header('Location: index.php?page=profile');
                exit;
            } else {
                $_SESSION['error'] = 'Gagal mengubah password';
                require_once 'views/profile/change-password.php';
                return;
            }
        }
        
        // Show change password form for GET request
        require_once __DIR__ .  '/../public/views/profile/change-password.php';
    }
    
    public function editProfile() {
        // pastikan user login
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=login');
            exit;
        }

        // jika submit form, gunakan updateProfile() yang sudah ada
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->updateProfile();
            return; // updateProfile sudah melakukan redirect
        }

        // siapkan data untuk view
        $user = $this->userModel->getById($_SESSION['user_id']);

        // mapping pesan error session (jika ada) ke variabel $error yang dipakai view
        $error = '';
        if (!empty($_SESSION['error'])) {
            $error = $_SESSION['error'];
            unset($_SESSION['error']);
        }

        require_once __DIR__ . '/../public/views/profile/edit.php';
    }
}
?>
