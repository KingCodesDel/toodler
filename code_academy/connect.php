<?php

// Database Connection
$host = "localhost";
$user = "root";
$pass = "";
$db = "obafemi";   // Change this

$conn = new mysqli($host, $user, $pass, $db);

// Check Connection
if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

// Get Form Data
$first_name = $_POST['first_name'];
$middle_name = $_POST['middle_name'];
$last_name = $_POST['last_name'];
$email = $_POST['email'];
$password = $_POST['password'];
$gender = $_POST['gender'];
$date_of_birth = $_POST['date_of_birth'];
$father_name = $_POST['father_name'];
$mother_name = $_POST['mother_name'];
$state_of_origin = $_POST['state_of_origin'];
$phone = $_POST['phone'];
$lega = $_POST['lega'];
$utme_score = $_POST['utme_score'];

// Insert Query
$sql = "INSERT INTO students
(first_name, middle_name, last_name, email, password, gender, date_of_birth, father_name, mother_name, state_of_origin, phone, lega, utme_score)

VALUES
(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "sssssssssssss",
    $first_name,
    $middle_name,
    $last_name,
    $email,
    $password,
    $gender,
    $date_of_birth,
    $father_name,
    $mother_name,
    $state_of_origin,
    $phone,
    $lega,
    $utme_score
);

if ($stmt->execute()) {
    echo "<h2 style='color:green;'>Registration Successful!</h2>";
} else {
    echo "<h2 style='color:red;'>Error: " . $stmt->error . "</h2>";
}

$stmt->close();
$conn->close();

?>