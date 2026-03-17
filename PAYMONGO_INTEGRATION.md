# PayMongo Integration Documentation

## Overview

This document details the PayMongo payment gateway integration in the e-commerce store.

## Architecture

```
┌─────────────────────────────────────────────────────────────┐
│                      Customer Browser                        │
└────────┬────────────────────────────────────────────┬────────┘
         │                                            │
         │ Add to Cart / Checkout                   │ Return from Payment
         ▼                                            ▼
┌──────────────────────────┐                ┌──────────────────────┐
│   Online Store App       │                │   PayMongo Checkout  │
│  - Browse Products      │                │  - Process Payment   │
│  - Manage Cart          │                │  - Collect Card Info │
│  - Checkout             │                │  - Handle GCash      │
│  - Create Orders        │                └──────────────────────┘
└────────┬─────────────────┘    Pay Link         ▲
         │                      ─────────────────┘
         │ Webhook Notification
         ▼
┌──────────────────────────┐
│    PayMongo Webhook      │
│  - Payment Success       │
│  - Payment Failed        │
│  - Session Expiration    │
└──────────────────────────┘
```

## API Endpoints

### 1. Create Checkout Session

**Purpose:** Initialize a payment session and get checkout URL

**Request:**
```php
POST /v1/checkout_sessions
Authorization: Basic <base64(SECRET_KEY:)>
Content-Type: application/json

{
    "data": {
        "attributes": {
            "line_items": [
                {
                    "name": "Order #123",
                    "amount": 299900,  // in cents
                    "currency": "PHP",
                    "quantity": 1,
                    "description": "2 items"
                }
            ],
            "payment_method_types": ["gcash", "card"],
            "success_url": "https://yourdomain.com/orders/success/123",
            "cancel_url": "https://yourdomain.com/orders/cancel/123"
        }
    }
}
```

**Response:**
```json
{
    "data": {
        "id": "cs_v0LAA7oZXkVYx",
        "type": "checkout_session",
        "attributes": {
            "checkout_url": "https://checkout.paymongo.com/pay/cs_v0LAA7oZXkVYx",
            "status": "active",
            "line_items": [...],
            "payment_method_types": ["gcash", "card"],
            "success_url": "...",
            "cancel_url": "..."
        }
    }
}
```

### 2. Retrieve Checkout Session

**Purpose:** Get current status of a checkout session

**Request:**
```php
GET /v1/checkout_sessions/{SESSION_ID}
Authorization: Basic <base64(SECRET_KEY:)>
```

**Response:**
```json
{
    "data": {
        "id": "cs_v0LAA7oZXkVYx",
        "attributes": {
            "status": "completed",  // or: active, expired
            "payment": {
                "id": "pay_v0LATKbKy51v3"
            }
        }
    }
}
```

### 3. Retrieve Payment

**Purpose:** Get payment details and verify transaction

**Request:**
```php
GET /v1/payments/{PAYMENT_ID}
Authorization: Basic <base64(SECRET_KEY:)>
```

**Response:**
```json
{
    "data": {
        "id": "pay_v0LATKbKy51v3",
        "type": "payment",
        "attributes": {
            "amount": 299900,
            "currency": "PHP",
            "status": "paid",
            "source": {
                "id": "src_v0LATQvJlGJxT",
                "type": "gcash"  // or: card
            }
        }
    }
}
```

## Webhook Events

### Payment Success

**Event:** `payment.success`

**Payload:**
```json
{
    "data": {
        "type": "payment.success",
        "attributes": {
            "id": "pay_v0LATKbKy51v3",
            "amount": 299900,
            "currency": "PHP",
            "status": "paid",
            "source": {
                "id": "src_v0LATQvJlGJxT",
                "type": "gcash"
            }
        }
    }
}
```

### Payment Failed

**Event:** `payment.failed`

**Payload:**
```json
{
    "data": {
        "type": "payment.failed",
        "attributes": {
            "id": "pay_v0LATKbKy51v3",
            "reason": "insufficient_funds",
            "source": {
                "type": "card"
            }
        }
    }
}
```

