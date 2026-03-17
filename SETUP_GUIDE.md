# E-Commerce Store Setup Guide

## Quick Start

This guide will help you set up the fully functional e-commerce store with PayMongo integration in minutes.

## Prerequisites

Before you begin, ensure you have:
- **XAMPP** (or similar local development environment)
- **PHP** 7.0 or higher
- **MySQL** 5.6 or higher
- **Apache** with mod_rewrite enabled
- A **PayMongo Account** (free at https://paymongo.com)

---

## Step 1: Project Setup

### 1.1 Download/Clone the Project

Place the project in your XAMPP htdocs folder:

```bash
C:\xampp\htdocs\online_store_mvc\
```

### 1.2 Verify Folder Structure

Ensure you have these folders:
- `app/` (controllers, models, views)
- `config/`
- `public/`
- `logs/`
- `database.sql`
- `README.md`
- `.htaccess`

---

## Step 2: Database Configuration

### 2.1 Create Database

1. Open phpMyAdmin: **http://localhost/phpmyadmin**
2. Click "New" on the left sidebar
3. Enter database name: **online_store**
4. Select "utf8_general_ci" as collation
5. Click "Create"

### 2.2 Import Database Schema

1. Select the **online_store** database
2. Click the "Import" tab
3. Click "Choose File"
4. Select **database.sql** from your project
5. Click "Go"

**What was created:**
- ✅ 6 tables with proper relationships
- ✅ 5 sample products
- ✅ 1 demo user account (email: demo@example.com)
- ✅ Proper indexes and constraints

---

## Step 3: Application Configuration

### 3.1 Update config/config.php

Open `config/config.php` and verify/update:

```php
// Database Settings
define('DB_HOST','localhost');
define('DB_USER','root');
define('DB_PASS','');              // Your MySQL password
define('DB_NAME','online_store');

// Application URLs
define('APP_NAME', 'Online Store');
define('APP_URL', 'http://localhost/online_store_mvc');
define('CURRENCY', 'PHP');
```

---

## Step 4: PayMongo Setup

### 4.1 Create PayMongo Account

1. Go to https://dashboard.paymongo.com/
2. Sign up for a free account
3. Verify your email

### 4.2 Get API Keys

1. Log in to PayMongo Dashboard
2. Go to **Settings** → **API Keys**
3. You'll see:
   - **Secret Key** (starts with `sk_test_`)
   - **Public Key** (starts with `pk_test_`)

### 4.3 Add Keys to config/config.php

```php
// PayMongo Configuration
define('PAYMONGO_SECRET_KEY', 'sk_test_YOUR_SECRET_KEY_HERE');
define('PAYMONGO_PUBLIC_KEY', 'pk_test_YOUR_PUBLIC_KEY_HERE');
define('PAYMONGO_API_URL', 'https://api.paymongo.com/v1');
```

**Example:**
```php
define('PAYMONGO_SECRET_KEY', 'sk_test_4eC39HqLyjWDarhhPMGP');
define('PAYMONGO_PUBLIC_KEY', 'pk_test_51HzC4AEo8gzHVQdRpOdU');
```

---

## Step 5: Apache Configuration

### 5.1 Enable mod_rewrite

1. Open `C:\xampp\apache\conf\httpd.conf`
2. Find: `#LoadModule rewrite_module modules/mod_rewrite.so`
3. Remove the `#` at the beginning
4. Save the file
5. Restart Apache

### 5.2 Verify .htaccess

Check that `.htaccess` exists in your project root with proper rewrite rules:

```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteBase /online_store_mvc/
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteRule ^(.*)$ public/index.php?routeRequest=$1 [QSA,L]
</IfModule>
```

---

## Step 6: Logs Directory

Create a `logs` folder in your project root:

```bash
mkdir C:\xampp\htdocs\online_store_mvc\logs
```

This folder stores error logs and webhook information.

---

## Step 7: Test the Application

### 7.1 Start XAMPP

1. Open XAMPP Control Panel
2. Start **Apache**
3. Start **MySQL**

### 7.2 Access the Application

Open your browser and go to:

```
http://localhost/online_store_mvc/
```

You should see the **Online Store** with 5 sample products.

### 7.3 Test the Flow

1. **Add Products to Cart**
   - Click on a product
   - Enter quantity
   - Click "Add to Cart"

2. **View Cart**
   - Click "View Cart" at the top
   - See your items and total

3. **Checkout**
   - Click "Proceed to Checkout"
   - Enter your email
   - Select payment method (GCash or Card)
   - Enter shipping address
   - Click "Proceed to Payment"

4. **Test Payment**
   - You'll be redirected to PayMongo
   - Use test credentials (see below)
   - Complete the payment

---

## Test Credentials

### Test Card (Visa/Mastercard)

```
Card Number:  4242 4242 4242 4242
CVC:          Any 3 digits (e.g., 123)
Expiry:       Any future date (e.g., 12/25)
Cardholder:   Any name
```

### Test GCash

PayMongo will provide a test OTP flow. In test mode:
```
Phone:        Any Philippine number
OTP:          Will be auto-accepted in test environment
```

---

## File Permissions

Ensure proper file permissions:

```bash
# Logs directory (writable)
chmod 755 logs/

# Config file (readable)
chmod 644 config/config.php

# Public folder (readable)
chmod 755 public/
```

---

## Troubleshooting

### Problem: "Page not found" error

**Solution:**
- Ensure mod_rewrite is enabled
- Check .htaccess is in project root
- Verify APP_URL in config.php matches your URL

### Problem: Database connection failed

**Solution:**
- Verify MySQL is running
- Check database credentials in config.php
- Ensure `online_store` database exists
- Check user has proper permissions

### Problem: PayMongo payment fails

**Solution:**
- Verify API keys in config.php are correct
- Check cURL is enabled: `php -m | grep curl`
- Look for errors in `logs/error.log`
- Ensure you're using test credentials
- Verify webhook URL is publicly accessible

### Problem: Images not loading

**Solution:**
- Create `public/assets/images/` folder
- Check file paths in product views
- Upload images to the folder

### Problem: Session not persisting

**Solution:**
- Ensure PHP session save path is writable
- Check session settings in config.php
- Verify browser accepts cookies

---

## Managing Products

### Add a New Product

Connect to MySQL and run:

```sql
INSERT INTO products (name, description, price, stock, image_url)
VALUES (
    'Product Name',
    'Product Description',
    1999.00,
    100,
    '/assets/images/product.jpg'
);
```

### Update Product

```sql
UPDATE products 
SET price = 2499.00, stock = 50 
WHERE id = 1;
```

### View All Products

```sql
SELECT * FROM products ORDER BY id DESC;
```

---

## Webhook Configuration (Advanced)

### Enable Webhooks

1. Go to PayMongo Dashboard
2. Navigate to **Webhooks**
3. Add endpoint:
   ```
   https://yourdomain.com/online_store_mvc/webhook/paymongo
   ```

4. Subscribe to events:
   - `payment.success`
   - `payment.failed`
   - `checkout_session.payment_succeeded`
   - `checkout_session.expired`

### Testing Webhooks Locally

Use ngrok to expose local server:

```bash
# Install ngrok from https://ngrok.com/
ngrok http 80

# Your public URL: https://abc123.ngrok.io
# Webhook URL: https://abc123.ngrok.io/online_store_mvc/webhook/paymongo
```

---

## Security Best Practices

✅ **Do:**
- Use environment variables for API keys
- Enable HTTPS in production
- Validate all inputs
- Hash passwords (already done)
- Log all transactions
- Monitor error logs regularly

❌ **Don't:**
- Commit API keys to version control
- Show error details to users
- Store card data (PayMongo handles this)
- Use default credentials in production
- Skip input validation

---

## Production Deployment

### Before Going Live:

1. **Change API Keys**
   - Switch from test keys to live keys
   - Update in config.php

2. **Update URLs**
   - Change APP_URL to your domain
   - Update webhook URLs

3. **Enable Security**
   - Force HTTPS
   - Set secure session cookies
   - Enable CSRF protection

4. **Database Backup**
   - Export database regularly
   - Test restore procedures

5. **Monitor Logs**
   - Check error logs daily
   - Review transaction logs
   - Monitor failed payments

6. **Set Up Email Notifications**
   - Order confirmation emails
   - Payment failure alerts
   - Admin notifications

---

## Support & Resources

- **PayMongo Docs:** https://developers.paymongo.com/
- **PHP Documentation:** https://www.php.net/manual/
- **MySQL Documentation:** https://dev.mysql.com/doc/
- **PayMongo Help:** support@paymongo.com

---

## Next Steps

After setup:

1. ✅ Test with sample products
2. ✅ Verify PayMongo integration
3. ✅ Add your own products
4. ✅ Customize branding
5. ✅ Test payment flow thoroughly
6. ✅ Deploy to production

---

**Need Help?**
- Check the **README.md** for detailed documentation
- Review **logs/error.log** for errors
- Verify all configuration settings
- Test with sample data first

**Version:** 1.0  
**Last Updated:** March 2026  
**Status:** Production Ready ✅
