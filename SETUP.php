<?php
// COMPLETE DATABASE SETUP - RUN THIS ONCE
header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Setup Database - Self-Care Hub</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: Arial, sans-serif; 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
            color: white;
        }
        .container { max-width: 800px; margin: 0 auto; background: rgba(255,255,255,0.1); padding: 40px; border-radius: 20px; }
        h1 { font-size: 32px; margin-bottom: 20px; }
        .step { background: rgba(255,255,255,0.2); padding: 20px; margin: 15px 0; border-radius: 10px; }
        .success { color: #00ff00; font-weight: bold; }
        .error { color: #ff0000; font-weight: bold; }
        .btn { 
            display: inline-block;
            background: white;
            color: #667eea;
            padding: 15px 30px;
            text-decoration: none;
            border-radius: 10px;
            font-weight: bold;
            margin-top: 20px;
            font-size: 18px;
        }
        .btn:hover { background: #f0f0f0; }
        pre { background: rgba(0,0,0,0.3); padding: 15px; border-radius: 8px; overflow-x: auto; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🚀 Self-Care Hub - Database Setup</h1>
        
<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'selfcare';

try {
    echo "<div class='step'>";
    echo "<h3>Step 1: Connecting to MySQL...</h3>";
    
    $conn = new mysqli($host, $user, $pass);
    
    if ($conn->connect_error) {
        throw new Exception("Connection failed: " . $conn->connect_error);
    }
    
    echo "<p class='success'>✅ Connected successfully!</p>";
    echo "</div>";
    
    // Create database
    echo "<div class='step'>";
    echo "<h3>Step 2: Creating database...</h3>";
    $conn->query("CREATE DATABASE IF NOT EXISTS $dbname");
    $conn->select_db($dbname);
    echo "<p class='success'>✅ Database '$dbname' ready!</p>";
    echo "</div>";
    
    // Drop old tables
    echo "<div class='step'>";
    echo "<h3>Step 3: Cleaning old tables...</h3>";
    $conn->query("SET FOREIGN_KEY_CHECKS = 0");
    $conn->query("DROP TABLE IF EXISTS habits");
    $conn->query("DROP TABLE IF EXISTS mood_tracker");
    $conn->query("DROP TABLE IF EXISTS gratitude_journal");
    $conn->query("DROP TABLE IF EXISTS users");
    $conn->query("SET FOREIGN_KEY_CHECKS = 1");
    echo "<p class='success'>✅ Old tables removed!</p>";
    echo "</div>";
    
    // Create users table
    echo "<div class='step'>";
    echo "<h3>Step 4: Creating users table...</h3>";
    $sql = "CREATE TABLE users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        join_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        streak INT DEFAULT 0,
        profile_image VARCHAR(255) DEFAULT 'default.jpg'
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    if (!$conn->query($sql)) {
        throw new Exception("Error creating users table: " . $conn->error);
    }
    echo "<p class='success'>✅ Users table created!</p>";
    echo "</div>";
    
    // Create habits table
    echo "<div class='step'>";
    echo "<h3>Step 5: Creating habits table...</h3>";
    $sql = "CREATE TABLE habits (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        habit_name VARCHAR(50) NOT NULL,
        status TINYINT(1) DEFAULT 0,
        date DATE NOT NULL,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        UNIQUE KEY unique_habit (user_id, habit_name, date)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    if (!$conn->query($sql)) {
        throw new Exception("Error creating habits table: " . $conn->error);
    }
    echo "<p class='success'>✅ Habits table created!</p>";
    echo "</div>";
    
    // Create mood_tracker table
    echo "<div class='step'>";
    echo "<h3>Step 6: Creating mood_tracker table...</h3>";
    $sql = "CREATE TABLE mood_tracker (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        mood VARCHAR(20) NOT NULL,
        note TEXT,
        date DATE NOT NULL,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        UNIQUE KEY unique_mood (user_id, date)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    if (!$conn->query($sql)) {
        throw new Exception("Error creating mood_tracker table: " . $conn->error);
    }
    echo "<p class='success'>✅ Mood tracker table created!</p>";
    echo "</div>";
    
    // Create gratitude_journal table
    echo "<div class='step'>";
    echo "<h3>Step 7: Creating gratitude_journal table...</h3>";
    $sql = "CREATE TABLE gratitude_journal (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        entry TEXT NOT NULL,
        date DATE NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        UNIQUE KEY unique_gratitude (user_id, date)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    if (!$conn->query($sql)) {
        throw new Exception("Error creating gratitude_journal table: " . $conn->error);
    }
    echo "<p class='success'>✅ Gratitude journal table created!</p>";
    echo "</div>";
    
    $conn->close();
    
    echo "<div class='step' style='background: rgba(0,255,0,0.2); border: 2px solid #00ff00;'>";
    echo "<h2 style='font-size: 28px;'>🎉 SUCCESS! All Done!</h2>";
    echo "<p style='font-size: 18px; margin-top: 15px;'>Your database is now properly configured with:</p>";
    echo "<ul style='margin: 15px 0 15px 30px; font-size: 16px;'>";
    echo "<li>✅ users (with name, email, password)</li>";
    echo "<li>✅ habits (for daily tracking)</li>";
    echo "<li>✅ mood_tracker (for emotions)</li>";
    echo "<li>✅ gratitude_journal (for gratitude)</li>";
    echo "</ul>";
    echo "<a href='index.php' class='btn'>🚀 Go to Homepage</a>";
    echo "<p style='margin-top: 20px; font-size: 14px; opacity: 0.8;'>You can delete SETUP.php and setup-database.php after this.</p>";
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div class='step' style='background: rgba(255,0,0,0.2); border: 2px solid #ff0000;'>";
    echo "<h3 class='error'>❌ Error Occurred</h3>";
    echo "<p class='error'>" . $e->getMessage() . "</p>";
    echo "<h4 style='margin-top: 20px;'>Troubleshooting:</h4>";
    echo "<ul style='margin-left: 20px;'>";
    echo "<li>Make sure XAMPP MySQL is running (green status)</li>";
    echo "<li>Check XAMPP Control Panel</li>";
    echo "<li>Try restarting MySQL</li>";
    echo "</ul>";
    echo "</div>";
}
?>
    </div>
</body>
</html>
