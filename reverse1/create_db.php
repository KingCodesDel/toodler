<?php
// Database credentials
$host = "localhost";
$username = "root"; 
$password = "";     

// Create connection to MySQL server
$conn = new mysqli($host, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 1. Create the database
$sql_db = "CREATE DATABASE IF NOT EXISTS teamtech";
if ($conn->query($sql_db) === TRUE) {
    echo "Database 'teamtech' created successfully or already exists.<br>";
} else {
    echo "Error creating database: " . $conn->error . "<br>";
}

// 2. Select the database
$conn->select_db("teamtech");

// 3. Create the table
$sql_table = "CREATE TABLE IF NOT EXISTS hospital_data (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255),
    email VARCHAR(255),
    dob VARCHAR(100),
    gender VARCHAR(100),
    last_date VARCHAR(100),
    next_date VARCHAR(100),
    time_date VARCHAR(100)
)";

if ($conn->query($sql_table) === TRUE) {
    echo "Table 'hospital_data' created successfully or already exists.";
} else {
    echo "Error creating table: " . $conn->error;
}

$conn->close();
?>