<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= APP_NAME ?? 'Online Store' ?> - Shopping Cart</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: #fafafa;
            color: #333;
        }
        header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        header .header-content {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        header h1 {
            font-size: 24px;
            margin: 0;
        }
        header p {
            font-size: 12px;
            opacity: 0.9;
            margin: 0;
        }
        .header-nav {
            display: flex;
            gap: 12px;
        }
        header a {
            color: white;
            text-decoration: none;
            padding: 8px 16px;
            background: rgba(255,255,255,0.2);
            border-radius: 4px;
            font-size: 14px;
            transition: all 0.2s;
        }
        header a:hover {
            background: rgba(255,255,255,0.3);
            transform: translateY(-2px);
        }
        .container {
            max-width: 1000px;
            margin: 30px auto;
            padding: 0 20px;
        }
        .page-title {
            margin-bottom: 30px;
            text-align: center;
        }
        .page-title h2 {
            font-size: 28px;
            margin-bottom: 8px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        th {
            background: #f5f5f5;
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: #333;
            border-bottom: 2px solid #667eea;
        }
        td {
            padding: 15px;
            border-bottom: 1px solid #eee;
        }
        tr:last-child td {
            border-bottom: none;
        }
        .product-name {
            font-weight: 500;
            color: #333;
        }
        .price {
            color: #667eea;
            font-weight: 600;
        }
        .remove-btn {
            background: #d32f2f;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
            transition: all 0.2s;
        }
        .remove-btn:hover {
            background: #b71c1c;
            transform: translateY(-2px);
        }
        .summary {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin: 30px 0;
        }
        .summary-box {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        .summary-box h3 {
            margin-top: 0;
            margin-bottom: 15px;
            color: #333;
            font-size: 16px;
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 1px solid #e0e0e0;
        }
        .summary-row:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }
        .summary-row.total {
            font-size: 18px;
            font-weight: 600;
            color: #333;
            border-top: 2px solid #667eea;
            padding-top: 10px;
            margin-top: 10px;
        }
        .summary-row.total .amount {
            color: #667eea;
        }
        .actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }
        .btn {
            padding: 12px;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            text-align: center;
            display: inline-block;
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }
        .btn-secondary {
            background: white;
            color: #667eea;
            border: 2px solid #667eea;
        }
        .btn-secondary:hover {
            background: #f3f4ff;
        }
        .empty-cart {
            text-align: center;
            padding: 60px 20px;
        }
        .empty-cart p {
            font-size: 18px;
            color: #666;
            margin-bottom: 30px;
        }
        @media (max-width: 768px) {
            .summary {
                grid-template-columns: 1fr;
            }
            .actions {
                grid-template-columns: 1fr;
            }
            table {
                font-size: 14px;
            }
            th, td {
                padding: 8px;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="header-content">
            <div>
                <h1><?= APP_NAME ?? 'Online Store' ?></h1>
                <p>Shopping Cart</p>
            </div>
            <div class="header-nav">
                <a href="<?= APP_URL ?? '/online_store_mvc' ?>">🛍️ Shop</a>
                <a href="<?= APP_URL ?? '/online_store_mvc' ?>/cart">🛒 Cart</a>
            </div>
        </div>
    </header>
    
    <div class="container">
        <div class="page-title">
            <h2>Your Shopping Cart</h2>
            <p style="color: #666;">Review your items before checkout</p>
        </div>
        
        <?php if(!empty($cart_items)): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th style="width: 15%;">Price</th>
                            <th style="width: 15%;">Quantity</th>
                            <th style="width: 15%;">Subtotal</th>
                            <th style="width: 10%;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($cart_items as $product_id => $qty):
                            if (!isset($products_info[$product_id])) continue;
                            $product = $products_info[$product_id];
                            $subtotal = $product['price'] * $qty;
                        ?>
                        <tr>
                            <td class="product-name"><?= htmlspecialchars($product['name']) ?></td>
                            <td class="price">₱<?= number_format($product['price'], 2) ?></td>
                            <td><?= $qty ?></td>
                            <td class="price">₱<?= number_format($subtotal, 2) ?></td>
                            <td>
                                <a href="<?= APP_URL ?? '/online_store_mvc' ?>/cart/remove?product_id=<?= $product_id ?>" class="remove-btn">Remove</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                
                <div class="summary">
                    <div class="summary-box">
                        <h3>Cart Summary</h3>
                        <div class="summary-row">
                            <span>Items in Cart:</span>
                            <span><?= count($cart_items) ?></span>
                        </div>
                        <div class="summary-row">
                            <span>Subtotal:</span>
                            <span>₱<?= number_format($total, 2) ?></span>
                        </div>
                        <div class="summary-row total">
                            <span>Total:</span>
                            <span class="amount">₱<?= number_format($total, 2) ?></span>
                        </div>
                    </div>
                    
                    <div class="summary-box">
                        <h3>Next Steps</h3>
                        <p style="color: #666; margin-bottom: 15px; font-size: 14px;">
                            Review your cart and proceed to checkout to complete your purchase securely.
                        </p>
                        <div class="actions">
                            <a href="<?= APP_URL ?? '/online_store_mvc' ?>" class="btn btn-secondary" style="text-decoration: none;">← Continue Shopping</a>
                            <a href="<?= APP_URL ?? '/online_store_mvc' ?>/checkout" class="btn btn-primary" style="text-decoration: none;">Proceed to Checkout →</a>
                        </div>
                    </div>
                </div>
                
            <?php else: ?>
                <div class="empty-cart">
                    <p>Your cart is empty</p>
                    <a href="<?= APP_URL ?? '/online_store_mvc' ?>" class="btn btn-primary" style="display: inline-block; text-decoration: none;">Start Shopping</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>

