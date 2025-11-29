<?php
include "db.php";

// List of admin accounts
$admins = [
    ["Alan Binu Mathew", "alanbinu26@gmail.com", "hope123"],
    ["Abhinav R", "abhinav.r335528@gmail.com", "Abhi123"],
    ["Jinumol James", "jinumoljames847@gmail.com", "648422"],
    ["Kezia M David", "keziadavid05@gmail.com", "Kez098"]
];

foreach ($admins as $admin) {
    $name = $admin[0];
    $email = $admin[1];
    $passwordPlain = $admin[2];
    $hashedPassword = password_hash($passwordPlain, PASSWORD_DEFAULT);

    // Check if exists
    $checkSql = "SELECT * FROM admins WHERE email = ?";
    $stmt = $conn->prepare($checkSql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        // Insert
        $insertSql = "INSERT INTO admins (name, email, password) VALUES (?, ?, ?)";
        $insertStmt = $conn->prepare($insertSql);
        $insertStmt->bind_param("sss", $name, $email, $hashedPassword);
        $insertStmt->execute();
        echo "Inserted admin: $name ($email)<br>";
    } else {
        echo "Admin $email already exists.<br>";
    }
}

$conn->close();
?>
