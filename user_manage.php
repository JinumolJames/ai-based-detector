<?php
// PHP: Establish database connection
$user = 'root';
$password = 'root';
$database = 'test';
$servername = 'localhost';

$mysqli = new mysqli($servername, $user, $password, $database);

if ($mysqli->connect_error) {
    die('Connect Error (' . $mysqli->connect_errno . ') ' . $mysqli->connect_error);
}

// Fetch data
$sql = "SELECT * FROM users ORDER BY created_at ASC";
$result = $mysqli->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>USERS</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white min-h-screen p-6">

  <div class="max-w-6xl mx-auto">
    <!-- Header -->
    <div class="flex items-center justify-between mb-8">
      <h1 class="text-3xl font-bold text-indigo-400">USERS</h1>
      <a href="admin_dashboard.php" class="bg-indigo-500 hover:bg-indigo-400 text-white font-semibold px-4 py-2 rounded shadow transition">
        ← Back to Dashboard
      </a>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto rounded-lg shadow ring-1 ring-white/10">
      <table class="min-w-full divide-y divide-gray-700">
        <thead class="bg-gray-800">
          <tr>
            <th class="px-6 py-3 text-left text-sm font-semibold text-indigo-400">SI NO</th>
            <th class="px-6 py-3 text-left text-sm font-semibold text-indigo-400">Name</th>
            <th class="px-6 py-3 text-left text-sm font-semibold text-indigo-400">Email</th>
            <th class="px-6 py-3 text-left text-sm font-semibold text-indigo-400">Time</th>
          </tr>
        </thead>
        <tbody class="bg-gray-900 divide-y divide-gray-700">
          <?php while($rows = $result->fetch_assoc()) { ?>
          <tr>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-200"><?php echo $rows['id']; ?></td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-200"><?php echo $rows['name']; ?></td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-200"><?php echo $rows['email']; ?></td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-400"><?php echo $rows['created_at']; ?></td>
          </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>

</body>
</html>

<?php $mysqli->close(); ?>
