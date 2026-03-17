# 🚀 Quick Reference Guide

Quick answers to common questions about the e-commerce store.

## 📋 Table of Contents
1. [Installation](#installation)
2. [Configuration](#configuration)
3. [Project Usage](#project-usage)
4. [File Locations](#file-locations)
5. [Common Tasks](#common-tasks)
6. [Troubleshooting](#troubleshooting)

---

## Installation

### Minimum Requirements
```
PHP 7.0+
MySQL 5.6+
Apache with mod_rewrite
cURL enabled
```

### 3-Minute Setup
```bash
# 1. Import database
Open phpmyadmin → Import database.sql

# 2. Add PayMongo keys
Edit config/config.php
Add your API keys

# 3. Start using
Visit http://localhost/online_store_mvc/
```

### Get API Keys
1. Sign up: https://dashboard.paymongo.com/
2. Go to Settings → API Keys
3. Copy Secret and Public keys
4. Paste in config/config.php

---

## Configuration

### Basic Settings
```php
// config/config.php
define('APP_URL', 'http://localhost/online_store_mvc');
define('CURRENCY', 'PHP');
define('DB_HOST', 'localhost');
define('DB_NAME', 'online_store');
```

### PayMongo Keys
```php
define('PAYMONGO_SECRET_KEY', 'sk_test_...');
define('PAYMONGO_PUBLIC_KEY', 'pk_test_...');
```

### Debug Settings
```php
// Development
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Production
error_reporting(E_ALL);
ini_set('display_errors', 0);
```

---

## Project Usage

### Routes Overview

| URL | Method | Description |
|-----|--------|-------------|
| `/` | GET | Show all products |
| `/cart` | GET | View shopping cart |
| `/cart/add` | POST | Add item to cart |
| `/cart/remove` | GET | Remove from cart |
| `/checkout` | GET | Show checkout form |
| `/checkout/process` | POST | Process payment |
| `/orders/success/:id` | GET | Order confirmation |
| `/orders/cancel/:id` | GET | Payment cancelled |
| `/webhook/paymongo` | POST | Receive webhooks |

### Add Item to Cart

**From HTML Form:**
```html
<form action="/online_store_mvc/cart/add" method="POST">
    <input type="hidden" name="product_id" value="1">
    <input type="number" name="quantity" value="1" min="1">
    <button type="submit">Add to Cart</button>
</form>
```

### Create Order

**Database Query:**
```sql
SELECT * FROM orders 
WHERE user_id = 1 
ORDER BY created_at DESC;
```

### Check Payment Status

**Database Query:**
```sql
SELECT o.id, o.total_amount, o.payment_status, 
       pt.payment_method, pt.created_at
FROM orders o
LEFT JOIN payment_transactions pt ON o.id = pt.order_id
WHERE o.id = 1;
```

---

## File Locations

### Important Files
```
config/config.php          → Configuration
public/index.php          → Router
app/models/               → Business logic
app/controllers/          → Request handling
app/views/                → User interface
database.sql              → Database schema
```

### Key Controllers
```
ProductController         → Browse products
CartController           → Shopping cart
CheckoutController       → Payment processing
OrderController          → Order details
WebhookController        → PayMongo updates
```

### Key Models
```
Product                  → Product data
Cart                     → Session cart
Order                    → Orders & items
User                     → Users & auth
PaymentGateway           → PayMongo API
```

---

## Common Tasks

### Add a New Product

```sql
INSERT INTO products (name, description, price, stock, image_url)
VALUES (
    'New Product',
    'Product description',
    1999.00,
    50,
    '/assets/images/product.jpg'
);
```

### Update Product Price

```sql
UPDATE products 
SET price = 2999.00 
WHERE id = 1;
```

### View All Orders

```sql
SELECT * FROM orders 
ORDER BY created_at DESC;
```

### Check Failed Payments

```sql
SELECT o.id, o.customer_email, pt.status, pt.created_at
FROM orders o
LEFT JOIN payment_transactions pt ON o.id = pt.order_id
WHERE pt.status = 'failed'
ORDER BY pt.created_at DESC;
```

### View Webhook Logs

```sql
SELECT event_type, processed, created_at
FROM webhook_logs
ORDER BY created_at DESC
LIMIT 20;
```

### Verify Cart Contents

```php
// In controller/view
$cart = $_SESSION['cart'] ?? [];
foreach ($cart as $product_id => $quantity) {
    echo "Product $product_id: Qty $quantity";
}
```

---

## Troubleshooting

### Issue: 404 Page Not Found

**Cause:** mod_rewrite not enabled or .htaccess misconfigured

**Fix:**
1. Enable mod_rewrite in httpd.conf
2. Uncomment: `LoadModule rewrite_module`
3. Restart Apache
4. Verify .htaccess exists in project root

### Issue: Database Connection Error

**Cause:** Wrong credentials or database missing

**Fix:**
1. Check config/config.php settings
2. Verify MySQL is running
3. Ensure `online_store` database exists
4. Check user permissions

### Issue: PayMongo Error

**Cause:** Wrong API keys or network issue

**Fix:**
1. Verify keys in config/config.php
2. Check cURL is installed: `php -m | grep curl`
3. Review logs/error.log
4. Test with PayMongo credentials

### Issue: Cart Empty After Checkout

**Expected:** Cart clears after successful checkout

**Note:** This is normal - cart cleared successfully

### Issue: Webhook Not Received

**Check:**
1. Webhook URL is public (not localhost)
2. Firewall allows incoming requests
3. Signature verification passes
4. Check webhook_logs table

---

## Payment Methods

### GCash
- E-wallet payment
- Test OTP: Auto-confirmed in test mode
- Real: SMS OTP sent

### Credit/Debit Card
- Visa, Mastercard
- Test card: `4242 4242 4242 4242`
- Any CVC and future expiry

---

## Database Tables Overview

### users
```
id, email, password, first_name, last_name, phone, address
```

### products
```
id, name, description, price, stock, image_url, created_at
```

### orders
```
id, user_id, total_amount, payment_status, payment_method, 
payment_reference, checkout_session_id, customer_email, 
customer_phone, shipping_address, created_at
```

### order_items
```
id, order_id, product_id, quantity, price, created_at
```

### payment_transactions
```
id, order_id, payment_id, amount, currency, status, payment_method
```

### webhook_logs
```
id, event_type, event_data (JSON), processed, created_at
```

---

## Environment Setup

### Windows (XAMPP)
```
Start Panel → Apache & MySQL → Start All
```

### macOS (Homebrew)
```bash
brew services start apache2
brew services start mysql
```

### Linux
```bash
sudo service apache2 start
sudo service mysql start
```

---

## Quick Testing Guide

### Test Without Payment
1. Browse products
2. Add to cart
3. Proceed to checkout
4. Enter email
5. Select payment method
6. Click "Proceed to Payment"
7. Use test credentials

### Monitor Transactions
```bash
# Check logs
tail -f logs/error.log

# Monitor database
SELECT * FROM payment_transactions ORDER BY created_at DESC;

# Check webhooks
SELECT * FROM webhook_logs ORDER BY created_at DESC;
```

---

## Security Notes

✅ **Always:**
- Use environment variables for secrets
- Hash passwords (already done)
- Validate inputs (already done)
- Verify webhook signatures (already done)
- Use HTTPS in production
- Keep logs in non-public folder

❌ **Never:**
- Commit API keys to Git
- Store card data on server
- Show errors to users
- Use default passwords
- Skip input validation

---

## Performance Tips

1. **Add Database Indexes**
   ```sql
   CREATE INDEX idx_user_id ON orders(user_id);
   CREATE INDEX idx_payment_status ON orders(payment_status);
   ```

2. **Cache Products**
   ```php
   $products = apc_fetch('products');
   if (!$products) {
      $products = $product->getAllProducts();
      apc_store('products', $products, 3600);
   }
   ```

3. **Compress Images**
   - Use TinyPNG or similar
   - Keep images under 500KB

4. **Enable Gzip**
   ```apache
   mod_deflate
   ```

---

## Useful Commands

### Check PHP Version
```bash
php -v
```

### Enable PHP Extensions
```bash
php -m | grep extension_name
```

### Test cURL
```bash
php -r "echo curl_version()['version'];"
```

### MySQL Backup
```bash
mysqldump -u root online_store > backup.sql
```

### MySQL Restore
```bash
mysql -u root online_store < backup.sql
```

---

## File Size Reference

| File | KB | Lines | Purpose |
|------|-----|-------|---------|
| User.php | 4.1 | 141 | User auth |
| Order.php | 4.5 | 155 | Order mgmt |
| PaymentGateway.php | 6.7 | 220 | Payment API |
| CheckoutController.php | 6.2 | 210 | Checkout |
| WebhookController.php | 7.6 | 260 | Webhooks |
| checkout.php | 12.6 | 340 | Checkout UI |
| success.php | 10.4 | 315 | Order confirmation |

---

## Module Dependencies

- ✅ PHP Core (no additional modules required)
- ✅ cURL (for PayMongo API)
- ✅ MySQLi (for database)
- ✅ OpenSSL (for HTTPS)

---

## Session Variables

```php
// Set during login
$_SESSION['user_id']       → User ID
$_SESSION['email']         → User email
$_SESSION['first_name']    → First name

// Cart management
$_SESSION['cart']          → Array of products
// Format: [product_id => quantity, ...]
```

---

## Documentation Files

- **README.md** - Full documentation (200+ lines)
- **SETUP_GUIDE.md** - Installation guide (300+ lines)
- **PAYMONGO_INTEGRATION.md** - API documentation (400+ lines)
- **IMPLEMENTATION_COMPLETE.md** - Project summary
- **QUICK_REFERENCE.md** - This file

---

## Getting Help

1. **Check Documentation**
   - README.md → General info
   - SETUP_GUIDE.md → Installation issues
   - PAYMONGO_INTEGRATION.md → Payment issues

2. **Review Error Logs**
   - logs/error.log → PHP errors
   - Check browser console → JavaScript errors

3. **Database Verification**
   - phpMyAdmin → Check tables and data
   - Verify foreign keys

4. **PayMongo Support**
   - https://developers.paymongo.com/
   - support@paymongo.com

---

**Last Updated:** March 2026  
**Version:** 1.0  
**Status:** Production Ready ✅

---

**Pro Tips:**
- Always read error logs first
- Test with sample data before production
- Backup database regularly
- Monitor webhook delivery
- Check transaction logs daily
- Keep API keys secure
- Test payment flow thoroughly
