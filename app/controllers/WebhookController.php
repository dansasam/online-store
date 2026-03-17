<?php
class WebhookController {
    private $conn;
    private $order;
    private $payment_gateway;
    
    public function __construct($conn) {
        $this->conn = $conn;
        $this->order = new Order($conn);
        $this->payment_gateway = new PaymentGateway(PAYMONGO_SECRET_KEY, PAYMONGO_PUBLIC_KEY);
    }
    
    public function handle() {
        header('Content-Type: application/json');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'Method not allowed']);
            exit;
        }
        
        // Get the raw request body and signature
        $payload = file_get_contents('php://input');
        $signature = $_SERVER['HTTP_X_PAYMONGO_SIGNATURE'] ?? '';
        
        if (!$payload || !$signature) {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'Missing payload or signature']);
            exit;
        }
        
        // Verify webhook signature
        $webhook_result = $this->payment_gateway->processWebhook($payload, $signature);
        
        if (!$webhook_result['success']) {
            error_log("Webhook verification failed: " . $webhook_result['error']);
            http_response_code(401);
            echo json_encode(['success' => false, 'error' => 'Webhook verification failed']);
            exit;
        }
        
        // Log webhook event
        $this->logWebhook($webhook_result['event_type'], $payload);
        
        // Process based on event type
        $event_type = $webhook_result['event_type'];
        $data = $webhook_result['data'];
        
        switch ($event_type) {
            case 'payment.success':
                $this->handlePaymentSuccess($data);
                break;
            
            case 'payment.failed':
                $this->handlePaymentFailed($data);
                break;
            
            case 'checkout_session.payment_succeeded':
                $this->handleCheckoutSessionCompleted($data);
                break;
            
            case 'checkout_session.expired':
                $this->handleCheckoutSessionExpired($data);
                break;
            
            default:
                error_log("Unknown webhook event type: " . $event_type);
                break;
        }
        
        // Return success response to PayMongo
        http_response_code(200);
        echo json_encode(['success' => true, 'message' => 'Webhook processed']);
        exit;
    }
    
    private function handlePaymentSuccess($data) {
        $payment_id = $data['id'] ?? $data['payment_id'] ?? null;
        
        if (!$payment_id) {
            error_log("Payment success webhook missing payment ID");
            return;
        }
        
        // Try to find order by payment reference
        $stmt = $this->conn->prepare(
            "SELECT id FROM orders WHERE payment_reference = ? LIMIT 1"
        );
        $stmt->bind_param("s", $payment_id);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        
        if ($result) {
            $order_id = $result['id'];
            $payment_method = $data['source']['type'] ?? 'card';
            
            $this->order->updatePaymentStatus(
                $order_id,
                'completed',
                $payment_method,
                $payment_id
            );
            
            // Log payment transaction
            $amount = ($data['amount'] ?? 0) / 100; // Convert from cents
            $this->logPaymentTransaction($order_id, $payment_id, $amount, 'completed', $payment_method);
            
            error_log("Order $order_id marked as completed via payment webhook");
        }
    }
    
    private function handlePaymentFailed($data) {
        $payment_id = $data['id'] ?? null;
        
        if (!$payment_id) {
            error_log("Payment failed webhook missing payment ID");
            return;
        }
        
        $stmt = $this->conn->prepare(
            "SELECT id FROM orders WHERE payment_reference = ? LIMIT 1"
        );
        $stmt->bind_param("s", $payment_id);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        
        if ($result) {
            $order_id = $result['id'];
            $failure_reason = $data['reason'] ?? 'Unknown reason';
            
            $this->order->updatePaymentStatus(
                $order_id,
                'failed',
                'card',
                $failure_reason
            );
            
            error_log("Order $order_id marked as failed via payment webhook. Reason: $failure_reason");
        }
    }
    
    private function handleCheckoutSessionCompleted($data) {
        $session_id = $data['checkout_session_id'] ?? null;
        $payment_id = $data['payment_id'] ?? null;
        
        if (!$session_id || !$payment_id) {
            error_log("Checkout session completed webhook missing session or payment ID");
            return;
        }
        
        // Find order by checkout session ID
        $order = $this->order->getOrderBySessionId($session_id);
        
        if ($order) {
            $payment_method = $data['payment_method'] ?? 'card';
            
            $this->order->updatePaymentStatus(
                $order['id'],
                'completed',
                $payment_method,
                $payment_id
            );
            
            $amount = ($data['amount'] ?? 0) / 100; // Convert from cents
            $this->logPaymentTransaction($order['id'], $payment_id, $amount, 'completed', $payment_method);
            
            error_log("Order " . $order['id'] . " marked as completed via checkout session webhook");
        }
    }
    
    private function handleCheckoutSessionExpired($data) {
        $session_id = $data['checkout_session_id'] ?? null;
        
        if (!$session_id) {
            error_log("Checkout session expired webhook missing session ID");
            return;
        }
        
        $order = $this->order->getOrderBySessionId($session_id);
        
        if ($order) {
            $this->order->updatePaymentStatus(
                $order['id'],
                'expired',
                '',
                'Checkout session expired'
            );
            
            error_log("Order " . $order['id'] . " marked as expired due to checkout session expiration");
        }
    }
    
    private function logWebhook($event_type, $payload) {
        $stmt = $this->conn->prepare(
            "INSERT INTO webhook_logs (event_type, event_data, processed) VALUES (?, ?, TRUE)"
        );
        
        $stmt->bind_param("ss", $event_type, $payload);
        $stmt->execute();
        $stmt->close();
    }
    
    private function logPaymentTransaction($order_id, $payment_id, $amount, $status, $payment_method = '') {
        $currency = CURRENCY;
        $stmt = $this->conn->prepare(
            "INSERT INTO payment_transactions (order_id, payment_id, amount, currency, status, payment_method) 
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        
        $stmt->bind_param("isdsss", $order_id, $payment_id, $amount, $currency, $status, $payment_method);
        $stmt->execute();
        $stmt->close();
    }
}
?>