### Checkout Session Completed

**Event:** `checkout_session.payment_succeeded`

**Payload:**
```json
{
    "data": {
        "type": "checkout_session.payment_succeeded",
        "attributes": {
            "checkout_session_id": "cs_v0LAA7oZXkVYx",
            "payment_id": "pay_v0LATKbKy51v3",
            "payment_method": "gcash",
            "amount": 299900
        }
    }
}
```

## Implementation Details

### Authenticating Requests

PayMongo uses HTTP Basic Authentication:

```php
// Encode credentials
$credentials = base64_encode($secret_key . ':');

// Use in cURL
curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
curl_setopt($ch, CURLOPT_USERPWD, $secret_key . ":");
```

### Amount Format

Always send amounts in **cents**:

```php
$amount_in_php = 2999.00;
$amount_in_cents = (int)($amount_in_php * 100);  // 299900
```

### Webhook Signature Verification

PayMongo signs webhooks with HMAC-SHA256:

```php
// Received signature
$signature = $_SERVER['HTTP_X_PAYMONGO_SIGNATURE'];

// Get raw payload
$payload = file_get_contents('php://input');

// Compute signature
$computed = base64_encode(
    hash_hmac('sha256', $payload, $secret_key, true)
);

// Verify
if (hash_equals($computed, $signature)) {
    // Valid webhook
}
```

## Payment Flow

### Step 1: Customer Adds Items to Cart

```php
$_SESSION['cart'] = [
    1 => 2,  // Product 1, Quantity 2
    3 => 1   // Product 3, Quantity 1
];
```

### Step 2: Checkout Form Submission

```javascript
// checkout.php sends AJAX request
{
    "customer_email": "user@example.com",
    "payment_method": "gcash",
    "shipping_address": "123 Main St",
    "customer_phone": "09123456789"
}
```

### Step 3: Create Order in Database

```php
$order_id = $order->create(
    $user_id,
    $total_amount,
    $cart_items,
    $customer_email,
    $customer_phone,
    $shipping_address
);

// Order status: pending
```

### Step 4: Create PayMongo Checkout Session

```php
$result = $payment_gateway->createCheckoutSession(
    $order_id,
    $total_amount,
    "Order #" . $order_id,
    APP_URL . "/orders/success/" . $order_id,
    APP_URL . "/orders/cancel/" . $order_id,
    ['gcash']  // Selected payment method
);

// Returns checkout URL
```

### Step 5: Redirect to PayMongo

```javascript
window.location.href = result.checkout_url;
// User completes payment on PayMongo
```

### Step 6: PayMongo Webhook Notification

PayMongo sends webhook to `/webhook/paymongo`:

```php
// Verify signature
// Update order status
// Log transaction
```

### Step 7: Return to Store

```
Success: http://localhost/online_store_mvc/orders/success/123
Cancel:  http://localhost/online_store_mvc/orders/cancel/123
```

## Database Updates

### Order Status Transitions

```
pending 
    └─→ awaiting_payment (checkout created)
         └─→ completed (payment received)
         └─→ failed (payment failed)
         └─→ expired (session expired)
```

### Payment Transaction Record

When payment is confirmed:

```sql
INSERT INTO payment_transactions (
    order_id,
    payment_id,
    amount,
    currency,
    status,
    payment_method
) VALUES (
    123,
    'pay_v0LATKbKy51v3',
    2999.00,
    'PHP',
    'completed',
    'gcash'
);
```

## Error Handling

### HTTP Status Codes

| Code | Meaning | Action |
|------|---------|--------|
| 200 | Success | Process normally |
| 400 | Bad Request | Check parameters |
| 401 | Unauthorized | Verify API key |
| 404 | Not Found | Check resource ID |
| 500 | Server Error | Retry later |

### Common Errors

