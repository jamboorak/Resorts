<?php
require_once __DIR__ . '/config/database.php';

$db = new Database();
$conn = $db->getConnection();

// Check user_id 1 in user_accounts
$result = $conn->query("SELECT * FROM user_accounts WHERE id = 1");
if ($row = $result->fetch_assoc()) {
    echo "User in user_accounts (id=1):\n";
    print_r($row);
}

// Check if there's a corresponding user in users table
$result2 = $conn->query("SELECT * FROM users WHERE email = '".$conn->real_escape_string($row['email'] ?? '')."'");
if ($row2 = $result2->fetch_assoc()) {
    echo "\nCorresponding user in users table:\n";
    print_r($row2);
}
?>