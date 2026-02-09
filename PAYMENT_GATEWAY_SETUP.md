# Payment Gateway Integration - Razorpay

## Overview
Your Hotel Management System is now integrated with **Razorpay Payment Gateway** for secure online payments.

## Features Implemented

### 1. **Payment Gateway Configuration**
- **File**: [`config.php`](config.php)
- Razorpay API credentials are configured:
  - `RAZORPAY_KEY_ID`: Test key for development
  - `RAZORPAY_SECRET`: Secret key for API authentication

### 2. **Booking Management with Payment**
- **File**: [`admin/roombook.php`](admin/roombook.php)
- Added "Payment" column in booking table
- Shows "Pay Now" button for unpaid bookings
- Shows "Paid" badge for completed payments
- Payment status is linked to each booking

### 3. **Checkout Page**
- **File**: [`admin/checkout.php`](admin/checkout.php)
- Beautiful payment interface with booking details
- Automatic calculation of total amount based on:
  - Room type pricing
  - Bed type pricing
  - Meal plan pricing
  - Number of days
  - Number of rooms
- Integrated Razorpay checkout modal

### 4. **Payment Processing**
- **File**: [`admin/process-payment.php`](admin/process-payment.php)
- Creates Razorpay order via API
- Generates unique order ID
- Returns order details for payment gateway

### 5. **Payment Verification**
- **File**: [`admin/verify-payment.php`](admin/verify-payment.php)
- Verifies payment signature for security
- Stores payment details in database
- Updates booking status to "Confirm"
- Records transaction details

## Pricing Structure

### Room Types
- **Superior Room**: ₹3,000 per night
- **Deluxe Room**: ₹2,500 per night
- **Guest House**: ₹2,000 per night
- **Single Room**: ₹1,500 per night

### Bed Types
- **Single**: ₹500 per night
- **Double**: ₹1,000 per night
- **Triple**: ₹1,500 per night
- **Quad**: ₹2,000 per night
- **None**: ₹0

### Meal Plans
- **Room only**: ₹0
- **Breakfast**: ₹500 per day
- **Half Board**: ₹1,000 per day
- **Full Board**: ₹1,500 per day

**Total Calculation**: (Room Price + Bed Price + Meal Price) × Number of Days × Number of Rooms

## How to Use

### For Customers:
1. Make a booking from the booking form
2. View bookings in the booking table
3. Click "Pay Now" button next to your booking
4. Review booking details and total amount
5. Click "Pay Now with Razorpay"
6. Complete payment using:
   - Credit/Debit Card
   - Net Banking
   - UPI
   - Wallets
7. Payment confirmation and redirect to bookings

### For Admins:
1. View all bookings in [`admin/roombook.php`](admin/roombook.php)
2. Check payment status (Paid/Unpaid)
3. View payment details in [`admin/payment.php`](admin/payment.php)
4. Confirmed bookings show "Confirm" status

## Database Tables

### `roombook` Table
Stores booking information:
- Guest details (Name, Email, Phone, Country)
- Room details (RoomType, Bed, NoofRoom, Meal)
- Dates (cin, cout, nodays)
- Status (stat)

### `payment` Table
Stores payment information:
- Booking reference (id)
- Payment breakdown (roomtotal, bedtotal, mealtotal, finaltotal)
- Razorpay details (razorpay_payment_id, razorpay_order_id)
- Payment status (payment_status)

## Security Features

1. **Signature Verification**: All payments are verified using HMAC SHA256 signature
2. **Secure API**: Uses HTTPS for all API communications
3. **Test Mode**: Currently using test credentials for development
4. **SQL Injection Protection**: Should implement prepared statements (recommended upgrade)

## Going Live

### Steps to activate live payments:

1. **Create Razorpay Account**:
   - Visit https://razorpay.com
   - Sign up for a business account
   - Complete KYC verification

2. **Get Live API Keys**:
   - Login to Razorpay Dashboard
   - Go to Settings → API Keys
   - Generate Live API Keys

3. **Update Configuration**:
   - Open [`config.php`](config.php)
   - Replace test keys with live keys:
   ```php
   define('RAZORPAY_KEY_ID', 'rzp_live_YOUR_KEY_ID');
   define('RAZORPAY_SECRET', 'YOUR_LIVE_SECRET_KEY');
   ```

4. **Test Thoroughly**:
   - Test with small amounts first
   - Verify payment flow
   - Check database entries
   - Confirm email notifications (if implemented)

## Testing

### Test Card Details (Razorpay Test Mode):
- **Card Number**: 4111 1111 1111 1111
- **CVV**: Any 3 digits
- **Expiry**: Any future date
- **Name**: Any name

### Test UPI:
- **UPI ID**: success@razorpay

## Support

For Razorpay integration issues:
- Documentation: https://razorpay.com/docs/
- Support: https://razorpay.com/support/

## Files Modified/Created

1. ✅ [`config.php`](config.php) - Added Razorpay credentials
2. ✅ [`admin/roombook.php`](admin/roombook.php) - Added payment column and Pay Now button
3. ✅ [`admin/checkout.php`](admin/checkout.php) - Payment checkout page
4. ✅ [`admin/process-payment.php`](admin/process-payment.php) - Payment processing
5. ✅ [`admin/verify-payment.php`](admin/verify-payment.php) - Payment verification
6. ✅ `PAYMENT_GATEWAY_SETUP.md` - This documentation

## Next Steps (Recommended)

1. **Email Notifications**: Send payment confirmation emails
2. **Invoice Generation**: Auto-generate PDF invoices
3. **Refund System**: Implement refund functionality
4. **Payment History**: Detailed payment history for customers
5. **Security**: Implement prepared statements for SQL queries
6. **Webhooks**: Set up Razorpay webhooks for payment status updates

---

**Status**: ✅ Payment Gateway Successfully Integrated
**Last Updated**: 2026-02-09
