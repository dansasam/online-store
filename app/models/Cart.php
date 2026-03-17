<?php
class Cart {
    public function add($product_id, $qty) {
        $qty = (int)$qty;
        if ($qty < 1) $qty = 1;
        
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        
        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id] += $qty;
        } else {
            $_SESSION['cart'][$product_id] = $qty;
        }
    }
    
    public function remove($product_id) {
        if (isset($_SESSION['cart'][$product_id])) {
            unset($_SESSION['cart'][$product_id]);
        }
    }
    
    public function updateQty($product_id, $qty) {
        $qty = (int)$qty;
        if ($qty <= 0) {
            $this->remove($product_id);
        } else if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id] = $qty;
        }
    }
    
    public function getCart() {
        return $_SESSION['cart'] ?? [];
    }
    
    public function clear() {
        unset($_SESSION['cart']);
    }
    
    public function getItemCount() {
        $count = 0;
        foreach ($this->getCart() as $qty) {
            $count += $qty;
        }
        return $count;
    }
}
?>
