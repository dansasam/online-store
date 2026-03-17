# 📌 File Directory & Quick Start

## Project Root: `c:\xampp\htdocs\online_store_mvc\`

### 📁 Directory Structure

```
online_store_mvc/
│
├── 📂 app/                          [Application Code]
│   ├── 📂 controllers/              [6 Controllers]
│   │   ├── ProductController.php    (Browse products)
│   │   ├── CartController.php       (Shopping cart)
│   │   ├── CheckoutController.php   (Payment processing)
│   │   ├── OrderController.php      (Order details)
│   │   ├── AuthController.php       (User authentication)
│   │   └── WebhookController.php    (PayMongo webhooks)
│   │
│   ├── 📂 models/                   [5 Models]
│   │   ├── Product.php              (Product operations)
│   │   ├── Cart.php                 (Cart management)
│   │   ├── Order.php                (Order operations)
│   │   ├── User.php                 (User management)
│   │   └── PaymentGateway.php       (PayMongo integration)
│   │
│   └── 📂 views/                    [5 View Templates]
│       ├── 📂 products/
│       │   └── index.php            (Product listing)
│       ├── 📂 cart/
│       │   └── cart.php             (Shopping cart)
│       ├── 📂 checkout/
│       │   └── checkout.php         (Checkout form)
│       └── 📂 orders/
│           ├── success.php          (Order confirmation)
│           └── cancel.php           (Payment cancelled)
│
├── 📂 config/                       [Configuration]
│   └── config.php                   (Database & PayMongo setup)
│
├── 📂 public/                       [Public Web Root]
│   ├── index.php                    (Front controller & router)
│   └── 📂 assets/
│       └── images/                  (Product images)
│
├── 📂 logs/                         [Application Logs]
│   └── error.log                    (Error logging)
│
├── 📋 Documentation Files
│   ├── README.md                    ⭐ START HERE - Main documentation
│   ├── SETUP_GUIDE.md               📖 Installation & configuration guide
│   ├── QUICK_REFERENCE.md           ⚡ Quick lookup for common tasks
│   ├── PAYMONGO_INTEGRATION.md      💳 Payment API documentation
│   ├── IMPLEMENTATION_COMPLETE.md   ✅ Project summary
│   ├── LAUNCH_CHECKLIST.md          📋 Pre-launch verification
│   └── FILE_DIRECTORY.md            📍 This file
│
├── Database
│   └── database.sql                 (Schema & sample data)
│
└── Apache
    └── .htaccess                    (URL rewriting rules)
```

---

## 🎯 Quick Navigation

### I Want To...

#### **Start Using the App**
1. Read: `README.md` (sections 1-4)
2. Read: `SETUP_GUIDE.md` (all sections)
3. Import: `database.sql`
4. Configure: `config/config.php`
5. Open: `http://localhost/online_store_mvc/`

#### **Understand the Architecture**
1. Read: `README.md` (section: Project Structure)
2. Check: `app/controllers/` folder
3. Check: `app/models/` folder
4. Check: `app/views/` folder

#### **Integrate PayMongo**
1. Read: `SETUP_GUIDE.md` (Step 4)
2. Read: `PAYMONGO_INTEGRATION.md` (all sections)
3. Get keys: https://dashboard.paymongo.com/
4. Update: `config/config.php` with keys

#### **Test the Application**
1. Use test data in `SETUP_GUIDE.md`
2. Add products to cart
3. Proceed to checkout
4. Use test card: `4242 4242 4242 4242`
5. See: Success page

#### **Debug Issues**
1. Check: `logs/error.log`
2. Check: Browser console (F12)
3. Read: `QUICK_REFERENCE.md` (Troubleshooting section)
4. Check: `SETUP_GUIDE.md` (Common issues)

#### **Prepare for Launch**
1. Complete: `LAUNCH_CHECKLIST.md`
2. Read: `README.md` (Security section)
3. Update: `config/config.php` with live keys
4. Test: All payment methods
5. Monitor: Logs for 48 hours

#### **Add New Products**
1. Open: phpMyAdmin
2. Insert: Into products table
3. Verify: On product page
4. See: `QUICK_REFERENCE.md` → Common Tasks

---

## 📚 Documentation Files

### README.md (200+ lines)
**What:** Complete project documentation  
**When:** First time setup & reference  
**Content:**
- Project overview
- Features list
- Installation step-by-step
- Database schema
- API routes
- Security guidelines
- Troubleshooting FAQ

📌 **Start here** for understanding the project

