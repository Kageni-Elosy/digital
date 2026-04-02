-- Add farmer_name column to deliveries table
-- Run this in phpMyAdmin if the column doesn't exist

ALTER TABLE deliveries ADD COLUMN farmer_name VARCHAR(150) AFTER farmer_id;

-- Alternative: If you want to backup and recreate
-- ALTER TABLE deliveries DROP COLUMN farmer_name;
-- ALTER TABLE deliveries ADD COLUMN farmer_name VARCHAR(150) AFTER farmer_id;
