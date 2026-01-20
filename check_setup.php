<?php
/**
 * Database Setup Checker
 * Run this file in your browser to check your database setup
 * URL: http://localhost/week8/check_setup.php
 */

echo "<style>
    body { font-family: Arial, sans-serif; max-width: 800px; margin: 50px auto; padding: 20px; }
    .success { color: green; font-weight: bold; }
    .error { color: red; font-weight: bold; }
    .warning { color: orange; font-weight: bold; }
    pre { background: #f4f4f4; padding: 10px; border-radius: 4px; }
</style>";

echo "<h1>Database Setup Checker</h1>";

// Check 1: Can we connect to MySQL server?
echo "<h2>Step 1: Checking MySQL Connection...</h2>";
$host = 'localhost';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host", $user, $pass);
    echo "<p class='success'>✓ MySQL server is running and accessible</p>";
} catch (PDOException $e) {
    echo "<p class='error'>✗ Cannot connect to MySQL server</p>";
    echo "<p>Error: " . $e->getMessage() . "</p>";
    echo "<p><strong>Solution:</strong> Start MySQL in XAMPP Control Panel</p>";
    exit;
}

// Check 2: Does the database exist?
echo "<h2>Step 2: Checking if 'school_db' exists...</h2>";
try {
    $pdo = new PDO("mysql:host=$host;dbname=school_db", $user, $pass);
    echo "<p class='success'>✓ Database 'school_db' exists</p>";
} catch (PDOException $e) {
    echo "<p class='error'>✗ Database 'school_db' does not exist</p>";
    echo "<p><strong>Creating database now...</strong></p>";
    
    try {
        $pdo = new PDO("mysql:host=$host", $user, $pass);
        $pdo->exec("CREATE DATABASE school_db");
        echo "<p class='success'>✓ Database 'school_db' created successfully!</p>";
        $pdo = new PDO("mysql:host=$host;dbname=school_db", $user, $pass);
    } catch (PDOException $e) {
        echo "<p class='error'>✗ Failed to create database</p>";
        echo "<p>Error: " . $e->getMessage() . "</p>";
        exit;
    }
}

// Check 3: Does the employees table exist?
echo "<h2>Step 3: Checking if 'employees' table exists...</h2>";
try {
    $result = $pdo->query("SHOW TABLES LIKE 'employees'");
    if ($result->rowCount() > 0) {
        echo "<p class='success'>✓ Table 'employees' exists</p>";
    } else {
        echo "<p class='warning'>⚠ Table 'employees' does not exist</p>";
        echo "<p><strong>Creating table now...</strong></p>";
        
        $sql = "CREATE TABLE employees (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100),
            title VARCHAR(100),
            skills TEXT
        )";
        
        $pdo->exec($sql);
        echo "<p class='success'>✓ Table 'employees' created successfully!</p>";
    }
} catch (PDOException $e) {
    echo "<p class='error'>✗ Error checking/creating table</p>";
    echo "<p>Error: " . $e->getMessage() . "</p>";
    exit;
}

// Check 4: Count records
echo "<h2>Step 4: Checking table contents...</h2>";
try {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM employees");
    $count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
    echo "<p class='success'>✓ Table has {$count} employee(s)</p>";
    
    if ($count == 0) {
        echo "<p class='warning'>⚠ No employees in database</p>";
        echo "<p><strong>Adding sample data...</strong></p>";
        
        $pdo->exec("INSERT INTO employees (name, title, skills) VALUES 
            ('John Doe', 'Software Developer', 'PHP, JavaScript, MySQL'),
            ('Jane Smith', 'Project Manager', 'Leadership, Agile, Communication')");
        
        echo "<p class='success'>✓ Added 2 sample employees</p>";
    }
} catch (PDOException $e) {
    echo "<p class='error'>✗ Error querying table</p>";
    echo "<p>Error: " . $e->getMessage() . "</p>";
}

// Final status
echo "<hr>";
echo "<h2>✅ Setup Complete!</h2>";
echo "<p>Your database is ready to use.</p>";
echo "<p><a href='index.php' style='display: inline-block; background: #5a6c7d; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px;'>Go to Application</a></p>";
?>

