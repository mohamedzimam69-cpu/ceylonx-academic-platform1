<?php
/**
 * Simple test file to verify WAMP setup is working
 */

echo "<h1>CeylonX - WAMP Connection Test</h1>";

// Test PHP
echo "<h2>✅ PHP is working!</h2>";
echo "<p>PHP Version: " . phpversion() . "</p>";

// Test database connection
try {
    require_once 'config/database.php';
    $database = new Database();
    $conn = $database->getConnection();
    
    if ($conn) {
        echo "<h2>✅ Database connection successful!</h2>";
        
        // Test if tables exist
        $stmt = $conn->prepare("SHOW TABLES");
        $stmt->execute();
        $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        echo "<h3>Database Tables:</h3>";
        echo "<ul>";
        foreach ($tables as $table) {
            echo "<li>$table</li>";
        }
        echo "</ul>";
        
        // Test admin user
        $stmt = $conn->prepare("SELECT username FROM admin_users WHERE username = 'admin'");
        $stmt->execute();
        if ($stmt->rowCount() > 0) {
            echo "<h3>✅ Admin user exists</h3>";
        } else {
            echo "<h3>❌ Admin user not found</h3>";
        }
        
    } else {
        echo "<h2>❌ Database connection failed!</h2>";
    }
    
} catch (Exception $e) {
    echo "<h2>❌ Database Error</h2>";
    echo "<p>Error: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<h3>Next Steps:</h3>";
echo "<ul>";
echo "<li><a href='index.php'>Visit Main Website</a></li>";
echo "<li><a href='admin/login.php'>Access Admin Panel</a></li>";
echo "<li><a href='setup.php'>Run Full Setup</a></li>";
echo "</ul>";

echo "<p><strong>Note:</strong> Delete this test file after verification.</p>";
?>

<style>
body {
    font-family: Arial, sans-serif;
    max-width: 800px;
    margin: 0 auto;
    padding: 20px;
    background-color: #f5f5f5;
}

h1, h2, h3 {
    color: #333;
}

ul {
    background: white;
    padding: 15px;
    border-radius: 5px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

p {
    background: white;
    padding: 10px;
    border-radius: 5px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

a {
    color: #007bff;
    text-decoration: none;
}

a:hover {
    text-decoration: underline;
}
</style>