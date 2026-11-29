-- Run this if you're seeing:
-- "Base table or view not found: 1146 Table 'travelplanner.payments' doesn't exist"
-- (or the same error for 'feedback').
--
-- This does NOT drop or touch any existing table/data — it only creates
-- these two tables if they're missing. Safe to run any time.

USE travelplanner;

CREATE TABLE IF NOT EXISTS payments (
    payment_id      INT AUTO_INCREMENT PRIMARY KEY,
    booking_id      INT NOT NULL,
    payment_method  VARCHAR(40) NOT NULL,
    transaction_id  VARCHAR(60) NOT NULL,
    amount          DECIMAL(12,2) NOT NULL,
    payment_date    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    payment_status  VARCHAR(20) DEFAULT 'Success',
    FOREIGN KEY (booking_id) REFERENCES bookings(booking_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS feedback (
    feedback_id  INT AUTO_INCREMENT PRIMARY KEY,
    user_id      INT NOT NULL,
    booking_id   INT NOT NULL,
    rating       INT DEFAULT 5,
    comment      TEXT,
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (booking_id) REFERENCES bookings(booking_id) ON DELETE CASCADE
) ENGINE=InnoDB;