```php
// Invalid API key
"error": "Unauthorized"

// Missing required field
"error": "Missing required parameter: payment_method_types"

// Invalid amount
"error": "Amount must be greater than 0"

// Session expired
"error": "Session no longer available"
```

## Testing

### Test Mode

PayMongo provides a test environment with:
- Test API keys (prefix: `sk_test_` / `pk_test_`)
- Test cards and payment methods
- Non-live transactions
- Sandbox payments

### Test Scenarios

```php
// Successful payment
Card: 4242 4242 4242 4242
Result: Payment succeeds, webhook fires

// Failed payment
Card: 4000 0000 0000 0002
Result: Payment declined, webhook fires

// GCash payment
Prompt for OTP, auto-confirm in test mode

// Session expiration
No activity for 24 hours → session expires
```

## Security Considerations

### API Key Security

```php
// Good: Use environment variables
$secret = getenv('PAYMONGO_SECRET_KEY');

// Bad: Hardcode in files
define('PAYMONGO_SECRET', 'sk_test_...');

// Very Bad: Commit to Git
// .gitignore should include:
# .env
# config/config.php
```

### HTTPS Enforcement

```php
// In production, always use HTTPS
if (empty($_SERVER['HTTPS']) || $_SERVER['HTTPS'] === 'off') {
    header('Location: https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']);
    exit;
}
```

### Input Validation

```php
// Validate all inputs
$email = filter_var($input, FILTER_VALIDATE_EMAIL);
$amount = filter_var($amount, FILTER_VALIDATE_FLOAT);
$phone = preg_replace('/[^0-9+]/', '', $phone);
```

## Migration from Demo to Production

### 1. Get Production API Keys

1. Log in to PayMongo Dashboard
2. Switch from "Test" to "Live"
3. Copy Live API keys

### 2. Update Configuration

```php
// config/config.php
define('PAYMONGO_SECRET_KEY', 'sk_live_YOUR_LIVE_KEY');
define('PAYMONGO_PUBLIC_KEY', 'pk_live_YOUR_LIVE_KEY');
```

### 3. Update URLs

```php
define('APP_URL', 'https://yourdomain.com');
// Not: http://localhost/online_store_mvc
```

### 4. Enable HTTPS

Configure SSL certificate on server

### 5. Update Webhook Endpoints

```
https://yourdomain.com/webhook/paymongo
```

### 6. Test Thoroughly

- Test with real payment methods
- Verify all email notifications
- Monitor transaction logs
- Check webhook delivery

## Troubleshooting

### Webhook Not Received

**Check:**
1. Webhook URL is publicly accessible
2. Firewall allows inbound requests
3. X-Paymongo-Signature header present
4. Signature verification passes
5. Check webhook logs: `SELECT * FROM webhook_logs`

### Payment Not Updating

**Check:**
1. Order exists in database
2. Webhook was received
3. Payment ID matches
4. Order status set to `completed`
5. Review error logs: `logs/error.log`

### "Unauthorized" Error

**Check:**
1. API key is correct
2. Key has permission for operation
3. Not mixed test/live keys
4. Base64 encoding is correct

### Amount Mismatch

**Check:**
1. Converting to cents: `amount * 100`
2. Decimal precision maintained
3. Rounding errors avoided
4. Currency matches (PHP)

## Rate Limiting

PayMongo API has rate limits:
- 100 requests per minute
- Respect with exponential backoff

```php
// Implement retry logic
for ($i = 0; $i < 3; $i++) {
    $response = makeRequest($url, $data);
    if ($response['success']) break;
    sleep(2 ** $i);  // 2, 4, 8 seconds
}
```

## References

- [PayMongo API Docs](https://developers.paymongo.com/reference)
- [Checkout Session API](https://developers.paymongo.com/reference/checkout-session)
- [Webhooks Guide](https://developers.paymongo.com/guide/webhooks)
- [Test Data](https://developers.paymongo.com/reference/testing)

---

**Version:** 1.0  
**Last Updated:** March 2026
