<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= APP_NAME ?? 'Online Store' ?> - Order Successful</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: #f5f5f5;
            padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .success-header {
            background: linear-gradient(135deg, #4caf50 0%, #45a049 100%);
            color: white;
            padding: 40px 20px;
            text-align: center;
        }
        .success-icon {
            font-size: 64px;
            margin-bottom: 20px;
        }
        .success-header h1 {
            margin: 0 0 10px 0;
            font-size: 28px;
        }
        .success-header p {
            margin: 0;
            opacity: 0.95;
        }
        .content {
            padding: 40px 20px;
        }
        .order-number {
            background: #f3f4f6;
            padding: 20px;
            border-radius: 4px;
            margin-bottom: 30px;
            text-align: center;
            border-left: 4px solid #4caf50;
        }
        .order-number strong {
            display: block;
            color: #666;
            font-size: 14px;
            margin-bottom: 5px;
        }
        .order-number .number {
            font-size: 28px;
            color: #4caf50;
            font-weight: 600;
        }
        .section {
            margin-bottom: 30px;
        }
        .section h2 {
            color: #333;
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e0e0e0;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #f0f0f0;
            font-size: 14px;
        }
        .detail-row:last-child {
            border-bottom: none;
        }
        .detail-row strong {
            color: #333;
        }
        .detail-row span {
            color: #666;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th {
            background: #f5f5f5;
            padding: 10px;
            text-align: left;
            font-weight: 600;
            font-size: 13px;
            color: #333;
            border-bottom: 2px solid #e0e0e0;
        }
        td {
            padding: 10px;
            border-bottom: 1px solid #f0f0f0;
            font-size: 14px;
        }
        tr:last-child td {
            border-bottom: none;
        }
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .status-completed {
            background: #d4edda;
            color: #155724;
        }
        .status-pending {
            background: #fff3cd;
            color: #856404;
        }
        .status-failed {
            background: #f8d7da;
            color: #721c24;
        }
        .actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-top: 30px;
        }
        .btn {
            padding: 12px;
            border: none;
            border-radius: 4px;
            font-size: 14px;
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
        .next-steps {
            background: #e3f2fd;
            border-left: 4px solid #2196f3;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        .next-steps h3 {
            color: #1565c0;
            margin-bottom: 8px;
            font-size: 14px;
        }
        .next-steps p {
            color: #0d47a1;
            margin: 5px 0;
            font-size: 13px;
        }
        @media (max-width: 768px) {
            .actions {
                grid-template-columns: 1fr;
            }
            .detail-row {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="success-header">
            <div class="success-icon">✅</div>
            <h1>Payment Successful!</h1>
            <p>Your order has been received and is being processed.</p>
        </div>
        
        <div class="content">
            <?php if(isset($order)): ?>
                <div class="order-number">
                    <strong>Order Number</strong>
                    <div class="number">#<?= $order['id'] ?></div>
                </div>
                
                <div class="next-steps">
                    <h3>📋 What's Next?</h3>
                    <p>✓ You'll receive a confirmation email shortly</p>
                    <p>✓ Your order will be processed and shipped soon</p>
                    <p>✓ Track your order using the order number above</p>
                </div>
                
                <!-- Order Details -->
                <div class="section">
                    <h2>Order Details</h2>
                    <div class="detail-row">
                        <strong>Order ID:</strong>
                        <span><?= $order['id'] ?></span>
                    </div>
                    <div class="detail-row">
                        <strong>Order Date:</strong>
                        <span><?= date('F d, Y H:i', strtotime($order['created_at'])) ?></span>
                    </div>
                    <div class="detail-row">
                        <strong>Customer Email:</strong>
                        <span><?= htmlspecialchars($order['customer_email'] ?? 'N/A') ?></span>
                    </div>
                    <div class="detail-row">
                        <strong>Payment Method:</strong>
                        <span><?= ucfirst(htmlspecialchars($order['payment_method'] ?? 'Card')) ?></span>
                    </div>
                    <div class="detail-row">
                        <strong>Payment Status:</strong>
                        <span>
                            <div class="status-badge status-<?= $order['payment_status'] ?>">
                                <?= ucfirst($order['payment_status']) ?>
                            </div>
                        </span>
                    </div>
                </div>
                
                <!-- Order Items -->
                <?php if(!empty($order_items)): ?>
                <div class="section">
                    <h2>Items Ordered</h2>
                    <table>
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th style="width: 80px;">Quantity</th>
                                <th style="width: 100px;">Price</th>
                                <th style="width: 100px;">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($order_items as $item): ?>
                            <tr>
                                <td><?= htmlspecialchars($item['name'] ?? 'Product') ?></td>
                                <td><?= $item['quantity'] ?></td>
                                <td>₱<?= number_format($item['price'], 2) ?></td>
                                <td>₱<?= number_format($item['price'] * $item['quantity'], 2) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
                
                <!-- Order Summary -->
                <div class="section">
                    <h2>Order Summary</h2>
                    <div class="detail-row" style="font-size: 16px; font-weight: 600; padding: 15px 0; border-bottom: 2px solid #667eea;">
                        <strong>Total Amount:</strong>
                        <span style="color: #667eea;">₱<?= number_format($order['total_amount'], 2) ?></span>
                    </div>
                </div>
                
                <!-- Shipping Address -->
                <?php if(!empty($order['shipping_address'])): ?>
                <div class="section">
                    <h2>Shipping Address</h2>
                    <p style="color: #666; line-height: 1.6; margin: 0;">
                        <?= nl2br(htmlspecialchars($order['shipping_address'])) ?>
                    </p>
                </div>
                <?php endif; ?>
                
            <?php endif; ?>
            
            <div class="actions">
                <a href="<?= APP_URL ?? '/online_store_mvc' ?>" class="btn btn-secondary">← Continue Shopping</a>
                <a href="<?= APP_URL ?? '/online_store_mvc' ?>/cart" class="btn btn-primary">View My Orders →</a>
            </div>
        </div>
    </div>
</body>
</html>

