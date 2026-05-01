<?php
require_once __DIR__ . '/config/database.php';

echo "Creating reservations tables...\n";

try {
    $db = new Database();
    $conn = $db->getConnection();
    
    // Create reservations table
    $reservationsTable = "
    CREATE TABLE IF NOT EXISTS reservations (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        check_in DATE NOT NULL,
        check_out DATE NOT NULL,
        adults INT NOT NULL DEFAULT 0,
        children INT NOT NULL DEFAULT 0,
        seniors INT NOT NULL DEFAULT 0,
        total_amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
        tour_type ENUM('day', 'night') NOT NULL DEFAULT 'day',
        status ENUM('pending', 'confirmed', 'cancelled') NOT NULL DEFAULT 'confirmed',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        INDEX idx_user_id (user_id),
        INDEX idx_status (status),
        INDEX idx_dates (check_in, check_out)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ";
    
    // Create reservation_items table
    $reservationItemsTable = "
    CREATE TABLE IF NOT EXISTS reservation_items (
        id INT AUTO_INCREMENT PRIMARY KEY,
        reservation_id INT NOT NULL,
        item_type ENUM('room', 'cottage') NOT NULL,
        item_id INT NOT NULL,
        item_name VARCHAR(255) NOT NULL,
        price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
        capacity INT NOT NULL DEFAULT 0,
        nights INT NOT NULL DEFAULT 1,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (reservation_id) REFERENCES reservations(id) ON DELETE CASCADE,
        INDEX idx_reservation_id (reservation_id),
        INDEX idx_item_type (item_type)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ";
    
    // Execute table creation
    $conn->query($reservationsTable);
    echo "✓ Reservations table created successfully\n";
    
    $conn->query($reservationItemsTable);
    echo "✓ Reservation items table created successfully\n";
    
    echo "\nAll reservation tables have been created successfully!\n";
    
} catch (Exception $e) {
    echo "Error creating tables: " . $e->getMessage() . "\n";
}
?>
