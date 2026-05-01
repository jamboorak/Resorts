<?php
require_once 'config/database.php';
require_once 'config/config.php';

echo "<h1>Modify Pools Table - Remove Unwanted Columns</h1>";

$db = new Database();
$conn = $db->getConnection();

// Check if pools table exists
$checkTable = $conn->query("SHOW TABLES LIKE 'pools'");
if ($checkTable && $checkTable->num_rows > 0) {
    echo "<p style='color: green;'>✅ Pools table found!</p>";
    
    // Show current structure
    echo "<h3>Current Table Structure:</h3>";
    $structure = $conn->query("DESCRIBE pools");
    if ($structure && $structure->num_rows > 0) {
        echo "<table border='1' cellpadding='8' cellspacing='0' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr style='background: #f0f0f0;'><th>Column</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th><th>Action</th></tr>";
        
        $columnsToRemove = ['depth_min', 'depth_max', 'length', 'width', 'temperature_range', 'price_per_hour'];
        
        while ($row = $structure->fetch_assoc()) {
            echo "<tr>";
            echo "<td><strong>{$row['Field']}</strong></td>";
            echo "<td>{$row['Type']}</td>";
            echo "<td>{$row['Null']}</td>";
            echo "<td>{$row['Key']}</td>";
            echo "<td>{$row['Default']}</td>";
            echo "<td>{$row['Extra']}</td>";
            
            // Show action for columns to remove
            if (in_array($row['Field'], $columnsToRemove)) {
                echo "<td style='color: red; font-weight: bold;'>❌ Will Remove</td>";
            } else {
                echo "<td style='color: green;'>✅ Keep</td>";
            }
            echo "</tr>";
        }
        echo "</table>";
    }
    
    echo "<h3>Columns to Remove:</h3>";
    echo "<div style='background: #fee2e2; padding: 15px; border-radius: 8px; border-left: 4px solid #ef4444; margin-bottom: 20px;'>";
    echo "<ul style='color: #991b1b;'>";
    echo "<li><strong>depth_min</strong> - Minimum pool depth</li>";
    echo "<li><strong>depth_max</strong> - Maximum pool depth</li>";
    echo "<li><strong>length</strong> - Pool length in feet</li>";
    echo "<li><strong>width</strong> - Pool width in feet</li>";
    echo "<li><strong>temperature_range</strong> - Water temperature range</li>";
    echo "<li><strong>price_per_hour</strong> - Hourly rental price</li>";
    echo "</ul>";
    echo "</div>";
    
    echo "<h3>Columns to Keep:</h3>";
    echo "<div style='background: #d1fae5; padding: 15px; border-radius: 8px; border-left: 4px solid #10b981; margin-bottom: 20px;'>";
    echo "<ul style='color: #065f46;'>";
    echo "<li><strong>id</strong> - Primary key</li>";
    echo "<li><strong>name</strong> - Pool name</li>";
    echo "<li><strong>description</strong> - Pool description</li>";
    echo "<li><strong>capacity</strong> - Maximum number of guests</li>";
    echo "<li><strong>features</strong> - Pool features and amenities</li>";
    echo "<li><strong>image_url</strong> - Pool image path</li>";
    echo "<li><strong>status</strong> - Pool status (available/maintenance/closed)</li>";
    echo "<li><strong>created_at</strong> - Creation timestamp</li>";
    echo "<li><strong>updated_at</strong> - Last update timestamp</li>";
    echo "</ul>";
    echo "</div>";
    
    // Process column removal
    if (isset($_POST['remove_columns'])) {
        echo "<h3>Removing Columns...</h3>";
        
        $removedColumns = [];
        $errors = [];
        
        foreach ($columnsToRemove as $column) {
            $alterSQL = "ALTER TABLE pools DROP COLUMN $column";
            if ($conn->query($alterSQL)) {
                $removedColumns[] = $column;
                echo "<p style='color: green;'>✅ Removed column: $column</p>";
            } else {
                $errors[] = $column;
                echo "<p style='color: red;'>❌ Error removing column: $column - " . $conn->error . "</p>";
            }
        }
        
        if (empty($errors)) {
            echo "<div style='background: #d1fae5; padding: 15px; border-radius: 8px; border-left: 4px solid #10b981; margin: 20px 0;'>";
            echo "<h4 style='color: #065f46;'>✅ All columns removed successfully!</h4>";
            echo "<p>The pools table has been simplified to contain only essential information.</p>";
            echo "</div>";
            
            // Show updated structure
            echo "<h3>Updated Table Structure:</h3>";
            $newStructure = $conn->query("DESCRIBE pools");
            if ($newStructure && $newStructure->num_rows > 0) {
                echo "<table border='1' cellpadding='8' cellspacing='0' style='border-collapse: collapse; width: 100%;'>";
                echo "<tr style='background: #f0f0f0;'><th>Column</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
                while ($row = $newStructure->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td><strong>{$row['Field']}</strong></td>";
                    echo "<td>{$row['Type']}</td>";
                    echo "<td>{$row['Null']}</td>";
                    echo "<td>{$row['Key']}</td>";
                    echo "<td>{$row['Default']}</td>";
                    echo "<td>{$row['Extra']}</td>";
                    echo "</tr>";
                }
                echo "</table>";
            }
            
            // Show current data
            echo "<h3>Current Pool Data:</h3>";
            $data = $conn->query("SELECT * FROM pools");
            if ($data && $data->num_rows > 0) {
                echo "<table border='1' cellpadding='8' cellspacing='0' style='border-collapse: collapse; width: 100%;'>";
                $firstRow = $data->fetch_assoc();
                echo "<tr style='background: #f0f0f0;'>";
                foreach (array_keys($firstRow) as $key) {
                    echo "<th>$key</th>";
                }
                echo "</tr>";
                
                // Display first row
                echo "<tr>";
                foreach ($firstRow as $value) {
                    echo "<td>" . (strlen($value) > 50 ? substr($value, 0, 50) . '...' : $value) . "</td>";
                }
                echo "</tr>";
                
                // Display remaining rows
                while ($row = $data->fetch_assoc()) {
                    echo "<tr>";
                    foreach ($row as $value) {
                        echo "<td>" . (strlen($value) > 50 ? substr($value, 0, 50) . '...' : $value) . "</td>";
                    }
                    echo "</tr>";
                }
                echo "</table>";
            }
            
        } else {
            echo "<div style='background: #fee2e2; padding: 15px; border-radius: 8px; border-left: 4px solid #ef4444; margin: 20px 0;'>";
            echo "<h4 style='color: #991b1b;'>❌ Some columns could not be removed</h4>";
            echo "<p>Please check the errors above and try again.</p>";
            echo "</div>";
        }
    } else {
        // Show confirmation form
        echo "<div style='background: #fef3cd; padding: 20px; border-radius: 8px; border-left: 4px solid #f59e0b; margin: 20px 0;'>";
        echo "<h4 style='color: #92400e;'>⚠️ Ready to Remove Columns</h4>";
        echo "<p>This action will permanently remove the technical columns from the pools table.</p>";
        echo "<p><strong>This cannot be undone!</strong></p>";
        echo "</div>";
        
        echo "<form method='post' style='margin-top: 20px;'>";
        echo "<input type='hidden' name='remove_columns' value='1'>";
        echo "<button type='submit' style='background: #ef4444; color: white; padding: 12px 24px; border: none; border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer;' onclick='return confirm(\"Are you sure you want to remove these columns? This action cannot be undone.\")'>";
        echo "🗑️ Remove Columns";
        echo "</button>";
        echo "</form>";
    }
    
} else {
    echo "<p style='color: red;'>❌ Pools table not found!</p>";
    echo "<p>Please create the pools table first.</p>";
}

echo "<div style='margin-top: 30px; padding: 20px; background: #f8f9fa; border-radius: 8px;'>";
echo "<h3>📋 Summary</h3>";
echo "<p>This script will simplify the pools table by removing technical specifications that are not essential for the resort website.</p>";
echo "<p>The simplified table will focus on guest-facing information like name, description, capacity, and features.</p>";
echo "</div>";

echo "<p><a href='database_schema.php'>📋 View Complete Database Schema</a></p>";
echo "<p><a href='index.php'>🏠 Return to Homepage</a></p>";
?>
