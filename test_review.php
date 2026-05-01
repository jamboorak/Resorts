<?php
/**
 * Test Review System
 */

require_once 'config/config.php';
require_once 'config/database.php';
require_once 'models/Review.php';

echo "<h2>Testing Review System</h2>";

try {
    // Initialize review model
    $review = new Review();
    
    echo "<p>✅ Review model initialized successfully</p>";
    
    // Test database connection
    $db = new Database();
    echo "<p>✅ Database connection successful</p>";
    
    // Test getting recent reviews
    $recentReviews = $review->getRecentReviews(5);
    echo "<p>✅ Retrieved " . count($recentReviews) . " recent reviews</p>";
    
    // Test creating a review
    $testResult = $review->create(1, 5, "This is a test review for the resort system. Great experience!");
    
    if ($testResult['success']) {
        echo "<p>✅ Test review created successfully with ID: " . $testResult['review_id'] . "</p>";
    } else {
        echo "<p>❌ Test review creation failed: " . $testResult['message'] . "</p>";
    }
    
    // Test getting reviews after creation
    $updatedReviews = $review->getRecentReviews(5);
    echo "<p>✅ Retrieved " . count($updatedReviews) . " reviews after test creation</p>";
    
    // Display recent reviews
    echo "<h3>Recent Reviews:</h3>";
    if (!empty($updatedReviews)) {
        foreach ($updatedReviews as $rev) {
            echo "<div style='border: 1px solid #ddd; padding: 1rem; margin: 1rem 0; border-radius: 8px;'>";
            echo "<strong>" . htmlspecialchars($rev['fullname'] ?? 'Anonymous') . "</strong><br>";
            echo "Rating: " . $rev['rating'] . "/5<br>";
            echo "<p>" . htmlspecialchars($rev['review_text']) . "</p>";
            echo "<small>" . $rev['created_at'] . "</small>";
            echo "</div>";
        }
    } else {
        echo "<p>No reviews found</p>";
    }
    
    echo "<h3>✅ Review System Test Complete!</h3>";
    echo "<p><a href='index.php#reviews'>Go to Reviews Section</a></p>";
    
} catch (Exception $e) {
    echo "<p>❌ Error: " . $e->getMessage() . "</p>";
    echo "<p>Stack trace: " . $e->getTraceAsString() . "</p>";
}
?>

<style>
body {
    font-family: Arial, sans-serif;
    max-width: 800px;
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
</style>
