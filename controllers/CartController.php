<?php
require_once __DIR__ . '/../models/Cart.php';
require_once __DIR__ . '/../models/Product.php';

class CartController {
    private $db;
    private $cartModel;
    private $productModel;

    public function __construct() {
        $database = new Database();
        $this->db = $database->connect();
        $this->cartModel = new Cart($this->db);
        $this->productModel = new Product($this->db);
    }

    // Display cart
    public function index() {
        requireLogin();

        $cartItems = $this->cartModel->getByUser($_SESSION['user_id']);
        $total = $this->cartModel->getTotal($_SESSION['user_id']);

        require_once __DIR__ .'/../public/views/cart/index.php';
    }

    // Add to cart
    public function add() {
        requireLogin();

        $product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 
                     (isset($_GET['id']) ? (int)$_GET['id'] : 0);
        $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;

        if ($product_id === 0) {
            redirect('products');
        }

        // Check if product exists
        $product = $this->productModel->getById($product_id);

        if (!$product) {
            redirect('products');
        }

        // Check if user is trying to buy their own product
        if ($product['seller_id'] == $_SESSION['user_id']) {
            $_SESSION['error'] = 'Anda tidak bisa membeli produk sendiri';
            redirect('product-detail&id=' . $product_id);
        }

        // Check stock
        if ($product['stock'] < $quantity) {
            $_SESSION['error'] = 'Stok tidak mencukupi';
            redirect('product-detail&id=' . $product_id);
        }

        // Add to cart
        if ($this->cartModel->add($_SESSION['user_id'], $product_id, $quantity)) {
            $_SESSION['success'] = 'Produk berhasil ditambahkan ke keranjang';
        } else {
            $_SESSION['error'] = 'Gagal menambahkan produk ke keranjang';
        }

        redirect('cart');
    }

    // Update cart
    public function update() {
        requireLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('cart');
        }

        $product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
        $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 0;

        if ($product_id === 0) {
            redirect('cart');
        }

        // Check product stock
        $product = $this->productModel->getById($product_id);
        
        if ($product && $quantity > $product['stock']) {
            $_SESSION['error'] = 'Stok tidak mencukupi. Stok tersedia: ' . $product['stock'];
            redirect('cart');
        }

        if ($this->cartModel->updateQuantity($_SESSION['user_id'], $product_id, $quantity)) {
            $_SESSION['success'] = 'Keranjang berhasil diupdate';
        } else {
            $_SESSION['error'] = 'Gagal mengupdate keranjang';
        }

        redirect('cart');
    }

    
    public function remove() {
        requireLogin();

        $product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

        if ($product_id === 0) {
            redirect('cart');
        }

        if ($this->cartModel->remove($_SESSION['user_id'], $product_id)) {
            $_SESSION['success'] = 'Produk berhasil dihapus dari keranjang';
        } else {
            $_SESSION['error'] = 'Gagal menghapus produk dari keranjang';
        }

        redirect('cart');
    }
}
?>
