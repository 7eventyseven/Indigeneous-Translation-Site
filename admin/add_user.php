<?php
session_start();
include '../db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $role = $_POST['role'];

    if (empty($username) || empty($password)) {
        $message = "Username and password are required.";
    } else {
        // Check if username exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $message = "Username already exists!";
        } else {
            // Hash password
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $stmt2 = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
            $stmt2->bind_param("sss", $username, $hashedPassword, $role);
            if ($stmt2->execute()) {
                header("Location: manage_users.php");
                exit();
            } else {
                $message = "Failed to add user. Please try again.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add User | Admin Dashboard</title>
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://unpkg.com/feather-icons"></script>
<style>
  .sidebar-enter { transform: translateX(-100%); }
  .sidebar-enter-active { transform: translateX(0); transition: transform 0.3s ease; }
  .sidebar-exit { transform: translateX(0); }
  .sidebar-exit-active { transform: translateX(-100%); transition: transform 0.3s ease; }
</style>
</head>
<body class="bg-gray-100 flex h-screen">

  <!-- Sidebar -->
  <aside class="w-64 bg-indigo-900 text-white flex flex-col shadow-lg relative">
    <div class="p-6 font-bold text-2xl border-b border-indigo-700 flex items-center justify-between">
      <span>Admin Panel</span>
      <button id="sidebarToggle" class="md:hidden text-white hover:text-gray-300">
        <i data-feather="menu"></i>
      </button>
    </div>
    <nav class="flex-1 p-6 space-y-3 overflow-y-auto">
      <a href="dashboard.php" class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-indigo-800 transition">
        <i data-feather="home"></i> Dashboard
      </a>
      <a href="approve_translations.php" class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-indigo-800 transition">
        <i data-feather="inbox"></i> Pending Translations
      </a>
      <a href="manage_translations.php" class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-indigo-800 transition">
        <i data-feather="check-circle"></i> Approved Translations
      </a>
      <a href="manage_users.php" class="flex items-center gap-3 px-4 py-2 rounded-lg bg-indigo-800 transition">
        <i data-feather="users"></i> Manage Users
      </a>
      <a href="contribute_reports.php" class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-indigo-800 transition">
        <i data-feather="file-text"></i> Contribution Reports
      </a>
      <a href="settings.php" class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-indigo-800 transition">
        <i data-feather="settings"></i> Settings
      </a>
    </nav>
    <div class="p-6 border-t border-indigo-700">
      <a href="logout.php" class="flex items-center justify-center gap-2 px-4 py-2 rounded-lg bg-red-600 hover:bg-red-700 transition">
        <i data-feather="log-out"></i> Logout
      </a>
    </div>
  </aside>

  <!-- Main Content -->
  <main class="flex-1 p-10 overflow-y-auto">
    <h1 class="text-4xl font-bold text-indigo-900 mb-6 drop-shadow-lg">Add New User</h1>

    <?php if ($message): ?>
      <div class="mb-4 p-4 bg-red-100 text-red-700 rounded"><?= $message ?></div>
    <?php endif; ?>

    <form method="post" class="bg-white p-6 rounded-xl shadow-lg max-w-md">
      <div class="mb-4">
        <label class="block mb-1 font-semibold">Username</label>
        <input type="text" name="username" class="w-full p-3 border rounded focus:outline-none focus:ring-2 focus:ring-indigo-500" required>
      </div>

      <div class="mb-4">
        <label class="block mb-1 font-semibold">Password</label>
        <input type="password" name="password" class="w-full p-3 border rounded focus:outline-none focus:ring-2 focus:ring-indigo-500" required>
      </div>

      <div class="mb-4">
        <label class="block mb-1 font-semibold">Role</label>
        <select name="role" class="w-full p-3 border rounded focus:outline-none focus:ring-2 focus:ring-indigo-500">
          <option value="contributor">Contributor</option>
          <option value="admin">Admin</option>
        </select>
      </div>

      <div class="flex justify-between">
        <a href="manage_users.php" class="px-4 py-2 rounded bg-gray-300 hover:bg-gray-400">Cancel</a>
        <button type="submit" class="px-4 py-2 rounded bg-indigo-700 text-white hover:bg-indigo-600">Add User</button>
      </div>
    </form>
  </main>

  <script>
    feather.replace();
    const toggleBtn = document.getElementById('sidebarToggle');
    const sidebar = document.querySelector('aside');
    toggleBtn?.addEventListener('click', () => sidebar.classList.toggle('-translate-x-full'));
  </script>
</body>
</html>
