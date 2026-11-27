-- SQL migration for simulated (demo) payment system
-- Database: gsrtc_db
-- Safe to run without modifying existing tables or records.

CREATE TABLE IF NOT EXISTS `payment_master` (
  `payment_id` int(15) NOT NULL AUTO_INCREMENT,
  `booking_id` int(25) DEFAULT NULL,
  `user_id` int(15) NOT NULL,
  `transaction_id` varchar(64) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `payment_details` varchar(100) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_status` varchar(20) NOT NULL,
  `payment_date` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`payment_id`),
  UNIQUE KEY `uq_transaction_id` (`transaction_id`),
  KEY `idx_booking_id` (`booking_id`),
  KEY `idx_user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
