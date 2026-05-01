<?php
require_once __DIR__ . '/config/database.php';

$db = new Database();
$conn = $db->getConnection();

// Get foreign keys on reservations table
$result = $conn->query("SELECT CONSTRAINT_NAME FROM information_schema.KEY_COLUMN_USAGE 
                        WHERE TABLE_SCHEMA = 'resort_db' AND TABLE_NAME = 'reservations' 
                        AND REFERENCED_TABLE_NAME IS NOT NULL");

echo "Foreign keys on reservations table:\n";
while ($row = $result->fetch_assoc()) {
    echo "- " . $row['CONSTRAINT_NAME'] . "\n";
}
?>