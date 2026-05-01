<?php
require_once 'config/database.php';
$db = new Database();
$conn = $db->getConnection();
foreach (['rooms', 'cottages'] as $table) {
    echo "TABLE $table\n";
    $res = $conn->query("SELECT id, name, capacity, price_per_night, available FROM $table ORDER BY id");
    if ($res === false) {
        echo "ERROR: " . $conn->error . "\n";
        continue;
    }
    while ($row = $res->fetch_assoc()) {
        echo json_encode($row) . "\n";
    }
    echo "\n";
}
