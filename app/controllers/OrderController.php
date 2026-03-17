<?php
class OrderController {
    private $order;
    
    public function __construct($conn) {
        $this->order = new Order($conn);
    }
    
    public function success($order_id) {
        $order = $this->order->getOrder($order_id);
        $order_items = $this->order->getOrderItems($order_id);
        include dirname(__DIR__) . '/views/orders/success.php';
    }
    
    public function cancel($order_id) {
        include dirname(__DIR__) . '/views/orders/cancel.php';
    }
}
?>
