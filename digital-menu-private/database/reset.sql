-- Database Reset Script (Staging Only)
-- WARNING: This drops ALL tables and destroys all data.
-- Run this ONLY in staging environments.

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `audit_logs`;
DROP TABLE IF EXISTS `password_reset_tokens`;
DROP TABLE IF EXISTS `media_files`;
DROP TABLE IF EXISTS `qr_codes`;
DROP TABLE IF EXISTS `themes`;
DROP TABLE IF EXISTS `product_images`;
DROP TABLE IF EXISTS `products`;
DROP TABLE IF EXISTS `categories`;
DROP TABLE IF EXISTS `stores`;
DROP TABLE IF EXISTS `users`;

SET FOREIGN_KEY_CHECKS = 1;

-- Now re-run schema.sql and demo-seed.sql to restore clean state
