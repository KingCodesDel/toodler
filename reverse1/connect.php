<?php


// Database Configuration
$host = "localhost";
$dbname = "teamtech";   // Change this
$username = "root";               // Change if needed
$password = "";                   // Change if needed

// Create connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form is submitted
if (isset($_POST['submit'])) {

    // Get form data
    $name                = $_POST['name'];
    $email               = $_POST['email'];
    $dob                 = $_POST['dob'];
    $gender              = $_POST['gender'];
    $last_appointment    = $_POST['last_appointment'];
    $next_appointment    = $_POST['next_appointment'];
    $appointment_datetime = $_POST['appointment_datetime'];

    // Simple SQL query
    $sql = "INSERT INTO hospital_data
            (name, email, dob, gender, last_date, next_date, time_date) 
            VALUES 
            ('$name', '$email', '$dob', '$gender', '$last_appointment', '$next_appointment', '$appointment_datetime')";

    if ($conn->query($sql) === TRUE) {
        echo "<h2 style='text-align:center; color:green; margin-top:50px;'>Appointment Submitted Successfully!</h2>";
        echo "<p style='text-align:center;'><a href='appointment.php'>← Go Back to Form</a></p>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>