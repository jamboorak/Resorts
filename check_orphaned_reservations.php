<?php
require_once __DIR__ . '/config/database.php';

$db = new Database();
$conn = $db->getConnection();

// Get all user_ids from reservations
$resResult = $conn->query("SELECT DISTINCT user_id FROM reservations");
$reservationUserIds = [];
while ($row = $resResult->fetch_assoc()) {
    $reservationUserIds[] = $row['user_id'];
}

echo "User IDs in reservations: " . implode(', ', $reservationUserIds) . "\n";

// Get user IDs from users table
$usersResult = $conn->query("SELECT id FROM users");
$userIds = [];
while ($row = $usersResult->fetch_assoc()) {
    $userIds[] = $row['id'];
}
echo "User IDs in users table: " . implode(', ', $userIds) . "\n";

// Get user IDs from user_accounts table
$uaResult = $conn->query("SELECT id FROM user_accounts");
$uaIds = [];
while ($row = $uaResult->fetch_assoc()) {
    $uaIds[] = $row['id'];
}
echo "User IDs in user_accounts table: " . implode(', ', $uaIds) . "\n";

// Find orphaned reservation user_ids
$orphaned = array_diff($reservationUserIds, $userIds, $uaIds);
if (!empty($orphaned)) {
    echo "\nOrphaned user_ids (not in users or user_accounts): " . implode(', ', $orphaned) . "\n";
}
?>