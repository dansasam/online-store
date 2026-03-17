<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= APP_NAME ?? 'Online Store' ?> - Products</title>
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
            max-width: 1200px;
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
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .product-card {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            transition: transform 0.2s, box-shadow 0.2s;
            display: flex;
            flex-direction: column;
        }
        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 4px 16px rgba(0,0,0,0.15);
        }
        .product-image {
            width: 100%;
            height: 200px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 48px;
            overflow: hidden;
            object-fit: cover;
        }
        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .product-info {
            padding: 16px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }
        .product-name {
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
            font-size: 16px;
            line-height: 1.4;
        }
        .product-description {
            color: #666;
            font-size: 13px;
            margin-bottom: 12px;
            flex-grow: 1;
            line-height: 1.4;
        }
        .product-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: auto;
        }
        .product-price {
            font-size: 18px;
            font-weight: 600;
            color: #667eea;
        }
        .product-form {
            display: flex;
            gap: 8px;
            flex-grow: 1;
            flex-direction: column;
        }
        .form-row {
            display: flex;
            gap: 8px;
            align-items: center;
        }
        .product-form input {
            width: 50px;
            padding: 6px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }
        .product-form button {
            flex-grow: 1;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.2s;
        }
        .product-form button:hover {
            transform: translateY(-2px);
            box-shadow: 0 2px 8px rgba(102, 126, 234, 0.3);
        }
        .empty {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 8px;
        }
        .empty p {
            font-size: 18px;
            color: #666;
        }
        footer {
            text-align: center;
            padding: 30px 20px;
            color: #666;
            border-top: 1px solid #e0e0e0;
            margin-top: 40px;
            background: white;
        }
        @media (max-width: 768px) {
            header .header-content {
                flex-direction: column;
                text-align: center;
            }
            .header-nav {
                justify-content: center;
                margin-top: 12px;
            }
            .products-grid {
                grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="header-content">
            <div>
                <h1><?= APP_NAME ?? 'Online Store' ?></h1>
                <p>Premium Products at Great Prices</p>
            </div>
            <div class="header-nav">
                <a href="<?= APP_URL ?? '/online_store_mvc' ?>">🛍️ Shop</a>
                <a href="<?= APP_URL ?? '/online_store_mvc' ?>/cart">🛒 Cart</a>
            </div>
        </div>
    </header>
    
    <div class="container">
        <div class="page-title">
            <h2>Our Products</h2>
            <p style="color: #666;">Browse our collection</p>
        </div>
        <?php if(!empty($products)): ?>
            <div class="products-grid">
                <?php foreach($products as $p): ?>
                <div class="product-card">
                    <div class="product-image">
                        <?php if(!empty($p['image_url'])): ?>
                            <img src="<?= htmlspecialchars($p['image_url']) ?>" alt="<?= htmlspecialchars($p['name']) ?>" loading="lazy">
                        <?php else: ?>
                            <?php
                            $emojis = ['📱', '🔌', '🛡️', '🖥️', '🖱️', '⌨️', '🎧', '📷'];
                            echo $emojis[($p['id'] - 1) % count($emojis)];
                            ?>
                        <?php endif; ?>
                    </div>
                    <div class="product-info">
                        <h3 class="product-name"><?= htmlspecialchars($p['name']) ?></h3>
                        <p class="product-description"><?= htmlspecialchars(substr($p['description'] ?? '', 0, 80)) ?></p>
                        <div class="product-footer">
                            <span class="product-price">₱<?= number_format($p['price'], 2) ?></span>
                        </div>
                    </div>
                    <form action="<?= APP_URL ?? '/online_store_mvc' ?>/cart/add" method="POST" class="product-form">
                        <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                        <div class="form-row">
                            <input type="number" name="quantity" value="1" min="1" max="100">
                            <button type="submit">Add to Cart</button>
                        </div>
                    </form>
                </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty">
                <p>No products available at the moment</p>
            </div>
        <?php endif; ?>
    </div>
    
    <footer>
        <p>&copy; 2026 <?= APP_NAME ?? 'Online Store' ?>. All rights reserved.</p>
    </footer>
</body>
</html>

