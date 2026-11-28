-- Migration: 001_add_depo_approval_status.sql
-- Database: gsrtc_db
-- Purpose:
--   1. Adds dm_status column to depo_manager so public Depo Manager registrations
--      enter 'PENDING' status and require explicit Administrator approval before login.
--   2. Pre-existing Depo Manager accounts default to 'APPROVED' so existing logins work.
--   3. Adds helpful lookup indexes for email and booking user queries (MariaDB 10.4+ safe).

ALTER TABLE `depo_manager`
  ADD COLUMN IF NOT EXISTS `dm_status` VARCHAR(20) NOT NULL DEFAULT 'APPROVED';

ALTER TABLE `depo_manager`
  ADD INDEX IF NOT EXISTS `idx_dm_email` (`dm_email`),
  ADD INDEX IF NOT EXISTS `idx_dm_status` (`dm_status`);

ALTER TABLE `user_master`
  ADD INDEX IF NOT EXISTS `idx_user_email` (`user_email`);

ALTER TABLE `booking_master`
  ADD INDEX IF NOT EXISTS `idx_booking_user_id` (`user_id`);
