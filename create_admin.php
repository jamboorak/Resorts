<?php
// Admin Setup Script
// Run this once to create an admin user

require_once 'config/config.php';
require_once 'config/database.php';

// Database configuration
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'resort_db';

// Create connection
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Admin user details
$admin_email = 'admin@villasoledad.com';
$admin_password = 'admin123'; // Change this to a secure password
$admin_fullname = 'System Administrator';
$admin_phone = '09123456789';

// Hash the password
$hashed_password = password_hash($admin_password, PASSWORD_DEFAULT);

// Check if admin already exists
$stmt = $conn->prepare("SELECT id FROM users WHERE email = ? AND role = 'admin'");
$stmt->bind_param("s", $admin_email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo "Admin user already exists!<br>";
    echo "Email: $admin_email<br>";
    echo "You can login at: admin/login.php<br>";
} else {
    // Create admin user
    $stmt = $conn->prepare("INSERT INTO users (fullname, email, phone, password, role, email_verified, registration_method) VALUES (?, ?, ?, ?, 'admin', 1, 'email')");
    $stmt->bind_param("ssss", $admin_fullname, $admin_email, $admin_phone, $hashed_password);

    if ($stmt->execute()) {
        echo "Admin user created successfully!<br>";
        echo "Email: $admin_email<br>";
        echo "Password: $admin_password<br>";
        echo "Login at: admin/login.php<br>";
        echo "<strong>IMPORTANT: Change the password after first login!</strong><br>";
    } else {
        echo "Error creating admin user: " . $stmt->error . "<br>";
    }
}

$stmt->close();
$conn->close();
?>