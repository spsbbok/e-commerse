<?php
class Order {
    private $conn;
    private $table = 'orders';
    private $itemsTable = 'order_items';

    public function __construct($db) {
        $this->conn = $db;
    }

    // Create order
    public function create($data) {
        try {
            $this->conn->beginTransaction();

            // Insert order
            $query = "INSERT INTO " . $this->table . " 
                      (user_id, total_amount, shipping_address, payment_method, status) 
                      VALUES (:user_id, :total_amount, :shipping_address, :payment_method, :status)";
            
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':user_id', $data['user_id']);
            $stmt->bindParam(':total_amount', $data['total_amount']);
            $stmt->bindParam(':shipping_address', $data['shipping_address']);
            $stmt->bindParam(':payment_method', $data['payment_method']);
            $stmt->bindParam(':status', $data['status']);
            $stmt->execute();

            $order_id = $this->conn->lastInsertId();

            // Insert order items
            $query = "INSERT INTO " . $this->itemsTable . " 
                      (order_id, product_id, quantity, price) 
                      VALUES (:order_id, :product_id, :quantity, :price)";
            
            $stmt = $this->conn->prepare($query);

            foreach ($data['items'] as $item) {
                $stmt->bindParam(':order_id', $order_id);
                $stmt->bindParam(':product_id', $item['product_id']);
                $stmt->bindParam(':quantity', $item['quantity']);
                $stmt->bindParam(':price', $item['price']);
                $stmt->execute();

                // Update product stock
                $updateStock = "UPDATE products SET stock = stock - :quantity WHERE id = :product_id";
                $updateStmt = $this->conn->prepare($updateStock);
                $updateStmt->bindParam(':quantity', $item['quantity']);
                $updateStmt->bindParam(':product_id', $item['product_id']);
                $updateStmt->execute();
            }

            $this->conn->commit();
            return $order_id;

        } catch (Exception $e) {
            $this->conn->rollBack();
            return false;
        }
    }

    // Get orders by user
    public function getByUser($user_id) {
        $query = "SELECT * FROM " . $this->table . " 
                  WHERE user_id = :user_id 
                  ORDER BY created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }

    // Get order by ID
    public function getById($id) {
        $query = "SELECT o.*, u.full_name, u.email, u.phone 
                  FROM " . $this->table . " o
                  LEFT JOIN users u ON o.user_id = u.id
                  WHERE o.id = :id 
                  LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        return $stmt->fetch();
    }

    // Get order items
    public function getItems($order_id) {
        $query = "SELECT oi.*, p.name, p.image 
                  FROM " . $this->itemsTable . " oi
                  LEFT JOIN products p ON oi.product_id = p.id
                  WHERE oi.order_id = :order_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':order_id', $order_id);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }

    // Update order status
    public function updateStatus($id, $status) {
        $query = "UPDATE " . $this->table . " 
                  SET status = :status 
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':status', $status);
        
        return $stmt->execute();
    }

    // Get order count by user
    public function getCountByUser($user_id) {
        $query = "SELECT COUNT(*) as count FROM " . $this->table . " WHERE user_id = :user_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
        
        $result = $stmt->fetch();
        return $result['count'];
    }

    // Get total spent by user
    public function getTotalSpent($user_id): float {
        $query = "SELECT SUM(total_amount) as total 
                  FROM " . $this->table . " 
                  WHERE user_id = :user_id AND status != 'cancelled'";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
        
        $result = $stmt->fetch();
        return (float) ($result['total'] ?? 0);
    }

    public function delete($id) {
        try {
            $this->conn->beginTransaction();

            // Delete order items first (foreign key constraint)
            $query = "DELETE FROM " . $this->itemsTable . " WHERE order_id = :order_id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':order_id', $id);
            $stmt->execute();

            // Delete order
            $query = "DELETE FROM " . $this->table . " WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);
            $stmt->execute();

            $this->conn->commit();
            return true;

        } catch (Exception $e) {
            $this->conn->rollBack();
            return false;
        }
    }
}
?>