### SETUP_GUIDE.md (300+ lines)
**What:** Detailed installation guide  
**When:** During initial setup  
**Content:**
- Prerequisites
- 7-step installation
- Configuration instructions
- PayMongo setup
- Apache setup
- Testing the app
- Troubleshooting

📌 **Use this** to set up your local development environment

### QUICK_REFERENCE.md (200+ lines)
**What:** Quick lookup & cheat sheet  
**When:** When you need quick answers  
**Content:**
- Common tasks
- SQL queries
- Configuration options
- Troubleshooting
- Testing guide
- Performance tips
- Useful commands

📌 **Bookmark this** for daily reference

### PAYMONGO_INTEGRATION.md (400+ lines)
**What:** Payment gateway technical docs  
**When:** Implementing payment features  
**Content:**
- API endpoints
- Webhook events
- Payment flow diagram
- Error handling
- Testing credentials
- Security best practices
- Production migration

📌 **Study this** for payment integration details

### IMPLEMENTATION_COMPLETE.md
**What:** Project completion summary  
**When:** To see what's been built  
**Content:**
- Feature checklist (40+ items)
- Component status
- What's ready to use
- Next steps
- Enhancement ideas
- Quality assurance

📌 **Review this** to see all completed work

### LAUNCH_CHECKLIST.md (200+ lines)
**What:** Pre-launch verification checklist  
**When:** Before going to production  
**Content:**
- 8 phases of verification
- 100+ checkpoints
- Deployment steps
- Launch readiness scorecard
- Post-launch monitoring
- Emergency contacts

📌 **Complete this** before launching to production

### FILE_DIRECTORY.md
**What:** This file - file structure guide  
**When:** To find what you need  
**Content:**
- Directory tree
- Quick navigation
- File descriptions
- Where to find things
- Document purposes

---

## 🗂️ File Descriptions

### Core Application Files

| File | Purpose | Size | Lines | Edit? |
|------|---------|------|-------|-------|
| config/config.php | Settings & credentials | 1.2K | 40 | ✅ Update |
| public/index.php | Router & dispatcher | 2.1K | 80 | ⚠️ Be careful |
| app/models/Product.php | Product operations | 1.2K | 30 | 🔒 Stable |
| app/models/Cart.php | Cart management | 1.2K | 50 | 🔒 Stable |
| app/models/Order.php | Order operations | 4.5K | 155 | 🔒 Stable |
| app/models/User.php | User management | 4.1K | 141 | 🔒 Stable |
| app/models/PaymentGateway.php | PayMongo API | 6.7K | 220 | 🔒 Stable |

### Controllers

| File | Purpose | Size | Lines | Calls |
|------|---------|------|-------|-------|
| ProductController.php | Browse products | 0.5K | 15 | Product model |
| CartController.php | Cart operations | 2.0K | 70 | Cart, Product models |
| CheckoutController.php | Payment processing | 6.2K | 210 | Order, PaymentGateway |
| OrderController.php | Order display | 0.5K | 20 | Order model |
| AuthController.php | User authentication | 2.8K | 95 | User model |
| WebhookController.php | PayMongo webhooks | 7.6K | 260 | Order model |

### Views  

| File | Purpose | Size | Lines | HTML? |
|------|---------|------|-------|-------|
| products/index.php | Product listing | 7.2K | 180 | ✅ Responsive |
| cart/cart.php | Shopping cart | 8.6K | 210 | ✅ Responsive |
| checkout/checkout.php | Checkout form | 12.6K | 340 | ✅ Responsive |
| orders/success.php | Order confirmation | 10.4K | 315 | ✅ Responsive |
| orders/cancel.php | Payment cancelled | 4.3K | 130 | ✅ Responsive |

### Database

| File | Purpose | Size |
|------|---------|------|
| database.sql | Schema & data | 4.2K |

---

## 🔧 Configuration Reference

### config/config.php Location
```
C:\xampp\htdocs\online_store_mvc\config\config.php
```

### Essential Settings to Update
```php
// Database
DB_HOST = 'localhost'
DB_USER = 'root'
DB_PASS = 'your_password'
DB_NAME = 'online_store'

// PayMongo (Get from dashboard)
PAYMONGO_SECRET_KEY = 'sk_test_...'
PAYMONGO_PUBLIC_KEY = 'pk_test_...'

// Application
APP_URL = 'http://localhost/online_store_mvc'
CURRENCY = 'PHP'
```

---

## 🚀 Getting Started (5 Steps)

### Step 1: Read Documentation (5 min)
```
Open: README.md
Skim: First 3 sections
```

