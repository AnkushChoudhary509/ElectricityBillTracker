<?php
// database.php - MySQL Database Connection with PERFECT Backend Setup

function connectDatabase() {
    $host = 'localhost';
    $username = 'root';
    $password = '';
    $dbname = 'electricity_tracker';
    
    // First connect to MySQL server (without database)
    $connection = mysqli_connect($host, $username, $password);
    
    if (!$connection) {
        die("Connection failed: " . mysqli_connect_error());
    }
    
    // Create database if it doesn't exist
    $createDB = "CREATE DATABASE IF NOT EXISTS $dbname";
    mysqli_query($connection, $createDB);
    
    // Select the database
    mysqli_select_db($connection, $dbname);
    
    // Create table if it doesn't exist with UNIQUE constraint
    $createTable = "CREATE TABLE IF NOT EXISTS electricity_usage (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_name VARCHAR(50) NOT NULL,
        day INT NOT NULL,
        units_consumed DECIMAL(10,2) NOT NULL,
        cost_per_unit DECIMAL(10,2) DEFAULT 2.00,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY unique_user_day (user_name, day)
    )";
    mysqli_query($connection, $createTable);
    
    // Check if data already exists (safer check)
    $checkData = "SELECT COUNT(*) as count FROM electricity_usage WHERE user_name = 'Ankush'";
    $result = mysqli_query($connection, $checkData);
    $row = mysqli_fetch_assoc($result);
    
    // Insert sample data only if Ankush's data doesn't exist
    if ($row['count'] == 0) {
        insertSampleData($connection);
    }
    
    return $connection;
}

function insertSampleData($connection) {
    // Use INSERT IGNORE to prevent duplicate entries
    $insertSQL = "INSERT IGNORE INTO electricity_usage (user_name, day, units_consumed) VALUES
        ('Ankush', 1, 25.50), ('Ankush', 2, 28.30), ('Ankush', 3, 22.10), ('Ankush', 4, 30.40), ('Ankush', 5, 26.70), ('Ankush', 6, 24.80), ('Ankush', 7, 29.20),
        ('Sourav', 1, 18.20), ('Sourav', 2, 21.60), ('Sourav', 3, 19.40), ('Sourav', 4, 23.80), ('Sourav', 5, 20.10), ('Sourav', 6, 22.30), ('Sourav', 7, 25.70),
        ('Rohit', 1, 32.10), ('Rohit', 2, 28.90), ('Rohit', 3, 35.20), ('Rohit', 4, 31.60), ('Rohit', 5, 29.80), ('Rohit', 6, 33.40), ('Rohit', 7, 30.50),
        ('Nitin', 1, 15.80), ('Nitin', 2, 17.20), ('Nitin', 3, 14.90), ('Nitin', 4, 19.30), ('Nitin', 5, 16.50), ('Nitin', 6, 18.10), ('Nitin', 7, 20.40),
        ('Jaspreet', 1, 27.30), ('Jaspreet', 2, 24.60), ('Jaspreet', 3, 26.80), ('Jaspreet', 4, 28.10), ('Jaspreet', 5, 25.90), ('Jaspreet', 6, 27.70), ('Jaspreet', 7, 31.20)";
    
    mysqli_query($connection, $insertSQL);
}

function getAllUsers($connection) {
    $sql = "SELECT DISTINCT user_name FROM electricity_usage ORDER BY user_name";
    $result = mysqli_query($connection, $sql);
    
    $users = [];
    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $users[] = $row['user_name'];
        }
    }
    return $users;
}

function getUsageData($connection, $userName, $startDay, $endDay) {
    // Sanitize input to prevent SQL injection
    $userName = mysqli_real_escape_string($connection, $userName);
    $startDay = (int)$startDay;
    $endDay = (int)$endDay;
    
    $sql = "SELECT day, units_consumed, cost_per_unit FROM electricity_usage WHERE user_name = '$userName' AND day BETWEEN $startDay AND $endDay ORDER BY day";
    $result = mysqli_query($connection, $sql);
    
    $data = [];
    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
    }
    return $data;
}

// Function to close database connection
function closeDatabase($connection) {
    if ($connection) {
        mysqli_close($connection);
    }
}
?>