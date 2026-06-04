<?php
// Test database connection
$host = "localhost";
$username = "root";
$password = "";
$database = "college_db";

echo "<h2>Database Connection Test</h2>";

// Test connection to MySQL server
$conn = new mysqli($host, $username, $password);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} else {
    echo "✓ Connected to MySQL server successfully<br>";
}

// Check if database exists
$result = $conn->query("SHOW DATABASES LIKE 'college_db'");
if ($result->num_rows > 0) {
    echo "✓ Database 'college_db' exists<br>";
    
    // Connect to the database
    $conn->select_db($database);
    
    // Check if tables exist
    $tables = ['admin', 'students', 'subjects', 'results'];
    foreach ($tables as $table) {
        $result = $conn->query("SHOW TABLES LIKE '$table'");
        if ($result->num_rows > 0) {
            echo "✓ Table '$table' exists<br>";
        } else {
            echo "✗ Table '$table' missing<br>";
        }
    }
    
    // Check if admin has data
    $result = $conn->query("SELECT COUNT(*) as count FROM admin");
    $row = $result->fetch_assoc();
    echo "✓ Admin table has " . $row['count'] . " records<br>";
    
    // Check if students have data
    $result = $conn->query("SELECT COUNT(*) as count FROM students");
    $row = $result->fetch_assoc();
    echo "✓ Students table has " . $row['count'] . " records<br>";
    
} else {
    echo "✗ Database 'college_db' does not exist<br>";
    echo "<p><strong>You need to:</strong></p>";
    echo "<ol>";
    echo "<li>Go to <a href='http://localhost/phpmyadmin/'>phpMyAdmin</a></li>";
    echo "<li>Create database 'college_db'</li>";
    echo "<li>Import the SQL file: college_db.sql</li>";
    echo "</ol>";
}

$conn->close();

// Check PHP extensions
echo "<h2>PHP Extensions Check</h2>";
if (extension_loaded('mysqli')) {
    echo "✓ MySQLi extension is loaded<br>";
} else {
    echo "✗ MySQLi extension is missing<br>";
}

if (extension_loaded('mbstring')) {
    echo "✓ MBString extension is loaded<br>";
} else {
    echo "✗ MBString extension is missing<br>";
}

if (extension_loaded('gd')) {
    echo "✓ GD extension is loaded<br>";
} else {
    echo "✗ GD extension is missing<br>";
}
?>
