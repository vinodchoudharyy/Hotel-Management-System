-- Run ये queries अपने MySQL में अगर payment table में ये columns नहीं हैं

ALTER TABLE payment ADD COLUMN razorpay_payment_id VARCHAR(255) DEFAULT NULL;
ALTER TABLE payment ADD COLUMN razorpay_order_id VARCHAR(255) DEFAULT NULL;  
ALTER TABLE payment ADD COLUMN payment_status VARCHAR(50) DEFAULT 'PENDING';
ALTER TABLE payment ADD COLUMN payment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP;
