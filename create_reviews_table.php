<?php
/**
 * Create Reviews Table
 * This script creates the reviews table for multiple reviews per user
 */

require_once 'config/database.php';

echo "<h2>Creating Reviews Table</h2>";

try {
    // Initialize database connection
    $database = new Database();
    $db = $database->getConnection();
    
    echo "<p>✅ Database connection established</p>";
    
    // Create reviews table
    $sql = "CREATE TABLE IF NOT EXISTS reviews (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        
        -- User and Review Information
        user_id INT(11) NOT NULL,
        rating INT(1) NOT NULL,
        review_text TEXT NOT NULL,
        
        -- Review Metadata
        review_type ENUM('general', 'cottage', 'pool', 'room', 'service') DEFAULT 'general',
        facility_id INT(11) NULL,
        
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
    
    $result = $db->query($sql);
    if ($result) {
        echo "<p>✅ Reviews table created successfully</p>";
    } else {
        echo "<p>❌ Error creating reviews table: " . $db->errorInfo()[2] . "</p>";
    }
    
    // Check if the table already has data and show current structure
    $sql = "DESCRIBE reviews";
    $result = $db->query($sql);
    if ($result) {
        echo "<h3>Current Reviews Table Structure:</h3>";
        echo "<table border='1' cellpadding='5' style='border-collapse: collapse; margin: 10px 0;'>";
        echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
        
        while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['Field']) . "</td>";
            echo "<td>" . htmlspecialchars($row['Type']) . "</td>";
            echo "<td>" . htmlspecialchars($row['Null']) . "</td>";
            echo "<td>" . htmlspecialchars($row['Key']) . "</td>";
            echo "<td>" . htmlspecialchars($row['Default']) . "</td>";
            echo "<td>" . htmlspecialchars($row['Extra']) . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
    // Show current reviews count
    $sql = "SELECT COUNT(*) as total FROM reviews";
    $result = $db->query($sql);
    if ($result) {
        $row = $result->fetch(PDO::FETCH_ASSOC);
        echo "<p><strong>Total Reviews:</strong> " . $row['total'] . "</p>";
    }
    
    // Show reviews by user
    $sql = "SELECT user_id, COUNT(*) as review_count 
            FROM reviews 
            GROUP BY user_id 
            ORDER BY review_count DESC 
            LIMIT 10";
    $result = $db->query($sql);
    if ($result && $result->rowCount() > 0) {
        echo "<h3>Top Reviewers:</h3>";
        echo "<table border='1' cellpadding='5' style='border-collapse: collapse; margin: 10px 0;'>";
        echo "<tr><th>User ID</th><th>Review Count</th></tr>";
        
        while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['user_id']) . "</td>";
            echo "<td>" . htmlspecialchars($row['review_count']) . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
    echo "<h3>✅ Reviews Table Setup Complete!</h3>";
    echo "<p><strong>Features:</strong></p>";
    echo "<ul>";
    echo "<li>✅ Multiple reviews per user allowed</li>";
    echo "<li>✅ Review moderation system</li>";
    echo "<li>✅ Different review types (general, cottage, pool, room, service)</li>";
    echo "<li>✅ Proper foreign key constraints</li>";
    echo "<li>✅ Timestamps for tracking</li>";
    echo "<li>✅ Status management</li>";
    echo "</ul>";
    
} catch (PDOException $e) {
    echo "<p>❌ Database error: " . $e->getMessage() . "</p>";
    exit;
} catch (Exception $e) {
    echo "<p>❌ Error: " . $e->getMessage() . "</p>";
    exit;
}
?>

<style>
body {
    font-family: Arial, sans-serif;
    max-width: 900px;
    margin: 50px auto;
    padding: 20px;
    background: #f5f5f5;
}
h2 {
    color: #333;
    border-bottom: 2px solid #667eea;
    padding-bottom: 10px;
}
h3 {
    color: #27ae60;
}
p {
    margin: 10px 0;
    padding: 10px;
    border-radius: 5px;
    background: white;
    border-left: 4px solid #667eea;
}
table {
    background: white;
    border-radius: 5px;
    overflow: hidden;
}
table th {
    background: #667eea;
    color: white;
    padding: 10px;
    text-align: left;
}
table td {
    padding: 8px 10px;
    border-bottom: 1px solid #eee;
}
ul {
    background: white;
    padding: 15px;
    border-radius: 5px;
    margin: 10px 0;
}
li {
    margin: 5px 0;
}
</style>
