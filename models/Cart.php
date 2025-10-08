<?php
class Cart {
    private $conn;
    private $table = 'cart';

    public function __construct($db) {
        $this->conn = $db;
    }

    // Get cart items for user
    public function getByUser($user_id) {
        $query = "SELECT c.*, p.name, p.price, p.image, p.stock, p.seller_id,
                  (c.quantity * p.price) as subtotal
                  FROM " . $this->table . " c
                  INNER JOIN products p ON c.product_id = p.id
                  WHERE c.user_id = :user_id
                  ORDER BY c.created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }

    // Get cart item count
    public function getCount($user_id) {
        $query = "SELECT COUNT(*) as count FROM " . $this->table . " WHERE user_id = :user_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
        
        $result = $stmt->fetch();
        return $result['count'];
    }

    // Get cart total
    public function getTotal($user_id) {
        $query = "SELECT SUM(c.quantity * p.price) as total
                  FROM " . $this->table . " c
                  INNER JOIN products p ON c.product_id = p.id
                  WHERE c.user_id = :user_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
        
        $result = $stmt->fetch();
        return $result['total'] ?? 0;
    }

    // Add item to cart
    public function add($user_id, $product_id, $quantity = 1) {
        // Check if item already exists
        $query = "SELECT * FROM " . $this->table . " 
                  WHERE user_id = :user_id AND product_id = :product_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':product_id', $product_id);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            // Update quantity
            $query = "UPDATE " . $this->table . " 
                      SET quantity = quantity + :quantity 
                      WHERE user_id = :user_id AND product_id = :product_id";
        } else {
            // Insert new item
            $query = "INSERT INTO " . $this->table . " (user_id, product_id, quantity) 
                      VALUES (:user_id, :product_id, :quantity)";
        }
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':product_id', $product_id);
        $stmt->bindParam(':quantity', $quantity);
        
        return $stmt->execute();
    }

    // Update cart item quantity
    public function updateQuantity($user_id, $product_id, $quantity) {
        if ($quantity <= 0) {
            return $this->remove($user_id, $product_id);
        }
        
        $query = "UPDATE " . $this->table . " 
                  SET quantity = :quantity 
                  WHERE user_id = :user_id AND product_id = :product_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':product_id', $product_id);
        $stmt->bindParam(':quantity', $quantity);
        
        return $stmt->execute();
    }

    // Remove item from cart
    public function remove($user_id, $product_id) {
        $query = "DELETE FROM " . $this->table . " 
                  WHERE user_id = :user_id AND product_id = :product_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':product_id', $product_id);
        
        return $stmt->execute();
    }

    // Clear cart
    public function clear($user_id) {
        $query = "DELETE FROM " . $this->table . " WHERE user_id = :user_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        
        return $stmt->execute();
    }

    // Check if product is in cart
    public function hasProduct($user_id, $product_id) {
        $query = "SELECT id FROM " . $this->table . " 
                  WHERE user_id = :user_id AND product_id = :product_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':product_id', $product_id);
        $stmt->execute();
        
        return $stmt->rowCount() > 0;
    }
}
?>
