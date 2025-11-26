<?php
// Database configuration
 $host = 'localhost';
 $user = 'root';
 $pass = '';
 $dbname = 'crud_app';

// Create connection
 $conn = new mysqli($host, $user, $pass);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database
 $sql = "CREATE DATABASE IF NOT EXISTS $dbname";
if ($conn->query($sql) === TRUE) {
    echo "Database created successfully or already exists<br>";
} else {
    die("Error creating database: " . $conn->error);
}

// Select the database
 $conn->select_db($dbname);

// Create users table
 $sql = "CREATE TABLE IF NOT EXISTS users (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    echo "Users table created successfully or already exists<br>";
} else {
    die("Error creating users table: " . $conn->error);
}

// Create items table
 $sql = "CREATE TABLE IF NOT EXISTS items (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    user_id INT(11),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
)";

if ($conn->query($sql) === TRUE) {
    echo "Items table created successfully or already exists<br>";
} else {
    die("Error creating items table: " . $conn->error);
}

// Create a default admin user if not exists
 $username = 'admin';
 $email = 'admin@example.com';
 $password = password_hash('admin123', PASSWORD_DEFAULT);

// Check if admin user exists
 $checkUser = "SELECT * FROM users WHERE username = ?";
 $stmt = $conn->prepare($checkUser);
 $stmt->bind_param("s", $username);
 $stmt->execute();
 $result = $stmt->get_result();

if ($result->num_rows === 0) {
    // Insert admin user
    $insertUser = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($insertUser);
    $stmt->bind_param("sss", $username, $email, $password);
    
    if ($stmt->execute()) {
        echo "Default admin user created successfully<br>";
        echo "Username: admin<br>";
        echo "Password: admin123<br>";
    } else {
        echo "Error creating admin user: " . $conn->error . "<br>";
    }
} else {
    echo "Admin user already exists<br>";
}

echo "<h3>Database setup completed successfully!</h3>";
echo "<p><a href='index.php'>Go to Login Page</a></p>";

 $conn->close();
?>