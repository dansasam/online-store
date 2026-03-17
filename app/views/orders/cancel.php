<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= APP_NAME ?? 'Online Store' ?> - Payment Cancelled</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: #f5f5f5;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .cancel-header {
            background: linear-gradient(135deg, #ff9800 0%, #f57c00 100%);
            color: white;
            padding: 40px 20px;
            text-align: center;
        }
        .cancel-icon {
            font-size: 64px;
            margin-bottom: 20px;
        }
        .cancel-header h1 {
            margin: 0 0 10px 0;
            font-size: 28px;
        }
        .cancel-header p {
            margin: 0;
            opacity: 0.95;
        }
        .content {
            padding: 40px 20px;
            text-align: center;
        }
        .info-box {
            background: #fff3e0;
            border-left: 4px solid #ff9800;
            padding: 20px;
            border-radius: 4px;
            margin-bottom: 30px;
            text-align: left;
        }
        .info-box h3 {
            color: #e65100;
            margin-bottom: 10px;
            font-size: 15px;
        }
        .info-box p {
            color: #bf360c;
            margin: 5px 0;
            font-size: 14px;
            line-height: 1.6;
        }
        .message {
            color: #666;
            margin-bottom: 30px;
            line-height: 1.6;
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
        @media (max-width: 768px) {
            .actions {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="cancel-header">
            <div class="cancel-icon">⚠️</div>
            <h1>Payment Cancelled</h1>
            <p>Your payment was not completed</p>
        </div>
        
        <div class="content">
            <p class="message">
                Your payment has been cancelled. Don't worry, your items remain in your shopping cart.
                <br><br>
                You can review your cart and try again when you're ready.
            </p>
            
            <div class="info-box">
                <h3>💡 What Happened?</h3>
                <p>• You cancelled the payment at the checkout page</p>
                <p>• Your items are still in your cart</p>
                <p>• Feel free to continue shopping or try a different payment method</p>
            </div>
            
            <div class="actions">
                <a href="<?= APP_URL ?? '/online_store_mvc' ?>" class="btn btn-secondary">← Continue Shopping</a>
                <a href="<?= APP_URL ?? '/online_store_mvc' ?>/cart" class="btn btn-primary">Return to Cart →</a>
            </div>
        </div>
    </div>
</body>
</html>

