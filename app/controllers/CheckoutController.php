<?php
class CheckoutController {
    private $cart;
    private $order;
    private $payment_gateway;
    private $conn;
    
    public function __construct($conn) {
        $this->conn = $conn;
        $this->cart = new Cart();
        $this->order = new Order($conn);
        $this->payment_gateway = new PaymentGateway(PAYMONGO_SECRET_KEY, PAYMONGO_PUBLIC_KEY);
    }
    
    public function view() {
        $cart_items = $this->cart->getCart();
        
        if (empty($cart_items)) {
            header("Location: " . APP_URL . "/cart");
            exit;
        }
        
        $products_info = [];
        $total = 0;
        
        // Get product information
        foreach ($cart_items as $product_id => $qty) {
            $stmt = $this->conn->prepare("SELECT * FROM products WHERE id = ?");
            $stmt->bind_param("i", $product_id);
            $stmt->execute();
            $product = $stmt->get_result()->fetch_assoc();
            $stmt->close();
            
            if ($product) {
                $products_info[$product_id] = $product;
                $total += $product['price'] * $qty;
            }
        }
        
        if ($total <= 0) {
            header("Location: " . APP_URL . "/cart");
            exit;
        }
        
        $payment_methods = $this->payment_gateway->getAvailablePaymentMethods();
        
        include dirname(__DIR__) . '/views/checkout/checkout.php';
    }
    
    public function process() {
        // Clear any previous output
        ob_clean();
        header('Content-Type: application/json');
        
        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                http_response_code(400);
                echo json_encode(['success' => false, 'error' => 'Invalid request method']);
                exit;
            }
            
            $input = json_decode(file_get_contents('php://input'), true);
            
            if ($input === null) {
                http_response_code(400);
                echo json_encode(['success' => false, 'error' => 'Invalid JSON input']);
                exit;
            }
            
            // Validate required fields
            if (!isset($input['payment_method']) || empty($input['payment_method'])) {
                http_response_code(400);
                echo json_encode(['success' => false, 'error' => 'Payment method is required']);
                exit;
            }
            
            if (!isset($input['customer_email']) || !filter_var($input['customer_email'], FILTER_VALIDATE_EMAIL)) {
                http_response_code(400);
                echo json_encode(['success' => false, 'error' => 'Valid email is required']);
                exit;
            }
            
            $cart_items = $this->cart->getCart();
            
            if (empty($cart_items)) {
                http_response_code(400);
                echo json_encode(['success' => false, 'error' => 'Cart is empty']);
                exit;
            }
            
            // Calculate total
            $total = 0;
            foreach ($cart_items as $id => $qty) {
                $stmt = $this->conn->prepare("SELECT price FROM products WHERE id = ?");
                if (!$stmt) {
                    throw new Exception("Database error: " . $this->conn->error);
                }
                $stmt->bind_param("i", $id);
                if (!$stmt->execute()) {
                    throw new Exception("Query error: " . $stmt->error);
                }
                $result = $stmt->get_result()->fetch_assoc();
                $stmt->close();
                
                if (!$result) {
                    http_response_code(400);
                    echo json_encode(['success' => false, 'error' => 'Product not found: ' . $id]);
                    exit;
                }
                
                $total += floatval($result['price']) * intval($qty);
            }
            
            if ($total <= 0) {
                http_response_code(400);
                echo json_encode(['success' => false, 'error' => 'Invalid order total']);
                exit;
            }
            
            // Get user ID from session (use demo user if not logged in)
            $user_id = $_SESSION['user_id'] ?? 1;
            
            // Extract customer info
            $customer_email = filter_var($input['customer_email'], FILTER_SANITIZE_EMAIL);
            $customer_phone = isset($input['customer_phone']) ? filter_var($input['customer_phone'], FILTER_SANITIZE_STRING) : '';
            $payment_method = filter_var($input['payment_method'], FILTER_SANITIZE_STRING);
            $shipping_address = isset($input['shipping_address']) ? filter_var($input['shipping_address'], FILTER_SANITIZE_STRING) : '';
            
            // Create order in database
            $order_id = $this->order->create(
                $user_id,
                $total,
                $cart_items,
                $customer_email,
                $customer_phone,
                $shipping_address
            );
            
            if (!$order_id) {
                http_response_code(500);
                echo json_encode(['success' => false, 'error' => 'Failed to create order']);
                exit;
            }
            
            // Create PayMongo checkout session
            $success_url = APP_URL . "/orders/success/" . $order_id;
            $cancel_url = APP_URL . "/orders/cancel/" . $order_id;
            
            $checkout_result = $this->payment_gateway->createCheckoutSession(
                $order_id,
                $total,
                "Order #" . $order_id . " - " . count($cart_items) . " item(s)",
                $success_url,
                $cancel_url,
                [$payment_method]
            );
            
            if (!$checkout_result['success']) {
                $this->order->updatePaymentStatus($order_id, 'failed', $payment_method, $checkout_result['error'] ?? 'Unknown error');
                
                http_response_code(500);
                echo json_encode([
                    'success' => false,
                    'error' => $checkout_result['error'] ?? 'Failed to create payment session'
                ]);
                exit;
            }
            
            // Store checkout session ID
            $this->order->setCheckoutSession($order_id, $checkout_result['session_id']);
            
            // Update order with payment method
            $this->order->updatePaymentStatus($order_id, 'awaiting_payment', $payment_method, $checkout_result['session_id']);
            
            // Clear cart
            $this->cart->clear();
            
            echo json_encode([
                'success' => true,
                'checkout_url' => $checkout_result['checkout_url'],
                'order_id' => $order_id,
                'session_id' => $checkout_result['session_id']
            ]);
            exit;
        } catch (Exception $e) {
            http_response_code(500);
            error_log("Checkout error: " . $e->getMessage());
            echo json_encode([
                'success' => false,
                'error' => 'Error: ' . $e->getMessage()
            ]);
            exit;
        }
    }
}
?>
