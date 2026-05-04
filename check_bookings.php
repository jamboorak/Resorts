<?php
$conn = new mysqli('localhost', 'root', '', 'resort_db');
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

$result = $conn->query('SELECT COUNT(*) as count FROM bookings');
$row = $result->fetch_assoc();
echo 'Total bookings: ' . $row['count'] . PHP_EOL;

if ($row['count'] > 0) {
    $result = $conn->query('SELECT * FROM bookings LIMIT 3');
    echo PHP_EOL . 'Sample bookings:' . PHP_EOL;
    while ($row = $result->fetch_assoc()) {
        print_r($row);
        echo PHP_EOL;
    }
} else {
    echo 'No bookings found in bookings table' . PHP_EOL;
}

$conn->close();
?>