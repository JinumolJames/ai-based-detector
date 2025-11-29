<?php
include "db.php";

$name = $_POST['logname'];
$email = $_POST['logemail'];
$password = password_hash($_POST['logpass'], PASSWORD_DEFAULT);

$sql = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$password')";
if ($conn->query($sql) === TRUE) {
    echo "Registration successful. <a href='index.php'>Go back to login</a>";{
        header("Location:index.html");
        exit();
    }
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}
?>