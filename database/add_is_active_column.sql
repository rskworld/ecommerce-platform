-- E-commerce Platform - rskworld.in
-- Add missing is_active column to products (run this if you get "Unknown column 'p.is_active'").
-- Author: Molla Samser (Founder - RSK World) | Year: 2026

ALTER TABLE products ADD COLUMN is_active TINYINT(1) DEFAULT 1 AFTER image;
UPDATE products SET is_active = 1 WHERE is_active IS NULL;
