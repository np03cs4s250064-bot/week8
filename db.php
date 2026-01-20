<?php
$host = 'localhost';
$db = 'school_db';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_PERSISTENT => false,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"
        ]
    );
} catch (PDOException $e) {
    // Show detailed error message for debugging
    $errorMessage = "<h2>Database Connection Error</h2>";
    $errorMessage .= "<p><strong>Error:</strong> " . $e->getMessage() . "</p>";
    $errorMessage .= "<h3>Troubleshooting Steps:</h3>";
    $errorMessage .= "<ol>";
    $errorMessage .= "<li>Make sure MySQL is running in XAMPP Control Panel</li>";
    $errorMessage .= "<li>Check if the database 'school_db' exists</li>";
    $errorMessage .= "<li>Run the setup_database.sql file to create the database</li>";
    $errorMessage .= "<li>Verify database credentials in db.php</li>";
    $errorMessage .= "</ol>";
    $errorMessage .= "<h3>To create the database:</h3>";
    $errorMessage .= "<p>1. Open phpMyAdmin at <a href='http://localhost/phpmyadmin'>http://localhost/phpmyadmin</a></p>";
    $errorMessage .= "<p>2. Click 'SQL' tab and paste the contents of setup_database.sql</p>";
    $errorMessage .= "<p>OR run this in MySQL command line:</p>";
    $errorMessage .= "<pre>mysql -u root -p < setup_database.sql</pre>";
    die($errorMessage);
}

