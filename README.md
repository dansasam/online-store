# Online Store MVC Application

A fully functional e-commerce platform built with PHP, MySQL, and the MVC design pattern. Integrated with **PayMongo** payment gateway for accepting GCash and Card payments.

## 🎯 Features

✅ **Product Management** - Browse and manage product catalog  
✅ **Shopping Cart** - Add/remove items with session-based storage  
✅ **Checkout System** - Complete checkout with customer information  
✅ **PayMongo Integration** - Accept payments via GCash and Credit/Debit Cards  
✅ **Order Management** - Track orders and payment status  
✅ **Webhook Handling** - Real-time payment confirmation via PayMongo webhooks  
✅ **Responsive Design** - Modern UI with mobile support  
✅ **MVC Architecture** - Clean separation of concerns  

## 📁 Project Structure

```
online_store_mvc/
├── app/
│   ├── controllers/
│   │   ├── ProductController.php      # Product listing and management
│   │   ├── CartController.php         # Shopping cart operations
│   │   ├── CheckoutController.php     # Checkout and payment processing
│   │   ├── OrderController.php        # Order success/cancel pages
│   │   ├── AuthController.php         # User authentication (ready to extend)
│   │   └── WebhookController.php      # PayMongo webhook handler
│   ├── models/
│   │   ├── Product.php                # Product data model
│   │   ├── Cart.php                   # Cart session management
│   │   ├── Order.php                  # Order data model
│   │   ├── User.php                   # User authentication model
│   │   └── PaymentGateway.php         # PayMongo API integration
│   └── views/
│       ├── products/
│       │   └── index.php              # Product listing page
│       ├── cart/
│       │   └── cart.php               # Shopping cart page
│       ├── checkout/
│       │   └── checkout.php           # Checkout form
│       └── orders/
│           ├── success.php            # Payment success page
│           └── cancel.php             # Payment cancelled page
├── config/
│   └── config.php                     # Database and app configuration
├── public/
│   ├── index.php                      # Front controller and router
│   ├── assets/
│   │   └── images/                    # Product images
│   └── style.css                      # Global styles (embedded in views)
├── logs/
│   └── error.log                      # Application error log
├── database.sql                       # Database schema and sample data
├── .htaccess                          # Apache URL rewriting rules
└── README.md                          # This file
```

## 🚀 Installation & Setup

### Prerequisites
- PHP 7.0 or higher
- MySQL 5.6 or higher
- Apache with mod_rewrite enabled
- cURL extension enabled
- Composer (optional, for dependencies)

### Step 1: Clone/Download Project

Place the `online_store_mvc` folder in your XAMPP `htdocs` directory:
```bash
C:\xampp\htdocs\online_store_mvc\
```

### Step 2: Database Setup

1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Create a new database: `online_store`
3. Import `database.sql`:
   - Select "Import" tab
   - Choose `database.sql` file
   - Click "Go"

This will create all necessary tables:
- `users` - User accounts
- `products` - Product catalog
- `orders` - Customer orders
- `order_items` - Individual items in orders
- `payment_transactions` - Payment transaction logs
- `webhook_logs` - PayMongo webhook logs

### Step 3: Configure Database & PayMongo

Edit `config/config.php`:

```php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');  // Your MySQL password
define('DB_NAME', 'online_store');

// PayMongo Configuration
define('PAYMONGO_SECRET_KEY', 'sk_test_YOUR_SECRET_KEY_HERE');
define('PAYMONGO_PUBLIC_KEY', 'pk_test_YOUR_PUBLIC_KEY_HERE');

// Application Configuration
define('APP_URL', 'http://localhost/online_store_mvc');
define('CURRENCY', 'PHP');
```

### Step 4: Get PayMongo API Keys

