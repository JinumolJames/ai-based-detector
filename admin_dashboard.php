<?php
session_start();

// 🔐 Access control
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_auth.php"); // Redirect to login page if not logged in
    exit();
}

// 🚫 Prevent browser from caching this page
header("Cache-Control: no-cache, no-store, must-revalidate"); // HTTP 1.1
header("Pragma: no-cache"); // HTTP 1.0
header("Expires: 0"); // Proxies
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Admin Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
</head>
<body class= "bg-gray-900 text-white min-h-screen flex items-center justify-center p-4">

  <div class="bg-gray-800 p-10 rounded-2xl shadow-lg max-w-md w-full text-center space-y-6">
    <h1 class="text-3xl font-bold text-indigo-400">Admin Dashboard</h1>
    <p class="text-gray-300"><h1>Welcome, <?php echo htmlspecialchars($_SESSION['admin_name']); ?> 👋</h1></p>

    <div class="flex flex-col gap-4">
      <a href="user_manage.php" class="inline-block bg-indigo-500 hover:bg-indigo-400 text-white font-semibold py-2 px-4 rounded-lg shadow transition">
        USERS
      </a>
      <a href="index.html" class="inline-block bg-white/10 hover:bg-white/20 text-white font-semibold py-2 px-4 rounded-lg shadow transition">
        HOME
      </a>
      <a href="admin_stats.php" class="inline-block bg-white/10 hover:bg-white/20 text-white font-semibold py-2 px-4 rounded-lg shadow transition">
        ANALYTICS
      </a>
      <a href="user_table.php" class="inline-block bg-white/10 hover:bg-white/20 text-white font-semibold py-2 px-4 rounded-lg shadow transition">
         RECORDS
      </a>
      <a href="admin_logout.php" class="inline-block bg-red-600 hover:bg-red-500 text-white font-semibold py-2 px-4 rounded-lg shadow transition">
        LOG OUT 
      </a>
    </div>
  </div>

</body>
</html>
