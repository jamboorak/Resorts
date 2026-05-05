<?php
/**
 * Complete Resort Database Setup
 * This file creates the complete database structure for the resort management system
 * including all tables, relationships, indexes, and sample data
 */

// Database configuration
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'resort_db';

// Create connection
$conn = new mysqli($db_host, $db_user, $db_pass);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database if it doesn't exist
$sql = "CREATE DATABASE IF NOT EXISTS $db_name";
if ($conn->query($sql) === TRUE) {
    echo "✅ Database '$db_name' created successfully or already exists<br>";
} else {
    echo "❌ Error creating database: " . $conn->error . "<br>";
}

// Select the database
$conn->select_db($db_name);

// Set charset
$conn->set_charset("utf8mb4");

echo "<h2>🏨 Resort Database Setup</h2>";
echo "<p>Creating complete database structure for resort management system...</p>";

// ============================================================================
// USER MANAGEMENT TABLES
// ============================================================================

// 1. User Accounts Table (Enhanced version)
$sql = "CREATE TABLE IF NOT EXISTS user_accounts (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    
    -- Basic Information
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20) NULL,
    password VARCHAR(255) NULL,
    
    -- Social Login Integration
    google_id VARCHAR(255) NULL,
    facebook_id VARCHAR(255) NULL,
    avatar VARCHAR(500) NULL,
    
    -- Account Status and Verification
    email_verified TINYINT(1) DEFAULT 0,
    phone_verified TINYINT(1) DEFAULT 0,
    account_status ENUM('pending', 'active', 'suspended', 'deleted') DEFAULT 'pending',
    verification_token VARCHAR(255) NULL,
    verification_expires DATETIME NULL,
    
    -- Login Tracking
    last_login DATETIME NULL,
    login_attempts INT(11) DEFAULT 0,
    last_login_attempt DATETIME NULL,
    account_locked_until DATETIME NULL,
    
    -- Registration Details
    registration_method ENUM('email', 'google', 'facebook', 'admin') DEFAULT 'email',
    registration_ip VARCHAR(45) NULL,
    user_agent TEXT NULL,
    
    -- Security Features
    two_factor_enabled TINYINT(1) DEFAULT 0,
    two_factor_secret VARCHAR(32) NULL,
    password_reset_token VARCHAR(255) NULL,
    password_reset_expires DATETIME NULL,
    
    -- Roles and Permissions
    role ENUM('user', 'admin', 'manager') DEFAULT 'user',
    permissions JSON NULL,
    
    -- Profile Information
    date_of_birth DATE NULL,
    gender ENUM('male', 'female', 'other') NULL,
    address TEXT NULL,
    city VARCHAR(100) NULL,
    country VARCHAR(100) NULL,
    postal_code VARCHAR(20) NULL,
    
    -- Preferences
    timezone VARCHAR(50) DEFAULT 'UTC',
    language VARCHAR(10) DEFAULT 'en',
    email_notifications TINYINT(1) DEFAULT 1,
    sms_notifications TINYINT(1) DEFAULT 0,
    
    -- Timestamps
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    
    -- Indexes
    INDEX idx_email (email),
    INDEX idx_google_id (google_id),
    INDEX idx_facebook_id (facebook_id),
    INDEX idx_verification_token (verification_token),
    INDEX idx_account_status (account_status),
    INDEX idx_registration_method (registration_method),
    INDEX idx_created_at (created_at),
    
    -- Constraints
    CONSTRAINT chk_email_verified CHECK (email_verified IN (0, 1)),
    CONSTRAINT chk_phone_verified CHECK (phone_verified IN (0, 1)),
    CONSTRAINT chk_two_factor_enabled CHECK (two_factor_enabled IN (0, 1)),
    CONSTRAINT chk_email_notifications CHECK (email_notifications IN (0, 1)),
    CONSTRAINT chk_sms_notifications CHECK (sms_notifications IN (0, 1))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if ($conn->query($sql) === TRUE) {
    echo "✅ Table 'user_accounts' created successfully<br>";
} else {
    echo "❌ Error creating table 'user_accounts': " . $conn->error . "<br>";
}

