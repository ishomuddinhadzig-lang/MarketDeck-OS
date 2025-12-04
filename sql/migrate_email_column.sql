-- ============================================
-- MarketDeck v2.1 - Database Migration
-- Add Email Column to Existing Database
-- ============================================

-- Check database
USE db_marketdeck;

-- Step 1: Add email column if it doesn't exist
-- This will add email column after id with UNIQUE constraint
ALTER TABLE users 
ADD COLUMN email VARCHAR(100) UNIQUE AFTER id;

-- Step 2: Generate placeholder emails for existing users
-- Replace with actual emails as needed
UPDATE users 
SET email = CONCAT('user', id, '@marketdeck.local') 
WHERE email IS NULL;

-- Step 3: Update admin email (if you have an admin user)
UPDATE users 
SET email = 'admin@marketdeck.com' 
WHERE username = 'admin' AND role = 'admin';

-- Step 4: Make email NOT NULL and UNIQUE
ALTER TABLE users 
MODIFY email VARCHAR(100) NOT NULL UNIQUE;

-- ============================================
-- Verification - Run these to check
-- ============================================

-- Check structure
DESCRIBE users;

-- Check all users
SELECT id, email, username, role FROM users;

-- ============================================
-- Manual Email Updates (Optional)
-- ============================================
-- If you want to update specific user emails, run:
-- UPDATE users SET email = 'your@email.com' WHERE username = 'username';
-- UPDATE users SET email = 'admin@yourdomain.com' WHERE role = 'admin';

-- ============================================
-- After Running This:
-- ============================================
-- 1. Test login dengan email
-- 2. Change password admin jika perlu
-- 3. Clear session/cookies
-- 4. Ready to use email-based authentication
