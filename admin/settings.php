<?php
session_start();
include '../db.php';

// ✅ Protect page
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$message = "";

// Handle password reset
if (isset($_POST['current_password'], $_POST['new_password'], $_POST['confirm_password'])) {
    $adminId = $_SESSION['admin_id'];
    $current = $_POST['current_password'];
    $new = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];

    if ($new !== $confirm) {
        $message = "❌ New password and confirm password do not match!";
    } else {
        // Fetch current password hash
        $stmt = $conn->prepare("SELECT password FROM users WHERE id = ? AND role='admin'");
        $stmt->bind_param("i", $adminId);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();

        if ($result && password_verify($current, $result['password'])) {
            // Update password
            $newHash = password_hash($new, PASSWORD_DEFAULT);
            $update = $conn->prepare("UPDATE users SET password=? WHERE id=?");
            $update->bind_param("si", $newHash, $adminId);
            $update->execute();
            $message = "✅ Password updated successfully!";
        } else {
            $message = "❌ Current password is incorrect!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Settings | Admin</title>
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://unpkg.com/feather-icons"></script>
</head>
<body class="bg-gray-100 flex h-screen">

<!-- Sidebar (same as dashboard) -->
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
    <a href="manage_users.php" class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-indigo-800 transition">
      <i data-feather="users"></i> Manage Users
    </a>
    <a href="contribute_reports.php" class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-indigo-800 transition">
      <i data-feather="file-text"></i> Contribution Reports
    </a>
    <a href="settings.php" class="flex items-center gap-3 px-4 py-2 rounded-lg bg-indigo-800 transition">
      <i data-feather="settings"></i> Settings
    </a>
  </nav>
  <div class="p-6 border-t border-indigo-700">
    <a href="logout.php" class="flex items-center justify-center gap-2 px-4 py-2 rounded-lg bg-red-600 hover:bg-red-700 transition">
      <i data-feather="log-out"></i> Logout
    </a>
  </div>
</aside>

<!-- Main content -->
<main class="flex-1 p-10 overflow-y-auto">
  <h1 class="text-4xl font-bold text-indigo-900 mb-6 drop-shadow-lg">Settings</h1>
  <p class="text-gray-700 mb-6">Change your password below:</p>

  <?php if ($message): ?>
    <div class="mb-4 p-4 rounded-lg <?= strpos($message, '❌') !== false ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' ?>">
      <?= $message ?>
    </div>
  <?php endif; ?>

  <div class="bg-white shadow-lg rounded-xl p-8 max-w-lg">
    <form method="POST" class="space-y-4">
      <div>
        <label class="block font-medium text-gray-700">Current Password</label>
        <input type="password" name="current_password" required
               class="w-full border border-gray-300 p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
      </div>
      <div>
        <label class="block font-medium text-gray-700">New Password</label>
        <input type="password" name="new_password" required
               class="w-full border border-gray-300 p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
      </div>
      <div>
        <label class="block font-medium text-gray-700">Confirm New Password</label>
        <input type="password" name="confirm_password" required
               class="w-full border border-gray-300 p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
      </div>
      <button type="submit" class="bg-indigo-700 text-white px-6 py-3 rounded-lg hover:bg-indigo-600 transition w-full">
        Update Password
      </button>
    </form>
  </div>
</main>

<script>
  feather.replace();
  const toggleBtn = document.getElementById('sidebarToggle');
  const sidebar = document.querySelector('aside');

  toggleBtn?.addEventListener('click', () => {
    sidebar.classList.toggle('-translate-x-full');
  });
</script>

</body>
</html>
