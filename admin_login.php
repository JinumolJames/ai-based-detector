<?php 
session_start();
include "db.php";

// ✅ Show errors while testing
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Check if the login form was submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST['logemail'] ?? '';
    $password = $_POST['logpass'] ?? '';

    // Basic validation
    if (empty($email) || empty($password)) {
        header("Location: admin_auth.php?error=empty_fields");
        exit();
    }

    // Use prepared statement to prevent SQL injection
    $sql = "SELECT * FROM admins WHERE email = ?";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Prepare failed: " . $conn->error); // Debugging help
    }

    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if admin account exists
    if ($result->num_rows === 1) {
        $admin = $result->fetch_assoc();

        // ✅ If passwords are plain text in DB, use this:
        if ($password === $admin['password']) {

        // 🔐 If passwords are hashed, use this instead:
        // if (password_verify($password, $admin['password'])) {

            // Login successful – regenerate session ID
            session_regenerate_id(true);
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['name'];

            header("Location: admin_dashboard.php");
            exit();
        } else {
            // Invalid password
            header("Location: admin_auth.php?error=invalid_password");
            exit();
        }
    } else {
        // No such account
        header("Location: admin_auth.php?error=no_account");
        exit();
    }

    $stmt->close();
    $conn->close();
} else {
    // Invalid request method
    header("Location: admin_auth.php");
    exit();
}
?>
