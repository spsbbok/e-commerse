<?php
require_once __DIR__ . '/../models/Order.php';
require_once __DIR__ . '/../models/Cart.php';
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/User.php';

class OrderController {
    private $db;
    private $orderModel;
    private $cartModel;
    private $productModel;
    private $userModel;

    public function __construct() {
        $database = new Database();
        $this->db = $database->connect();
        $this->orderModel = new Order($this->db);
        $this->cartModel = new Cart($this->db);
        $this->productModel = new Product($this->db);
        $this->userModel = new User($this->db);
    }

    // Checkout page
    public function checkout() {
        requireLogin();

        // Get cart items
        $cartItems = $this->cartModel->getByUser($_SESSION['user_id']);

        if (empty($cartItems)) {
            $_SESSION['error'] = 'Keranjang Anda kosong';
            redirect('cart');
        }

        // Validate stock for all items
        foreach ($cartItems as $item) {
            if ($item['quantity'] > $item['stock']) {
                $_SESSION['error'] = 'Stok ' . $item['name'] . ' tidak mencukupi';
                redirect('cart');
            }
        }

        $total = $this->cartModel->getTotal($_SESSION['user_id']);
        $user = $this->userModel->getById($_SESSION['user_id']);

        $error = '';
        $success = false;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $shipping_address = sanitize($_POST['shipping_address']);
            $payment_method = sanitize($_POST['payment_method']);

            if (empty($shipping_address)) {
                $error = 'Alamat pengiriman harus diisi';
            } elseif (empty($payment_method)) {
                $error = 'Metode pembayaran harus dipilih';
            } else {
                // Prepare order data
                $orderData = [
                    'user_id' => $_SESSION['user_id'],
                    'total_amount' => $total,
                    'shipping_address' => $shipping_address,
                    'payment_method' => $payment_method,
                    'status' => 'pending',
                    'items' => []
                ];

                foreach ($cartItems as $item) {
                    $orderData['items'][] = [
                        'product_id' => $item['product_id'],
                        'quantity' => $item['quantity'],
                        'price' => $item['price']
                    ];
                }

                // Create order
                $order_id = $this->orderModel->create($orderData);

                if ($order_id) {
                    // Clear cart
                    $this->cartModel->clear($_SESSION['user_id']);
                    
                    $_SESSION['success'] = 'Pesanan berhasil dibuat!';
                    redirect('order-detail&id=' . $order_id);
                } else {
                    $error = 'Gagal membuat pesanan. Silakan coba lagi.';
                }
            }
        }

        require_once __DIR__ . '/../public/views/orders/checkout.php';
    }

    // Order list
    public function index() {
        requireLogin();

        $orders = $this->orderModel->getByUser($_SESSION['user_id']);

        require_once __DIR__ . '/../public/views/orders/index.php';
    }

    // Order detail
    public function detail() {
        requireLogin();

        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

        if ($id === 0) {
            redirect('orders');
        }

        $order = $this->orderModel->getById($id);

        if (!$order || $order['user_id'] != $_SESSION['user_id']) {
            redirect('orders');
        }

        $orderItems = $this->orderModel->getItems($id);

        require_once __DIR__ . '/../public/views/orders/detail.php';
    }

    public function cancel() {
        requireLogin();

        // Handle both GET and POST requests
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // New modal form submission
            $id = isset($_POST['order_id']) ? (int)$_POST['order_id'] : 0;
            $cancel_reason = isset($_POST['cancel_reason']) ? sanitize($_POST['cancel_reason']) : '';
            $cancel_notes = isset($_POST['cancel_notes']) ? sanitize($_POST['cancel_notes']) : '';
        } else {
            // Old direct link (backward compatibility)
            $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
            $cancel_reason = 'Dibatalkan oleh pengguna';
            $cancel_notes = '';
        }

        if ($id === 0) {
            $_SESSION['error'] = 'Pesanan tidak valid';
            redirect('orders');
        }

        // Verify order belongs to current user
        $order = $this->orderModel->getById($id);

        if (!$order || $order['user_id'] != $_SESSION['user_id']) {
            $_SESSION['error'] = 'Pesanan tidak ditemukan';
            redirect('orders');
        }

        // Check if order can be cancelled
        if ($order['status'] === 'completed') {
            $_SESSION['error'] = 'Pesanan yang sudah selesai tidak dapat dibatalkan';
            redirect('order-detail&id=' . $id);
        }

        if ($order['status'] === 'cancelled') {
            $_SESSION['error'] = 'Pesanan sudah dibatalkan sebelumnya';
            redirect('orders');
        }

        // Delete order (stock will NOT be restored as per requirement)
        if ($this->orderModel->delete($id)) {
            $message = 'Pesanan berhasil dibatalkan';
            if (!empty($cancel_reason)) {
                $message .= ' dengan alasan: ' . $cancel_reason;
            }
            $_SESSION['success'] = $message;
        } else {
            $_SESSION['error'] = 'Gagal membatalkan pesanan. Silakan coba lagi.';
        }

        redirect('orders');
    }
}
?>
