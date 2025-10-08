<?php
require_once __DIR__ .'/../models/Product.php';

class HomeController {
    private $db;
    private $productModel;

    public function __construct() {
        $database = new Database();
        $this->db = $database->connect();
        $this->productModel = new Product($this->db);
    }

    public function index() {
        // Get featured products (latest 8 products)
        $featuredProducts = $this->productModel->getAll(8);
        
        require_once __DIR__ .'/../public/views/home/index.php';
    }
}
?>