1. Sign up at [PayMongo Dashboard](https://dashboard.paymongo.com/)
2. Create a test account
3. Navigate to "API Keys" section
4. Copy your Secret Key and Public Key
5. Paste them in `config/config.php`

### Step 5: Enable Apache URL Rewriting

Ensure `.htaccess` is enabled and mod_rewrite is active:

1. Check `httpd.conf` for: `LoadModule rewrite_module modules/mod_rewrite.so`
2. Make sure it's uncommented (no # at the start)
3. Restart Apache

### Step 6: Create Logs Directory

Create a `logs` folder in the root directory:
```bash
mkdir logs
```

### Step 7: Access Application

Open your browser and navigate to:
```
http://localhost/online_store_mvc/
```

## 🔄 Application Flow

### Customer Journey

1. **Browse Products** (`/`)
   - View all available products
   - See product details and prices

2. **Add to Cart** (`/cart/add`)
   - Add selected quantities to cart
   - View cart summary

3. **Checkout** (`/checkout`)
   - Enter customer information
   - Select payment method (GCash or Card)
   - Review order details

4. **Payment** (PayMongo)
   - Redirected to PayMongo secure checkout
   - Select payment method
   - Enter payment details
   - Confirm payment

5. **Order Confirmation** (`/orders/success/:id`)
   - View order details
   - Confirmation email sent
   - Option to continue shopping

## 📊 Database Schema

### Users Table
```sql
- id (PK)
- email (UNIQUE)
- password (hashed)
- first_name, last_name
- phone, address
- created_at, updated_at
```

### Products Table
```sql
- id (PK)
- name, description
- price, stock
- image_url
- created_at, updated_at
```

### Orders Table
```sql
- id (PK)
- user_id (FK)
- total_amount
- payment_status, payment_method
- payment_reference
- checkout_session_id
- customer_email, phone
- shipping_address
- created_at, updated_at
```

### Order Items Table
```sql
- id (PK)
- order_id (FK)
- product_id (FK)
- quantity, price
- created_at
```

### Payment Transactions Table
```sql
- id (PK)
- order_id (FK)
- payment_id
- amount, currency
- status, payment_method
- created_at, updated_at
```

## 🛣️ API Routes

| Route | Method | Description |
|-------|--------|-------------|
| `/` | GET | Display all products |
| `/cart` | GET | View shopping cart |
| `/cart/add` | POST | Add item to cart |
| `/cart/remove` | GET | Remove item from cart |
| `/checkout` | GET | Display checkout form |
| `/checkout/process` | POST | Process payment with PayMongo |
| `/orders/success/:id` | GET | Display payment success page |
| `/orders/cancel/:id` | GET | Display payment cancelled page |
| `/webhook/paymongo` | POST | Handle PayMongo webhooks |

## 🔐 PayMongo Integration

### Payment Flow

1. **Checkout Request**
   ```php
   $payment_gateway->createCheckoutSession(
       $order_id,
       $amount,
       $description,
       $success_url,
       $cancel_url,
       ['gcash', 'card']  // Payment methods
   );
   ```

2. **Secure Checkout Link**
   - User redirected to PayMongo
   - Secure payment processing
   - User returns with success/cancel

3. **Webhook Verification**
   - PayMongo sends payment status to `/webhook/paymongo`
   - Signature verification ensures authenticity
   - Order status updated automatically

### Webhook Signature Verification

PayMongo signs webhooks with HMAC-SHA256:
```php
$signature = base64_encode(
    hash_hmac('sha256', $payload, $secret_key, true)
);
```

## 💳 Ordering Process

### Session-Based Cart
```php
$_SESSION['cart'] = [
    1 => 2,  // Product ID 1, Quantity 2
    5 => 1   // Product ID 5, Quantity 1
];
```

### Creating an Order
1. Cart items are validated
2. Order record created in database
3. Order items added for each product
4. PayMongo checkout session created
5. User redirected to payment page

### Payment Status Flow
```
pending -> awaiting_payment -> completed (or failed/expired)
```

## 🧪 Testing with PayMongo

### Test Cards
```
Card Number: 4242 4242 4242 4242
Any 3-digit CVC
Any future expiry date
```

### Test GCash (Sandbox)
```
Mobile Number: 09000000000
OTP: 000000
```

### Webhook Testing
Use PayMongo Dashboard to:
1. Send test webhook events
2. Monitor webhook delivery
3. View event logs

Or use cURL to test locally:
```bash
curl -X POST http://localhost/online_store_mvc/webhook/paymongo \
  -H "Content-Type: application/json" \
  -H "X-Paymongo-Signature: your_signature" \
  -d '{"data": {...}}'
```

## 🔒 Security Features

✅ **Input Validation & Sanitization**
- All user inputs filtered and validated
- Prepared statements prevent SQL injection

✅ **Password Security**
- Passwords hashed with bcrypt
- Never stored in plain text

✅ **Secure Payment**
- PayMongo handles PCI compliance
- No card data stored on server

✅ **Webhook Verification**
- HMAC-SHA256 signature verification
- Prevents unauthorized requests

✅ **Session Management**
- Secure session handling
- CSRF protection ready

## 🛠️ Development Tips

### Adding New Products
```sql
INSERT INTO products (name, description, price, stock, image_url)
VALUES ('Product Name', 'Description', 2999.00, 100, '/assets/images/product.jpg');
```

### Checking Webhook Logs
```sql
SELECT * FROM webhook_logs ORDER BY created_at DESC LIMIT 10;
```

### Verifying Payments
```sql
SELECT o.id, o.total_amount, pt.status, pt.payment_method 
FROM orders o 
LEFT JOIN payment_transactions pt ON o.id = pt.order_id 
WHERE o.id = 1;
```

## 📝 Configuration Options

In `config/config.php`:

```php
// Debug Mode (set to 0 in production)
error_reporting(E_ALL);
ini_set('display_errors', 0);  // Don't show errors to users
ini_set('log_errors', 1);       // Log errors to file

// Payment Methods
define('ENABLED_PAYMENT_METHODS', ['gcash', 'card']);

// Currency
define('CURRENCY', 'PHP');

// Session Timeout (modify as needed)
// Default: browser session
```

## 🐛 Troubleshooting

### Issue: Products not showing
- Check MySQL connection credentials
- Verify `online_store` database exists
- Ensure sample data was imported

### Issue: Payment not processing
- Verify PayMongo API keys are correct
- Check cURL is enabled
- Review error logs in `logs/error.log`

### Issue: Webhooks not received
- Ensure public endpoint is accessible
- Verify webhook URL in PayMongo dashboard
- Check X-Paymongo-Signature header

### Issue: .htaccess not working
- Enable mod_rewrite in Apache
- Verify .htaccess file permissions
- Check AllowOverride settings

## 📚 Additional Resources

- [PayMongo Documentation](https://developers.paymongo.com/)
- [PayMongo Test Credentials](https://developers.paymongo.com/docs/testing)
- [PHP cURL Documentation](https://www.php.net/manual/en/book.curl.php)
- [MySQL Documentation](https://dev.mysql.com/doc/)

## 📄 License

This project is open-source and available for educational and commercial use.

## 👨‍💻 Author

Built with ❤️ for e-commerce enthusiasts and developers.

## 📞 Support

For issues or questions:
1. Check the troubleshooting section
2. Review error logs in `logs/error.log`
3. Visit PayMongo documentation
4. Check application comments in source code

---

**Last Updated:** March 2026  
**Version:** 1.0  
**Status:** Production Ready ✅
