<?php
class PaymentGateway {
    private $secret_key;
    private $public_key;
    private $api_url = 'https://api.paymongo.com/v1';
    
    public function __construct($secret_key, $public_key = '') {
        $this->secret_key = $secret_key;
        $this->public_key = $public_key;
    }
    
    /**
     * Create a checkout session for PayMongo
     */
    public function createCheckoutSession($order_id, $amount, $description, $success_url, $cancel_url, $payment_methods = ['gcash', 'card']) {
        $amount_in_cents = (int)($amount * 100);
        
        $data = [
            "data" => [
                "attributes" => [
                    "line_items" => [
                        [
                            "name" => "Order #" . $order_id,
                            "amount" => $amount_in_cents,
                            "currency" => "PHP",
                            "quantity" => 1,
                            "description" => $description
                        ]
                    ],
                    "payment_method_types" => $payment_methods,
                    "success_url" => $success_url,
                    "cancel_url" => $cancel_url
                ]
            ]
        ];
        
        $response = $this->makeRequest("POST", "/checkout_sessions", $data);
        
        if (!$response['success']) {
            return [
                'success' => false,
                'error' => $response['error'] ?? 'Failed to create checkout session'
            ];
        }
        
        $result = $response['data'];
        
        if (isset($result['data']['attributes']['checkout_url'])) {
            return [
                'success' => true,
                'checkout_url' => $result['data']['attributes']['checkout_url'],
                'session_id' => $result['data']['id'],
                'status' => $result['data']['attributes']['status']
            ];
        }
        
        return [
            'success' => false,
            'error' => 'Invalid response from PayMongo: Missing checkout URL'
        ];
    }
    
    /**
     * Retrieve a checkout session
     */
    public function retrieveCheckoutSession($session_id) {
        $response = $this->makeRequest("GET", "/checkout_sessions/" . $session_id, null);
        
        if (!$response['success']) {
            return null;
        }
        
        return $response['data'];
    }
    
    /**
     * Retrieve payment details
     */
    public function retrievePayment($payment_id) {
        $response = $this->makeRequest("GET", "/payments/" . $payment_id, null);
        
        if (!$response['success']) {
            return null;
        }
        
        return $response['data'];
    }
    
    /**
     * Verify webhook signature
     */
    public function verifyWebhookSignature($payload, $signature) {
        if (!function_exists('hash_hmac')) {
            error_log("hash_hmac function not available");
            return false;
        }
        
        $computed_signature = base64_encode(
            hash_hmac('sha256', $payload, $this->secret_key, true)
        );
        
        return hash_equals($computed_signature, $signature);
    }
    
    /**
     * Process payment webhook
     */
    public function processWebhook($payload_string, $signature) {
        // Verify signature
        if (!$this->verifyWebhookSignature($payload_string, $signature)) {
            return [
                'success' => false,
                'error' => 'Invalid webhook signature'
            ];
        }
        
        $payload = json_decode($payload_string, true);
        
        if (!$payload) {
            return [
                'success' => false,
                'error' => 'Invalid JSON payload'
            ];
        }
        
        return [
            'success' => true,
            'event_type' => $payload['data']['type'] ?? '',
            'data' => $payload['data']['attributes'] ?? []
        ];
    }
    
    /**
     * Make authenticated request to PayMongo API
     */
    private function makeRequest($method, $endpoint, $data = null) {
        $url = $this->api_url . $endpoint;
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
        curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
        curl_setopt($ch, CURLOPT_USERPWD, $this->secret_key . ":");
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        
        $headers = [
            'Content-Type: application/json',
            'Accept: application/json'
        ];
        
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        
        if ($method === 'POST' && $data !== null) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }
        
        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curl_error = curl_error($ch);
        $curl_errno = curl_errno($ch);
        
        curl_close($ch);
        
        if ($curl_errno) {
            error_log("cURL Error: [$curl_errno] $curl_error");
            return [
                'success' => false,
                'error' => 'cURL Error: ' . $curl_error,
                'http_code' => $http_code
            ];
        }
        
        if ($http_code >= 400) {
            error_log("PayMongo API Error [$http_code]: $response");
            return [
                'success' => false,
                'error' => "API Error (HTTP $http_code)",
                'http_code' => $http_code,
                'response' => $response
            ];
        }
        
        $decoded = json_decode($response, true);
        
        if (!$decoded) {
            error_log("Failed to decode PayMongo response: $response");
            return [
                'success' => false,
                'error' => 'Failed to decode API response',
                'http_code' => $http_code
            ];
        }
        
        return [
            'success' => true,
            'data' => $decoded,
            'http_code' => $http_code
        ];
    }
    
    /**
     * List available payment methods
     */
    public function getAvailablePaymentMethods() {
        return [
            'gcash' => 'GCash',
            'card' => 'Credit/Debit Card'
        ];
    }
}
?>
