<?php
require_once __DIR__ . '/config/database.php';

$db = new Database();
$conn = $db->getConnection();

echo "Users in 'users' table:\n";
$result = $conn->query("SELECT id, fullname, email FROM users");
while ($row = $result->fetch_assoc()) {
    echo "ID: {$row['id']} - {$row['fullname']} - {$row['email']}\n";
}
?>