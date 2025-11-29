<?php
$host = "localhost";
$user = "root";
$password = "root"; // change if your MySQL has one
$dbname = "test";

$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
