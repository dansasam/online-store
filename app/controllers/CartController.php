<?php
class CartController {
    private $cart;
    private $productModel;
    private $conn;
    
    public function __construct($conn) {
        $this->conn = $conn;
        $this->cart = new Cart();
        $this->productModel = new Product($conn);
    }
    
    public function add() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(400);
            die("Invalid request method");
        }
        
        $product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
        $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
        
        if ($product_id <= 0 || $quantity <= 0) {
            header("Location: /online_store_mvc/");
            exit;
        }
        
        // Verify product exists
        $product = $this->productModel->getProductById($product_id);
        if (!$product) {
            header("Location: /online_store_mvc/");
            exit;
        }
        
        $this->cart->add($product_id, $quantity);
        header("Location: /online_store_mvc/cart");
        exit;
    }
    
    public function remove() {
        $product_id = isset($_GET['product_id']) ? (int)$_GET['product_id'] : 0;
        
        if ($product_id > 0) {
            $this->cart->remove($product_id);
        }
        
        header("Location: /online_store_mvc/cart");
        exit;
    }
    
    public function view() {
        $cart_items = $this->cart->getCart();
        $products_info = [];
        $total = 0;
        
        foreach ($cart_items as $product_id => $qty) {
            $product = $this->productModel->getProductById($product_id);
            if ($product) {
                $products_info[$product_id] = $product;
                $total += $product['price'] * $qty;
            }
        }
        
        include dirname(__DIR__) . '/views/cart/cart.php';
    }
}
?>
