<?php
include '../config/config.php';

// Include Models
include '../app/models/Product.php';
include '../app/models/Cart.php';
include '../app/models/Order.php';
include '../app/models/User.php';
include '../app/models/PaymentGateway.php';

// Store connection in global for views
$GLOBALS['conn'] = $conn;

$request = $_SERVER['REQUEST_URI'];
$path = parse_url($request, PHP_URL_PATH);

// Remove the public/index.php from the path for routing
$path = str_replace('/online_store_mvc/public/index.php', '', $path);
$path = str_replace('/online_store_mvc', '', $path);
$path = str_replace('/public/index.php', '', $path);

// If path is empty or just the domain, treat as homepage
if (empty($path)) {
    $path = '/';
}

// Simple router
switch($path) {
    case '/':
        include '../app/controllers/ProductController.php';
        $ctrl = new ProductController($conn);
        $ctrl->index();
        break;
        
    case '/cart':
        include '../app/controllers/CartController.php';
        $ctrl = new CartController($conn);
        $ctrl->view();
        break;
        
    case '/cart/add':
        include '../app/controllers/CartController.php';
        $ctrl = new CartController($conn);
        $ctrl->add();
        break;
        
    case '/cart/remove':
        include '../app/controllers/CartController.php';
        $ctrl = new CartController($conn);
        $ctrl->remove();
        break;
    
    case '/checkout':
        include '../app/controllers/CheckoutController.php';
        $ctrl = new CheckoutController($conn);
        $ctrl->view();
        break;
        
    case '/checkout/process':
        include '../app/controllers/CheckoutController.php';
        $ctrl = new CheckoutController($conn);
        $ctrl->process();
        break;
    
    case '/webhook/paymongo':
        include '../app/controllers/WebhookController.php';
        $ctrl = new WebhookController($conn);
        $ctrl->handle();
        break;
        
    default:
        if (preg_match('/^\/orders\/success\/(\d+)$/', $path, $matches)) {
            include '../app/controllers/OrderController.php';
            $ctrl = new OrderController($conn);
            $order_id = (int)$matches[1];
            $ctrl->success($order_id);
        } elseif (preg_match('/^\/orders\/cancel\/(\d+)$/', $path, $matches)) {
            include '../app/controllers/OrderController.php';
            $ctrl = new OrderController($conn);
            $order_id = (int)$matches[1];
            $ctrl->cancel($order_id);
        } else {
            http_response_code(404);
            echo "Page not found";
        }
        break;
}
?>
