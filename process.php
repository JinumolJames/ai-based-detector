<?php
// Database connection settings
$servername = "localhost";
$username = "root";
$password = ""; // Update with your DB password
$database = "test";

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form values and sanitize
$first_name = $conn->real_escape_string($_POST['first_name']);
$last_name = $conn->real_escape_string($_POST['last_name']);
$email = $conn->real_escape_string($_POST['email']);
$phone = $conn->real_escape_string($_POST['phone']);
$plan = $conn->real_escape_string($_POST['state']);
$purpose = $conn->real_escape_string($_POST['hosting']);

// Insert into database
$sql = "INSERT INTO upgrade(first_name, last_name, email, phone, plan, purpose)
        VALUES ('$first_name', '$last_name', '$email', '$phone', '$plan', '$purpose')";

if ($conn->query($sql) === TRUE) {
    header("Location: thankyou.html");
    exit();
} else {
    if ($conn->errno === 1062) {
        header("Location: error.html"); // Ensure this file exists
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>
