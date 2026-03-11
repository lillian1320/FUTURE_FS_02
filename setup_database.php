<?php

// Run this file once to set up the database
// Access this file in your browser: http://localhost/FUTURE_FS_02/setup_database.php

$conn = mysqli_connect("localhost", "root", "");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Create database if not exists
$sql = "CREATE DATABASE IF NOT EXISTS crm_system";
if (mysqli_query($conn, $sql)) {
    echo "Database created successfully<br>";
} else {
    echo "Error creating database: " . mysqli_error($conn) . "<br>";
}

mysqli_select_db($conn, "crm_system");

// Create leads table
$table_sql = "CREATE TABLE IF NOT EXISTS leads (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    status VARCHAR(20) DEFAULT 'New',
    lead_source VARCHAR(100),
    follow_up_date DATE,
    notes TEXT,
    created_by VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if (mysqli_query($conn, $table_sql)) {
    echo "Leads table created successfully<br>";
} else {
    echo "Error creating leads table: " . mysqli_error($conn) . "<br>";
}

// Add columns if they don't exist (MySQL syntax)
@mysqli_query($conn, "ALTER TABLE leads ADD COLUMN IF NOT EXISTS follow_up_date DATE NULL");
@mysqli_query($conn, "ALTER TABLE leads ADD COLUMN IF NOT EXISTS lead_source VARCHAR(100) NULL");
@mysqli_query($conn, "ALTER TABLE leads ADD COLUMN IF NOT EXISTS created_by VARCHAR(100) NULL");

echo "Database setup complete!<br>";

// Show current table structure
$result = mysqli_query($conn, "SHOW COLUMNS FROM leads");
echo "<br>Current table columns:<br>";
while ($row = mysqli_fetch_assoc($result)) {
    echo "- " . $row['Field'] . "<br>";
}

mysqli_close($conn);

?>

