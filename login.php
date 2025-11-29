<?php
include "db.php";

$email = $_POST['logemail'];
$password = $_POST['logpass'];

$sql = "SELECT * FROM users WHERE email = '$email'";
$result = $conn->query($sql);

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();
    if (password_verify($password, $user['password'])) {
        echo "Login successful. Welcome, " . $user['name'];{
            header("Location:index.html");
            exit();
        }
    } else {
        echo "Invalid password.";
    }
} else {
    echo "No user found with this email.";
}
?>