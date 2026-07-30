connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 1. Create Database if not exists
$sqlDb = "CREATE DATABASE IF NOT EXISTS techvibe";
if ($conn->query($sqlDb) === TRUE) {
    echo "Database 'techvibe' created or already exists.";
} else {
    echo "Error creating database: " . $conn->error . "";
}

// Select the database
$conn->select_db("techvibe");

// 2. Create Employees Table
$sqlTable = "CREATE TABLE IF NOT EXISTS employees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    department VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sqlTable) === TRUE) {
    echo "Table 'employees' created or already exists successfully.";
    echo "Go to Employee Management Portal";
} else {
    echo "Error creating table: " . $conn->error . "";
}

$conn->close();
?>