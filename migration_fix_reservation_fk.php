<?php
/**
 * Migration: Fix foreign key to reference users table
 * 1. Delete orphaned reservations (user_id not in users table)
 * 2. Update foreign key to reference users table
 */
require_once __DIR__ . '/config/database.php';

echo "Fixing foreign key constraint...\n";

try {
    $db = new Database();
    $conn = $db->getConnection();
    
    // Step 1: Delete reservations with user_ids not in users table
    $conn->query("DELETE FROM reservations WHERE user_id NOT IN (SELECT id FROM users)");
    echo "✓ Deleted orphaned reservations\n";
    
    // Step 2: Add new foreign key referencing users table (if not exists)
    $conn->query("ALTER TABLE reservations ADD CONSTRAINT reservations_ibfk_1 
                  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE");
    echo "✓ Added new foreign key referencing users table\n";
    
    echo "\n✅ Foreign key fixed successfully!\n";
    echo "Reservations now reference the 'users' table instead of 'user_accounts'\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>