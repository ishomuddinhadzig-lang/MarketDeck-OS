<?php
/**
 * Database Migration Script
 * Add email column to users table if it doesn't exist
 * Run this if you have an existing database
 */

require_once 'config/database.php';

echo "Starting database migration...\n\n";

try {
    // Check if email column exists
    $check_email = $conn->query("SHOW COLUMNS FROM users LIKE 'email'");
    
    if ($check_email->rowCount() == 0) {
        echo "Adding email column to users table...\n";
        
        $conn->exec("ALTER TABLE users ADD COLUMN email VARCHAR(100) UNIQUE AFTER id");
        
        // Update existing users with placeholder emails
        $conn->exec("UPDATE users SET email = CONCAT('user', id, '@marketdeck.local') WHERE email IS NULL");
        
        // Make email NOT NULL after updating
        $conn->exec("ALTER TABLE users MODIFY email VARCHAR(100) NOT NULL UNIQUE");
        
        echo "✓ Email column added successfully\n";
    } else {
        echo "✓ Email column already exists\n";
    }
    
    echo "\n✓ Migration completed successfully!\n";
    echo "\nNote: For security, please update the placeholder emails for existing users.\n";
    
} catch (Exception $e) {
    echo "✗ Migration failed: " . $e->getMessage() . "\n";
    exit(1);
}
?>
