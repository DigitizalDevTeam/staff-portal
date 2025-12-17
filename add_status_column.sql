-- Add status column to applications table
-- Run this SQL query directly in your production database

ALTER TABLE `applications` 
ADD COLUMN `status` VARCHAR(255) DEFAULT 'pending' 
AFTER `resume`;

-- Update existing records to have 'pending' status
UPDATE `applications` 
SET `status` = 'pending' 
WHERE `status` IS NULL OR `status` = '';

