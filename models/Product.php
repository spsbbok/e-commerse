<?php
class Product {
    private $conn;
    private $table = 'products';

    public function __construct($db) {
        $this->conn = $db;
    }

    // Get all products
    public function getAll($limit = null, $offset = 0) {
        $query = "SELECT p.*, u.username as seller_name, u.full_name as seller_full_name 
                  FROM " . $this->table . " p 
                  LEFT JOIN users u ON p.seller_id = u.id 
                  ORDER BY p.created_at DESC";
        
        if ($limit) {
            $query .= " LIMIT :limit OFFSET :offset";
        }
        
        $stmt = $this->conn->prepare($query);
        
        if ($limit) {
            $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        }
        
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Get products by seller
    public function getBySeller($seller_id) {
        $query = "SELECT * FROM " . $this->table . " 
                  WHERE seller_id = :seller_id 
                  ORDER BY created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':seller_id', $seller_id);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }

    // Get product by ID
    public function getById($id) {
        $query = "SELECT p.*, u.username as seller_name, u.full_name as seller_full_name 
                  FROM " . $this->table . " p 
                  LEFT JOIN users u ON p.seller_id = u.id 
                  WHERE p.id = :id 
                  LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        return $stmt->fetch();
    }

    // Search products
    public function search($keyword, $category = null) {
        $query = "SELECT p.*, u.username as seller_name, u.full_name as seller_full_name 
                  FROM " . $this->table . " p 
                  LEFT JOIN users u ON p.seller_id = u.id 
                  WHERE (p.name LIKE :keyword OR p.description LIKE :keyword)";
        
        if ($category) {
            $query .= " AND p.category = :category";
        }
        
        $query .= " ORDER BY p.created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        
        $searchTerm = "%{$keyword}%";
        $stmt->bindParam(':keyword', $searchTerm);
        
        if ($category) {
            $stmt->bindParam(':category', $category);
        }
        
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Get products by category
    public function getByCategory($category) {
        $query = "SELECT p.*, u.username as seller_name, u.full_name as seller_full_name 
                  FROM " . $this->table . " p 
                  LEFT JOIN users u ON p.seller_id = u.id 
                  WHERE p.category = :category 
                  ORDER BY p.created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':category', $category);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }

    // Create product
    public function create($data) {
        $query = "INSERT INTO " . $this->table . " 
                  (seller_id, name, description, price, stock, category, image) 
                  VALUES (:seller_id, :name, :description, :price, :stock, :category, :image)";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':seller_id', $data['seller_id']);
        $stmt->bindParam(':name', $data['name']);
        $stmt->bindParam(':description', $data['description']);
        $stmt->bindParam(':price', $data['price']);
        $stmt->bindParam(':stock', $data['stock']);
        $stmt->bindParam(':category', $data['category']);
        $stmt->bindParam(':image', $data['image']);
        
        return $stmt->execute();
    }

    // Update product
    public function update($id, $data) {
        $query = "UPDATE " . $this->table . " 
                  SET name = :name, 
                      description = :description, 
                      price = :price, 
                      stock = :stock, 
                      category = :category";
        
        if (!empty($data['image'])) {
            $query .= ", image = :image";
        }
        
        $query .= " WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':name', $data['name']);
        $stmt->bindParam(':description', $data['description']);
        $stmt->bindParam(':price', $data['price']);
        $stmt->bindParam(':stock', $data['stock']);
        $stmt->bindParam(':category', $data['category']);
        
        if (!empty($data['image'])) {
            $stmt->bindParam(':image', $data['image']);
        }
        
        return $stmt->execute();
    }

    // Delete product
    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        
        return $stmt->execute();
    }

    // Update stock
    public function updateStock($id, $quantity) {
        $query = "UPDATE " . $this->table . " 
                  SET stock = stock - :quantity 
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':quantity', $quantity);
        
        return $stmt->execute();
    }

    // Get categories
    public function getCategories() {
        $query = "SELECT DISTINCT category FROM " . $this->table . " WHERE category IS NOT NULL ORDER BY category";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
}
?>