// 2. Login Attempts Table
$sql = "CREATE TABLE IF NOT EXISTS login_attempts (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    user_id INT(11) NULL,
    email VARCHAR(100) NOT NULL,
    ip_address VARCHAR(45) NOT NULL,
    user_agent TEXT NULL,
    login_method ENUM('email', 'google', 'facebook') NOT NULL,
    attempt_status ENUM('success', 'failed', 'blocked') NOT NULL,
    failure_reason VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    INDEX idx_user_id (user_id),
    INDEX idx_email (email),
    INDEX idx_ip_address (ip_address),
    INDEX idx_created_at (created_at),
    INDEX idx_attempt_status (attempt_status),
    
    FOREIGN KEY (user_id) REFERENCES user_accounts(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if ($conn->query($sql) === TRUE) {
    echo "✅ Table 'login_attempts' created successfully<br>";
} else {
    echo "❌ Error creating table 'login_attempts': " . $conn->error . "<br>";
}

// 3. User Sessions Table
$sql = "CREATE TABLE IF NOT EXISTS user_sessions (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    user_id INT(11) NOT NULL,
    session_id VARCHAR(255) NOT NULL UNIQUE,
    ip_address VARCHAR(45) NOT NULL,
    user_agent TEXT NULL,
    is_active TINYINT(1) DEFAULT 1,
    last_activity TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    expires_at DATETIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    INDEX idx_user_id (user_id),
    INDEX idx_session_id (session_id),
    INDEX idx_expires_at (expires_at),
    INDEX idx_is_active (is_active),
    
    FOREIGN KEY (user_id) REFERENCES user_accounts(id) ON DELETE CASCADE,
    
    CONSTRAINT chk_is_active CHECK (is_active IN (0, 1))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if ($conn->query($sql) === TRUE) {
    echo "✅ Table 'user_sessions' created successfully<br>";
} else {
    echo "❌ Error creating table 'user_sessions': " . $conn->error . "<br>";
}

// 4. Account Verification Table
$sql = "CREATE TABLE IF NOT EXISTS account_verification (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    user_id INT(11) NOT NULL,
    verification_type ENUM('email', 'phone', 'password_reset', 'account_recovery') NOT NULL,
    token VARCHAR(255) NOT NULL UNIQUE,
    expires_at DATETIME NOT NULL,
    is_used TINYINT(1) DEFAULT 0,
    used_at DATETIME NULL,
    ip_address VARCHAR(45) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    INDEX idx_user_id (user_id),
    INDEX idx_token (token),
    INDEX idx_verification_type (verification_type),
    INDEX idx_expires_at (expires_at),
    
    FOREIGN KEY (user_id) REFERENCES user_accounts(id) ON DELETE CASCADE,
    
    CONSTRAINT chk_is_used CHECK (is_used IN (0, 1))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if ($conn->query($sql) === TRUE) {
    echo "✅ Table 'account_verification' created successfully<br>";
} else {
    echo "❌ Error creating table 'account_verification': " . $conn->error . "<br>";
}

// ============================================================================
// FACILITY MANAGEMENT TABLES
// ============================================================================

// 5. Cottages Table
$sql = "CREATE TABLE IF NOT EXISTS cottages (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    capacity INT(11) NOT NULL,
    price_per_night DECIMAL(10,2) NOT NULL,
    image_url VARCHAR(255),
    available BOOLEAN DEFAULT TRUE,
    features JSON NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_available (available),
    INDEX idx_capacity (capacity),
    INDEX idx_price (price_per_night)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if ($conn->query($sql) === TRUE) {
    echo "✅ Table 'cottages' created successfully<br>";
} else {
    echo "❌ Error creating table 'cottages': " . $conn->error . "<br>";
}

// 6. Rooms Table
$sql = "CREATE TABLE IF NOT EXISTS rooms (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    capacity INT(11) NOT NULL,
    price_per_night DECIMAL(10,2) NOT NULL,
    image_url VARCHAR(255),
    available BOOLEAN DEFAULT TRUE,
    features JSON NULL,
    room_type ENUM('standard', 'deluxe', 'suite', 'family') DEFAULT 'standard',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_available (available),
    INDEX idx_capacity (capacity),
    INDEX idx_price (price_per_night),
    INDEX idx_room_type (room_type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if ($conn->query($sql) === TRUE) {
    echo "✅ Table 'rooms' created successfully<br>";
} else {
    echo "❌ Error creating table 'rooms': " . $conn->error . "<br>";
}

// 7. Pools Table
$sql = "CREATE TABLE IF NOT EXISTS pools (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    capacity INT(11) NOT NULL,
    features JSON NULL,
    image_url VARCHAR(255),
    status ENUM('available', 'maintenance', 'closed') DEFAULT 'available',
    pool_type ENUM('main', 'kids', 'private') DEFAULT 'main',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_status (status),
    INDEX idx_pool_type (pool_type),
    INDEX idx_capacity (capacity)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if ($conn->query($sql) === TRUE) {
    echo "✅ Table 'pools' created successfully<br>";
} else {
    echo "❌ Error creating table 'pools': " . $conn->error . "<br>";
}

// ============================================================================
// BOOKING AND RESERVATION TABLES
// ============================================================================

// 8. Reservations Table
$sql = "CREATE TABLE IF NOT EXISTS reservations (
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
    special_requests TEXT NULL,
    payment_status ENUM('pending', 'paid', 'refunded') DEFAULT 'pending',
    payment_method VARCHAR(50) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES user_accounts(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_status (status),
    INDEX idx_dates (check_in, check_out),
    INDEX idx_tour_type (tour_type),
    INDEX idx_payment_status (payment_status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if ($conn->query($sql) === TRUE) {
    echo "✅ Table 'reservations' created successfully<br>";
} else {
    echo "❌ Error creating table 'reservations': " . $conn->error . "<br>";
}

// 9. Reservation Items Table
$sql = "CREATE TABLE IF NOT EXISTS reservation_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    reservation_id INT NOT NULL,
    item_type ENUM('room', 'cottage', 'pool') NOT NULL,
    item_id INT NOT NULL,
    item_name VARCHAR(255) NOT NULL,
    price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    capacity INT NOT NULL DEFAULT 0,
    quantity INT NOT NULL DEFAULT 1,
    nights INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (reservation_id) REFERENCES reservations(id) ON DELETE CASCADE,
    INDEX idx_reservation_id (reservation_id),
    INDEX idx_item_type (item_type),
    INDEX idx_item_id (item_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if ($conn->query($sql) === TRUE) {
    echo "✅ Table 'reservation_items' created successfully<br>";
} else {
    echo "❌ Error creating table 'reservation_items': " . $conn->error . "<br>";
}

// ============================================================================
// REVIEWS AND FEEDBACK TABLES
// ============================================================================

// 10. Reviews Table
$sql = "CREATE TABLE IF NOT EXISTS reviews (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    
    -- User and Review Information
    user_id INT(11) NOT NULL,
    rating INT(1) NOT NULL,
    review_text TEXT NOT NULL,
    
    -- Review Metadata
    review_type ENUM('general', 'cottage', 'pool', 'room', 'service') DEFAULT 'general',
    facility_id INT(11) NULL,
    facility_type ENUM('cottage', 'room', 'pool') NULL,
    
    -- Status and Moderation
    status ENUM('pending', 'approved', 'rejected', 'hidden') DEFAULT 'approved',
    moderated_by INT(11) NULL,
    moderation_reason TEXT NULL,
    
    -- Timestamps
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    -- Indexes
    INDEX idx_user_id (user_id),
    INDEX idx_rating (rating),
    INDEX idx_status (status),
    INDEX idx_review_type (review_type),
    INDEX idx_created_at (created_at),
    
    -- Constraints
    FOREIGN KEY (user_id) REFERENCES user_accounts(id) ON DELETE CASCADE,
    CONSTRAINT chk_rating CHECK (rating >= 1 AND rating <= 5),
    CONSTRAINT chk_status CHECK (status IN ('pending', 'approved', 'rejected', 'hidden'))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if ($conn->query($sql) === TRUE) {
    echo "✅ Table 'reviews' created successfully<br>";
} else {
    echo "❌ Error creating table 'reviews': " . $conn->error . "<br>";
}

// ============================================================================
// ADMIN AND SYSTEM TABLES
// ============================================================================

// 11. Admin Logs Table
$sql = "CREATE TABLE IF NOT EXISTS admin_logs (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    admin_id INT(11) NOT NULL,
    action VARCHAR(100) NOT NULL,
    table_name VARCHAR(50) NULL,
    record_id INT(11) NULL,
    old_values JSON NULL,
    new_values JSON NULL,
    ip_address VARCHAR(45) NULL,
    user_agent TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    INDEX idx_admin_id (admin_id),
    INDEX idx_action (action),
    INDEX idx_table_name (table_name),
    INDEX idx_created_at (created_at),
    
    FOREIGN KEY (admin_id) REFERENCES user_accounts(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if ($conn->query($sql) === TRUE) {
    echo "✅ Table 'admin_logs' created successfully<br>";
} else {
    echo "❌ Error creating table 'admin_logs': " . $conn->error . "<br>";
}

// 12. System Settings Table
$sql = "CREATE TABLE IF NOT EXISTS system_settings (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT NULL,
    setting_type ENUM('string', 'number', 'boolean', 'json') DEFAULT 'string',
    description TEXT NULL,
    is_public TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_setting_key (setting_key),
    INDEX idx_is_public (is_public),
    
    CONSTRAINT chk_is_public CHECK (is_public IN (0, 1))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if ($conn->query($sql) === TRUE) {
    echo "✅ Table 'system_settings' created successfully<br>";
} else {
    echo "❌ Error creating table 'system_settings': " . $conn->error . "<br>";
}

// ============================================================================
// VIEWS
// ============================================================================

// 13. Active Users View
$sql = "CREATE OR REPLACE VIEW active_users AS
    SELECT 
        ua.id,
        ua.fullname,
        ua.email,
        ua.phone,
        ua.avatar,
        ua.email_verified,
        ua.phone_verified,
        ua.account_status,
        ua.role,
        ua.last_login,
        ua.registration_method,
        ua.created_at,
        CASE 
            WHEN ua.email_verified = 1 AND ua.account_status = 'active' THEN 'verified'
            WHEN ua.email_verified = 0 THEN 'pending_verification'
            WHEN ua.account_status = 'pending' THEN 'pending_approval'
            WHEN ua.account_status = 'suspended' THEN 'suspended'
            ELSE 'inactive'
        END as verification_status
    FROM user_accounts ua
    WHERE ua.account_status != 'deleted'";

if ($conn->query($sql) === TRUE) {
    echo "✅ View 'active_users' created successfully<br>";
} else {
    echo "❌ Error creating view 'active_users': " . $conn->error . "<br>";
}

// 14. Reservation Summary View
$sql = "CREATE OR REPLACE VIEW reservation_summary AS
    SELECT 
        r.id,
        r.user_id,
        u.fullname as user_name,
        u.email as user_email,
        r.check_in,
        r.check_out,
        r.adults,
        r.children,
        r.seniors,
        r.total_amount,
        r.tour_type,
        r.status,
        r.payment_status,
        r.created_at,
        COUNT(ri.id) as item_count,
        GROUP_CONCAT(
            CONCAT(ri.item_type, ': ', ri.item_name, ' (', ri.quantity, ')')
            ORDER BY ri.item_type
            SEPARATOR ', '
        ) as items_summary
    FROM reservations r
    LEFT JOIN user_accounts u ON r.user_id = u.id
    LEFT JOIN reservation_items ri ON r.id = ri.reservation_id
    GROUP BY r.id";

if ($conn->query($sql) === TRUE) {
    echo "✅ View 'reservation_summary' created successfully<br>";
} else {
    echo "❌ Error creating view 'reservation_summary': " . $conn->error . "<br>";
}

// ============================================================================
// TRIGGERS
// ============================================================================

// 15. Session Cleanup Trigger
$sql = "CREATE TRIGGER IF NOT EXISTS cleanup_expired_sessions
    AFTER INSERT ON user_sessions
    FOR EACH ROW
    BEGIN
        DELETE FROM user_sessions 
        WHERE expires_at < NOW() 
        OR (is_active = 0 AND last_activity < DATE_SUB(NOW(), INTERVAL 1 DAY));
    END";

if ($conn->query($sql) === TRUE) {
    echo "✅ Trigger 'cleanup_expired_sessions' created successfully<br>";
} else {
    echo "⚠️ Trigger 'cleanup_expired_sessions' may already exist<br>";
}

// ============================================================================
// SAMPLE DATA INSERTION
// ============================================================================

echo "<h3>📊 Inserting Sample Data</h3>";

// Sample Cottages
$sql = "INSERT IGNORE INTO cottages (name, description, capacity, price_per_night, image_url, features) VALUES
('Family Cottage', 'Spacious cottage perfect for families with children', 6, 1500.00, 'images/kubo cottage.jpg', '[\"Air Conditioning\", \"Kitchen\", \"Living Room\", \"2 Bedrooms\", \"Bathroom\", \"Patio\"]'),
('Barkada Cottage', 'Ideal for group of friends and team building', 8, 2000.00, 'images/kubo with room cottage.jpg', '[\"Air Conditioning\", \"Kitchen\", \"Living Room\", \"3 Bedrooms\", \"2 Bathrooms\", \"BBQ Area\"]'),
('Romantic Cottage', 'Cozy cottage for couples', 2, 800.00, 'images/kubo cottage.jpg', '[\"Air Conditioning\", \"Mini Kitchen\", \"Queen Bed\", \"Bathroom\", \"Balcony\"]')";

if ($conn->query($sql) === TRUE) {
    echo "✅ Sample cottages data inserted<br>";
} else {
    echo "❌ Error inserting sample cottages data: " . $conn->error . "<br>";
}

// Sample Rooms
$sql = "INSERT IGNORE INTO rooms (name, description, capacity, price_per_night, image_url, features, room_type) VALUES
('Deluxe Room', 'Comfortable room with modern amenities', 2, 1200.00, 'images/deluxe.jpg', '[\"Air Conditioning\", \"TV\", \"Mini Fridge\", \"Queen Bed\", \"Bathroom\"]', 'deluxe'),
('Family Room', 'Large room accommodating up to 4 guests', 4, 1800.00, 'images/family-deluxe-room.svg', '[\"Air Conditioning\", \"TV\", \"Mini Fridge\", \"2 Queen Beds\", \"Sofa Bed\", \"Bathroom\"]', 'family'),
('Suite Room', 'Luxurious suite with premium facilities', 2, 2500.00, 'images/suite.jpg', '[\"Air Conditioning\", \"Smart TV\", \"Mini Bar\", \"King Bed\", \"Jacuzzi\", \"Living Area\"]', 'suite')";

if ($conn->query($sql) === TRUE) {
    echo "✅ Sample rooms data inserted<br>";
} else {
    echo "❌ Error inserting sample rooms data: " . $conn->error . "<br>";
}

// Sample Pools
$sql = "INSERT IGNORE INTO pools (name, description, capacity, features, image_url, pool_type) VALUES
('Main Pool', 'Large swimming pool perfect for adults and families', 50, '[\"Depth: 4-8 feet\", \"Lounge Chairs\", \"Shower Area\", \"Life Guard\"]', 'images/guest pool.png', 'main'),
('Kids Pool', 'Shallow pool designed for children safety', 20, '[\"Depth: 2-3 feet\", \"Water Features\", \"Toys\", \"Safety Rails\"]', 'images/kids pool.png', 'kids'),
('Private Pool', 'Exclusive pool for premium guests', 10, '[\"Depth: 3-6 feet\", \"Cabanas\", \"Bar Service\", \"Privacy Fence\"]', 'images/private pool.png', 'private')";

if ($conn->query($sql) === TRUE) {
    echo "✅ Sample pools data inserted<br>";
} else {
    echo "❌ Error inserting sample pools data: " . $conn->error . "<br>";
}

// Sample System Settings
$sql = "INSERT IGNORE INTO system_settings (setting_key, setting_value, setting_type, description, is_public) VALUES
('site_name', 'Resort Paradise', 'string', 'Name of the resort', 1),
('site_description', 'Your perfect getaway destination', 'string', 'Site description', 1),
('contact_email', 'info@resortparadise.com', 'string', 'Contact email', 1),
('contact_phone', '+1234567890', 'string', 'Contact phone', 1),
('currency', 'PHP', 'string', 'Default currency', 1),
('tax_rate', '12', 'number', 'Tax rate percentage', 0),
('booking_confirmation_required', '1', 'boolean', 'Require booking confirmation', 0),
('max_booking_days', '30', 'number', 'Maximum days in advance for booking', 0)";

if ($conn->query($sql) === TRUE) {
    echo "✅ Sample system settings inserted<br>";
} else {
    echo "❌ Error inserting sample system settings: " . $conn->error . "<br>";
}

// ============================================================================
// SUMMARY
// ============================================================================

echo "<h3>✅ Database Setup Complete!</h3>";
echo "<div style='background: #d1fae5; padding: 20px; border-radius: 8px; border-left: 4px solid #10b981; margin: 20px 0;'>";
echo "<h4 style='color: #065f46;'>🎉 Successfully Created:</h4>";
echo "<ul style='color: #065f46;'>";
echo "<li>✅ 12 Core Tables for complete resort management</li>";
echo "<li>✅ 2 Database Views for reporting</li>";
echo "<li>✅ 1 Automated Trigger for session cleanup</li>";
echo "<li>✅ Sample data for cottages, rooms, pools, and settings</li>";
echo "<li>✅ Proper foreign key relationships and constraints</li>";
echo "<li>✅ Optimized indexes for performance</li>";
echo "</ul>";
echo "</div>";

echo "<div style='background: #f3f4f6; padding: 20px; border-radius: 8px; margin: 20px 0;'>";
echo "<h4>📋 Database Features:</h4>";
echo "<ul>";
echo "<li>🔐 Complete user authentication and authorization system</li>";
echo "<li>🏨 Facility management (cottages, rooms, pools)</li>";
echo "<li>📅 Advanced reservation and booking system</li>";
echo "<li>⭐ Reviews and rating system</li>";
echo "<li>👥 Admin logging and audit trail</li>";
echo "<li>⚙️ Configurable system settings</li>";
echo "<li>🔒 Security features and session management</li>";
echo "<li>📊 Reporting views and analytics</li>";
echo "</ul>";
echo "</div>";

echo "<div style='background: #fef3cd; padding: 20px; border-radius: 8px; border-left: 4px solid #f59e0b; margin: 20px 0;'>";
echo "<h4 style='color: #92400e;'>🔗 Important Notes:</h4>";
echo "<ul style='color: #92400e;'>";
echo "<li>All tables use InnoDB engine for transaction support</li>";
echo "<li>UTF8MB4 charset for full Unicode support</li>";
echo "<li>Proper foreign key constraints ensure data integrity</li>";
echo "<li>Indexes optimized for common query patterns</li>";
echo "<li>Sample data included for testing purposes</li>";
echo "</ul>";
echo "</div>";

echo "<p><strong>🚀 Next Steps:</strong></p>";
echo "<ul>";
echo "<li>Update your config/database.php file with these table names</li>";
echo "<li>Test the user registration and login functionality</li>";
echo "<li>Verify all features work with the new database structure</li>";
echo "<li>Customize sample data as needed for your resort</li>";
echo "</ul>";

echo "<p><a href='index.php' style='background: #3b82f6; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>🏠 Go to Resort Website</a></p>";
echo "<p><a href='database_schema.php' style='background: #6b7280; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>📋 View Schema Documentation</a></p>";

$conn->close();
?>

<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    max-width: 1000px;
    margin: 30px auto;
    padding: 20px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: #333;
}
h2 {
    color: white;
    text-align: center;
    margin-bottom: 30px;
    font-size: 2.5em;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
}
h3 {
    color: #1f2937;
    border-bottom: 2px solid #e5e7eb;
    padding-bottom: 10px;
    margin-top: 30px;
}
h4 {
    margin-bottom: 15px;
}
p {
    background: white;
    padding: 15px;
    border-radius: 8px;
    margin: 10px 0;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}
ul {
    margin: 15px 0;
}
li {
    margin: 8px 0;
}
a {
    display: inline-block;
    margin: 5px;
    text-decoration: none;
    font-weight: 600;
}
table {
    background: white;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    margin: 20px 0;
}
</style>