### Step 2: Setup Database (5 min)
```
Open: phpMyAdmin
Import: database.sql
```

### Step 3: Configure App (5 min)
```
Edit: config/config.php
Add: PayMongo API keys
```

### Step 4: Enable URLs (5 min)
```
Edit: httpd.conf
Enable: mod_rewrite
Restart: Apache
```

### Step 5: Test It! (5 min)
```
Open: http://localhost/online_store_mvc/
Try: Add to cart → Checkout
Done! ✅
```

**Total Time: ~25 minutes**

---

## 💡 Pro Tips

📌 **Tip 1:** Read README.md first - it explains everything

📌 **Tip 2:** Use test credentials (in SETUP_GUIDE.md) before using real cards

📌 **Tip 3:** Monitor logs/error.log when testing

📌 **Tip 4:** Backup your database regularly

📌 **Tip 5:** Get PayMongo keys from free test account first

📌 **Tip 6:** Use QUICK_REFERENCE.md for fast lookups

📌 **Tip 7:** Complete LAUNCH_CHECKLIST.md before going live

---

## 📞 Finding Help

| Issue | File to Read | Section |
|-------|--------------|---------|
| Installation stuck | SETUP_GUIDE.md | Troubleshooting |
| PayMongo not working | PAYMONGO_INTEGRATION.md | Troubleshooting |
| Need quick answer | QUICK_REFERENCE.md | Table of contents |
| Before launching | LAUNCH_CHECKLIST.md | All phases |
| Want examples | PAYMONGO_INTEGRATION.md | Code examples |
| Database questions | README.md | Database Schema |
| Performance issues | QUICK_REFERENCE.md | Performance Tips |

---

## ✅ Key Metrics

| Metric | Value |
|--------|-------|
| Total Controllers | 6 |
| Total Models | 5 |
| Total Views | 5 |
| Database Tables | 6 |
| Documentation Pages | 7 |
| Total Code Lines | 2,000+ |
| Total Documentation Lines | 1,500+ |
| Setup Time | ~25 minutes |
| Features Implemented | 40+ |

---

## 🎓 Learning Path

1. **Start:** README.md (overview)
2. **Setup:** SETUP_GUIDE.md (installation)
3. **Explore:** File structure (understanding)
4. **Code:** Controllers & Models (logic)
5. **Design:** Views & Forms (UI)
6. **Payment:** PAYMONGO_INTEGRATION.md (payments)
7. **Deploy:** LAUNCH_CHECKLIST.md (production)
8. **Reference:** QUICK_REFERENCE.md (daily use)

---

## 🔍 Quick File Search

**Looking for...:**

| Item | File Location |
|------|---------------|
| Database setup | database.sql |
| API credentials | config/config.php |
| Product list code | app/models/Product.php |
| Cart logic | app/models/Cart.php |
| Payment API | app/models/PaymentGateway.php |
| Product page | app/views/products/index.php |
| Cart page | app/views/cart/cart.php |
| Checkout form | app/views/checkout/checkout.php |
| Order confirmation | app/views/orders/success.php |
| Router | public/index.php |
| Setup steps | SETUP_GUIDE.md |
| API docs | PAYMONGO_INTEGRATION.md |
| Quick answers | QUICK_REFERENCE.md |

---

## 📋 Documentation Checklist

- ✅ README.md - Main documentation (200+ lines)
- ✅ SETUP_GUIDE.md - Setup guide (300+ lines)
- ✅ QUICK_REFERENCE.md - Quick lookups (200+ lines)
- ✅ PAYMONGO_INTEGRATION.md - API docs (400+ lines)
- ✅ IMPLEMENTATION_COMPLETE.md - Project summary
- ✅ LAUNCH_CHECKLIST.md - Pre-launch (200+ lines)
- ✅ FILE_DIRECTORY.md - This file

**Total: 1,500+ lines of documentation**

---

## 🎯 Next Action

**Based on where you are:**

- ❌ Haven't read docs? → Start with **README.md**
- ❌ Need to set up? → Use **SETUP_GUIDE.md**
- ❌ Looking for answer? → Check **QUICK_REFERENCE.md**
- ❌ Payment issues? → Read **PAYMONGO_INTEGRATION.md**
- ❌ Going live? → Complete **LAUNCH_CHECKLIST.md**
- ❌ Lost? → This file

---

**Version:** 1.0  
**Last Updated:** March 2026  
**Status:** Complete & Ready ✅

🚀 **You're all set! Start building!**
