<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= APP_NAME ?> - Checkout</title>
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
        .checkout-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 30px;
        }
        @media (max-width: 768px) {
            .checkout-grid {
                grid-template-columns: 1fr;
            }
            header .header-content {
                flex-direction: column;
                text-align: center;
            }
            .header-nav {
                justify-content: center;
                margin-top: 12px;
            }
        }
        .section {
            background: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        .section h2 {
            margin-top: 0;
            margin-bottom: 15px;
            color: #333;
            font-size: 18px;
            font-weight: 600;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            color: #555;
            font-size: 14px;
            font-weight: 500;
        }
        input, textarea, select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-family: inherit;
            font-size: 14px;
        }
        textarea {
            resize: vertical;
            min-height: 80px;
        }
        input:focus, textarea:focus, select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        .payment-methods {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }
        .payment-method-option {
            position: relative;
        }
        .payment-method-option input[type="radio"] {
            display: none;
        }
        .payment-method-label {
            display: block;
            padding: 15px;
            border: 2px solid #ddd;
            border-radius: 4px;
            cursor: pointer;
            text-align: center;
            transition: all 0.2s;
        }
        .payment-method-option input[type="radio"]:checked + .payment-method-label {
            border-color: #667eea;
            background: #f3f4ff;
        }
        .order-summary {
            background: #f9f9f9;
        }
        .order-item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
            font-size: 14px;
        }
        .order-item:last-child {
            border-bottom: none;
        }
        .order-item.total {
            border-top: 2px solid #667eea;
            margin-top: 10px;
            padding-top: 10px;
            font-weight: 600;
            font-size: 16px;
            color: #333;
        }
        .order-item span:first-child {
            color: #666;
        }
        .order-item span:last-child {
            font-weight: 500;
            color: #333;
        }
        button {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 20px;
        }
        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }
        button:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }
        .error {
            color: #d32f2f;
            font-size: 14px;
            margin-top: 5px;
        }
        .success {
            color: #388e3c;
            font-size: 14px;
            margin-top: 5px;
        }
        .loading {
            display: inline-block;
            width: 14px;
            height: 14px;
            border: 2px solid #ffffff;
            border-radius: 50%;
            border-top-color: transparent;
            animation: spin 0.6s linear infinite;
            margin-right: 8px;
            vertical-align: middle;
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        .back-link {
            color: #667eea;
            text-decoration: none;
            font-size: 14px;
        }
        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <header>
        <div class="header-content">
            <div>
                <h1><?= APP_NAME ?? 'Online Store' ?></h1>
                <p>Secure Checkout</p>
            </div>
            <div class="header-nav">
                <a href="<?= APP_URL ?? '/online_store_mvc' ?>">🛍️ Shop</a>
                <a href="<?= APP_URL ?? '/online_store_mvc' ?>/cart">🛒 Cart</a>
            </div>
        </div>
    </header>
    
    <div class="container">
        <div class="page-title">
            <h2>Complete Your Purchase</h2>
            <p style="color: #666;">Provide your information to proceed with payment</p>
        </div>
        
        <form id="checkoutForm" class="checkout-grid">
            <!-- Order Summary -->
            <div class="section order-summary">
                <h2>📦 Order Summary</h2>
                
                <?php
                $total = 0;
                foreach ($cart_items as $product_id => $qty):
                    if (!isset($products_info[$product_id])) continue;
                    $product = $products_info[$product_id];
                    $subtotal = $product['price'] * $qty;
                    $total += $subtotal;
                ?>
                <div class="order-item">
                    <span><?= htmlspecialchars($product['name']) ?> x<?= $qty ?></span>
                    <span>₱<?= number_format($subtotal, 2) ?></span>
                </div>
                <?php endforeach; ?>
                
                <div class="order-item total">
                    <span>Total Amount</span>
                    <span>₱<?= number_format($total, 2) ?></span>
                </div>
                
                <div class="form-group" style="margin-top: 20px;">
                    <label>💳 Payment Method</label>
                    <div class="payment-methods">
                        <?php foreach ($payment_methods as $key => $label): ?>
                        <div class="payment-method-option">
                            <input type="radio" id="method_<?= $key ?>" name="payment_method" value="<?= $key ?>" required <?= $key === 'gcash' ? 'checked' : '' ?>>
                            <label for="method_<?= $key ?>" class="payment-method-label">
                                <?= ucfirst($label) ?>
                            </label>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <div id="methodError" class="error" style="display: none;"></div>
                </div>
            </div>
            
            <!-- Customer Information -->
            <div class="section">
                <h2>👤 Customer Information</h2>
                
                <div class="form-group">
                    <label for="email">Email Address *</label>
                    <input type="email" id="email" name="email" placeholder="you@example.com" required>
                    <div id="emailError" class="error" style="display: none;"></div>
                </div>
                
                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone" placeholder="09123456789">
                </div>
                
                <div class="form-group">
                    <label for="address">🚚 Shipping Address</label>
                    <textarea id="address" name="address" placeholder="Street address, city, province, postal code"></textarea>
                </div>
                
                <button type="submit" id="submitBtn" onclick="return handleCheckout(event)">
                    <span id="btnText">Proceed to Payment →</span>
                </button>
                
                <div id="submitError" class="error" style="display: none; margin-top: 15px;"></div>
            </div>
        </form>
    </div>
    
    <script>
        async function handleCheckout(event) {
            event.preventDefault();
            
            const submitBtn = document.getElementById('submitBtn');
            const submitError = document.getElementById('submitError');
            const btnText = document.getElementById('btnText');
            
            submitBtn.disabled = true;
            submitError.style.display = 'none';
            
            // Validate form
            const email = document.getElementById('email').value.trim();
            const phone = document.getElementById('phone').value.trim();
            const address = document.getElementById('address').value.trim();
            const paymentMethod = document.querySelector('input[name="payment_method"]:checked');
            
            if (!email) {
                document.getElementById('emailError').textContent = 'Email is required';
                document.getElementById('emailError').style.display = 'block';
                submitBtn.disabled = false;
                return false;
            }
            
            if (!paymentMethod) {
                document.getElementById('methodError').textContent = 'Please select a payment method';
                document.getElementById('methodError').style.display = 'block';
                submitBtn.disabled = false;
                return false;
            }
            
            // Show loading state
            btnText.innerHTML = '<span class="loading"></span>Processing...';
            
            try {
                const response = await fetch('<?= APP_URL ?>/checkout/process', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        customer_email: email,
                        customer_phone: phone,
                        shipping_address: address,
                        payment_method: paymentMethod.value
                    })
                });
                
                const data = await response.json();
                
                if (data.success && data.checkout_url) {
                    // Redirect to PayMongo checkout
                    window.location.href = data.checkout_url;
                } else {
                    submitError.textContent = data.error || 'Failed to process checkout. Please try again.';
                    submitError.style.display = 'block';
                    submitBtn.disabled = false;
                    btnText.innerHTML = 'Proceed to Payment';
                }
            } catch (error) {
                console.error('Error:', error);
                submitError.textContent = 'An error occurred. Please try again.';
                submitError.style.display = 'block';
                submitBtn.disabled = false;
                btnText.innerHTML = 'Proceed to Payment';
            }
            
            return false;
        }
        
        // Clear error messages on input
        document.getElementById('email').addEventListener('input', function() {
            document.getElementById('emailError').style.display = 'none';
        });
        
        document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
            radio.addEventListener('change', function() {
                document.getElementById('methodError').style.display = 'none';
            });
        });
    </script>
</body>
</html>

