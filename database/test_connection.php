<?php
// Test database connection
require_once '../config/config.php';

try {
    $database = new Database();
    $db = $database->connect();
    
    if ($db) {
        echo "Database connection successful!\n";
        
        // Test if users table exists
        $stmt = $db->prepare("SHOW TABLES LIKE 'users'");
        $stmt->execute();
        $tableExists = $stmt->fetch();
        
        if ($tableExists) {
            echo "Users table exists.\n";
            
            // Test inserting a sample user
            $stmt = $db->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            $result = $stmt->execute(['testuser', 'test@example.com', password_hash('password123', PASSWORD_DEFAULT)]);
            
            if ($result) {
                echo "Sample user inserted successfully.\n";
                
                // Clean up - delete the test user
                $stmt = $db->prepare("DELETE FROM users WHERE username = ?");
                $stmt->execute(['testuser']);
                echo "Test user cleaned up.\n";
            }
        } else {
            echo "Users table does not exist.\n";
        }
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>