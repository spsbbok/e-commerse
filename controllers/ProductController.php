<?php
require_once __DIR__ . '/../models/Product.php';

class ProductController {
    private $db;
    private $productModel;

    public function __construct() {
        $database = new Database();
        $this->db = $database->connect();
        $this->productModel = new Product($this->db);
    }

    // Display all products
    public function index() {
        $search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
        $category = isset($_GET['category']) ? sanitize($_GET['category']) : '';

        if (!empty($search)) {
            $products = $this->productModel->search($search, $category);
        } elseif (!empty($category)) {
            $products = $this->productModel->getByCategory($category);
        } else {
            $products = $this->productModel->getAll();
        }

        $categories = $this->productModel->getCategories();

        require_once __DIR__ . '/../public/views/products/index.php';
    }

    // Display product detail
    public function detail() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        
        if ($id === 0) {
            redirect('products');
        }

        $product = $this->productModel->getById($id);

        if (!$product) {
            redirect('products');
        }

        require_once __DIR__ . '/../public/views/products/detail.php';
    }

    // Display seller's products
    public function myProducts() {
        requireSeller();

        $products = $this->productModel->getBySeller($_SESSION['user_id']);

        require_once __DIR__ . '/../public/views/products/my-products.php';
    }

    // Create new product
    public function create() {
        requireSeller();

        $error = '';
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = sanitize($_POST['name']);
            $description = sanitize($_POST['description']);
            $price = sanitize($_POST['price']);
            $stock = sanitize($_POST['stock']);
            $category = sanitize($_POST['category']);

            // Validation
            if (empty($name) || empty($price) || empty($stock)) {
                $error = 'Nama, harga, dan stok wajib diisi';
            } elseif (!is_numeric($price) || $price <= 0) {
                $error = 'Harga harus berupa angka positif';
            } elseif (!is_numeric($stock) || $stock < 0) {
                $error = 'Stok harus berupa angka positif atau 0';
            } else {
                // Handle image upload
                $image = 'default-product.jpg';
                
                if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
                    $uploadResult = $this->uploadImage($_FILES['image']);
                    
                    if ($uploadResult['success']) {
                        $image = $uploadResult['filename'];
                    } else {
                        $error = $uploadResult['error'];
                    }
                }

                if (empty($error)) {
                    $data = [
                        'seller_id' => $_SESSION['user_id'],
                        'name' => $name,
                        'description' => $description,
                        'price' => $price,
                        'stock' => $stock,
                        'category' => $category,
                        'image' => $image
                    ];

                    if ($this->productModel->create($data)) {
                        $success = 'Produk berhasil ditambahkan!';
                    } else {
                        $error = 'Gagal menambahkan produk';
                    }
                }
            }
        }

        require_once __DIR__ . '/../public/views/products/create.php';
    }

    // Edit product
    public function edit() {
        requireSeller();

        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        
        if ($id === 0) {
            redirect('my-products');
        }

        $product = $this->productModel->getById($id);

        if (!$product || $product['seller_id'] != $_SESSION['user_id']) {
            redirect('my-products');
        }

        $error = '';
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = sanitize($_POST['name']);
            $description = sanitize($_POST['description']);
            $price = sanitize($_POST['price']);
            $stock = sanitize($_POST['stock']);
            $category = sanitize($_POST['category']);

            // Validation
            if (empty($name) || empty($price) || empty($stock)) {
                $error = 'Nama, harga, dan stok wajib diisi';
            } elseif (!is_numeric($price) || $price <= 0) {
                $error = 'Harga harus berupa angka positif';
            } elseif (!is_numeric($stock) || $stock < 0) {
                $error = 'Stok harus berupa angka positif atau 0';
            } else {
                $data = [
                    'name' => $name,
                    'description' => $description,
                    'price' => $price,
                    'stock' => $stock,
                    'category' => $category,
                    'image' => $product['image']
                ];

                // Handle image upload
                if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
                    $uploadResult = $this->uploadImage($_FILES['image']);
                    
                    if ($uploadResult['success']) {
                        // Delete old image if not default
                        if ($product['image'] !== 'default-product.jpg') {
                            @unlink(UPLOAD_DIR . $product['image']);
                        }
                        $data['image'] = $uploadResult['filename'];
                    } else {
                        $error = $uploadResult['error'];
                    }
                }

                if (empty($error)) {
                    if ($this->productModel->update($id, $data)) {
                        $success = 'Produk berhasil diupdate!';
                        $product = $this->productModel->getById($id);
                    } else {
                        $error = 'Gagal mengupdate produk';
                    }
                }
            }
        }

        require_once __DIR__ . '/../public/views/products/edit.php';
    }

    // Delete product
    public function delete() {
        requireSeller();

        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        
        if ($id === 0) {
            redirect('my-products');
        }

        $product = $this->productModel->getById($id);

        if (!$product || $product['seller_id'] != $_SESSION['user_id']) {
            redirect('my-products');
        }

        // Delete image if not default
        if ($product['image'] !== 'default-product.jpg') {
            @unlink(UPLOAD_DIR . $product['image']);
        }

        if ($this->productModel->delete($id)) {
            redirect('my-products');
        } else {
            redirect('my-products');
        }
    }

    // Upload image helper
    private function uploadImage($file) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $file['name'];
        $fileTmp = $file['tmp_name'];
        $fileSize = $file['size'];
        $fileExt = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        if (!in_array($fileExt, $allowed)) {
            return ['success' => false, 'error' => 'Format file tidak didukung. Gunakan JPG, PNG, atau GIF'];
        }

        if ($fileSize > 5000000) { // 5MB
            return ['success' => false, 'error' => 'Ukuran file terlalu besar. Maksimal 5MB'];
        }

        // Create upload directory if not exists
        if (!file_exists(UPLOAD_DIR)) {
            mkdir(UPLOAD_DIR, 0777, true);
        }

        $newFilename = uniqid() . '.' . $fileExt;
        $destination = UPLOAD_DIR . $newFilename;

        if (move_uploaded_file($fileTmp, $destination)) {
            return ['success' => true, 'filename' => $newFilename];
        }

        return ['success' => false, 'error' => 'Gagal mengupload file'];
    }
}
?>
