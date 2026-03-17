<?php
class Order {
    private $conn;
    
    public function __construct($conn) {
        $this->conn = $conn;
    }
    
    public function create($user_id, $total, $cart, $customer_email = '', $customer_phone = '', $shipping_address = '') {
        $status = 'pending';
        
        $stmt = $this->conn->prepare(
            "INSERT INTO orders (user_id, total_amount, payment_status, customer_email, customer_phone, shipping_address) 
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        
        if (!$stmt) {
            error_log("Order creation prepare error: " . $this->conn->error);
            return false;
        }
        
        $stmt->bind_param("idssss", $user_id, $total, $status, $customer_email, $customer_phone, $shipping_address);
        
        if (!$stmt->execute()) {
            error_log("Order creation execute error: " . $stmt->error);
            return false;
        }
        
        $order_id = $stmt->insert_id;
        $stmt->close();
        
        // Add order items
        foreach ($cart as $id => $qty) {
            if (!$this->addOrderItem($order_id, $id, $qty)) {
                error_log("Failed to add order item for order_id: $order_id, product_id: $id");
            }
        }
        
        return $order_id;
    }
    
    private function addOrderItem($order_id, $product_id, $quantity) {
        $stmt = $this->conn->prepare("SELECT price FROM products WHERE id = ?");
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        
        if (!$result) {
            return false;
        }
        
        $price = floatval($result['price']);
        
        $stmt2 = $this->conn->prepare(
            "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)"
        );
        $stmt2->bind_param("iiid", $order_id, $product_id, $quantity, $price);
        $success = $stmt2->execute();
        $stmt2->close();
        
        return $success;
    }
    
    public function updatePaymentStatus($order_id, $status, $payment_method = '', $reference = '') {
        $stmt = $this->conn->prepare(
            "UPDATE orders SET payment_status = ?, payment_method = ?, payment_reference = ?, updated_at = NOW() 
             WHERE id = ?"
        );
        $stmt->bind_param("sssi", $status, $payment_method, $reference, $order_id);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }
    
    public function setCheckoutSession($order_id, $session_id) {
        $stmt = $this->conn->prepare("UPDATE orders SET checkout_session_id = ? WHERE id = ?");
        $stmt->bind_param("si", $session_id, $order_id);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }
    
    public function getOrder($order_id) {
        $stmt = $this->conn->prepare("SELECT * FROM orders WHERE id = ?");
        $stmt->bind_param("i", $order_id);
        $stmt->execute();
        $order = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $order;
    }
    
    public function getOrderItems($order_id) {
        $stmt = $this->conn->prepare(
            "SELECT oi.*, p.name, p.image_url 
             FROM order_items oi 
             JOIN products p ON oi.product_id = p.id 
             WHERE oi.order_id = ?"
        );
        $stmt->bind_param("i", $order_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $items = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
        $stmt->close();
        return $items;
    }
    
    public function getOrderBySessionId($session_id) {
        $stmt = $this->conn->prepare("SELECT * FROM orders WHERE checkout_session_id = ?");
        $stmt->bind_param("s", $session_id);
        $stmt->execute();
        $order = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $order;
    }
    
    public function getUserOrders($user_id, $limit = 10, $offset = 0) {
        $stmt = $this->conn->prepare(
            "SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC LIMIT ? OFFSET ?"
        );
        $stmt->bind_param("iii", $user_id, $limit, $offset);
        $stmt->execute();
        $orders = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $orders;
    }
}
?>
