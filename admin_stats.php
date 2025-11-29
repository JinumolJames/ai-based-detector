<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    exit('Unauthorized');
}

// DB connection
$conn = new mysqli('localhost', 'root', 'root', 'test');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Total registered users
$userResult = $conn->query("SELECT COUNT(*) AS total_users FROM users");
$userRow = $userResult->fetch_assoc();
$totalUsers = $userRow['total_users'];

// Total upgrade form submissions
$upgradeResult = $conn->query("SELECT COUNT(*) AS total_upgrades FROM upgrade");
$upgradeRow = $upgradeResult->fetch_assoc();
$totalUpgrades = $upgradeRow['total_upgrades'];

// Upgrade page views
$pageResult = $conn->query("SELECT COUNT(*) AS views FROM page_views WHERE page_name='upgrade'");
$pageRow = $pageResult->fetch_assoc();
$upgradeViews = $pageRow['views'];

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Admin Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white min-h-screen p-6">

  <!-- Header -->
  <div class="max-w-6xl mx-auto">
    <div class="flex items-center justify-between mb-8">
      <h1 class="text-3xl font-bold text-indigo-400">Dashboard Statistics</h1>
      <a href="admin_dashboard.php" class="bg-indigo-500 hover:bg-indigo-400 text-white font-semibold px-4 py-2 rounded shadow transition">
         ← Back to Dashboard
      </a>
    </div>

    <!-- Statistics Boxes -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
      <div class="bg-gray-800 rounded-xl p-6 shadow text-center">
        <h3 class="text-xl font-semibold text-indigo-300">Registered Users</h3>
        <p class="text-3xl mt-2 text-white"><?php echo $totalUsers; ?></p>
      </div>

      <div class="bg-gray-800 rounded-xl p-6 shadow text-center">
        <h3 class="text-xl font-semibold text-indigo-300">Upgrade Requests</h3>
        <p class="text-3xl mt-2 text-white"><?php echo $totalUpgrades; ?></p>
      </div>

      <div class="bg-gray-800 rounded-xl p-6 shadow text-center">
        <h3 class="text-xl font-semibold text-indigo-300">Upgrade Page Views</h3>
        <p class="text-3xl mt-2 text-white"><?php echo $upgradeViews; ?></p>
      </div>
    </div>
  </div>

</body>
</html>
