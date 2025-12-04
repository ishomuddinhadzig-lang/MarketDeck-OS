-- SIMPLE VERSION - Jalankan ini di phpMyAdmin
-- Copas ke tab SQL dan klik Go

USE db_marketdeck;

-- Tambah email column
ALTER TABLE users ADD COLUMN email VARCHAR(100) UNIQUE AFTER id;

-- Isi email untuk user yang existing
UPDATE users SET email = CONCAT('user', id, '@marketdeck.local') WHERE email IS NULL;

-- Update admin email
UPDATE users SET email = 'admin@marketdeck.com' WHERE username = 'admin';

-- Buat email wajib
ALTER TABLE users MODIFY email VARCHAR(100) NOT NULL UNIQUE;

-- Cek hasilnya
SELECT id, email, username, role FROM users;
