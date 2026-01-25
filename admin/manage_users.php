<?php
session_start();
include '../db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: manage_users.php");
    exit();
}

// Fetch users
$users = $conn->query("SELECT * FROM users ORDER BY created_at DESC");

// Handle search
$searchQuery = '';
if (isset($_GET['search'])) {
    $searchQuery = trim($_GET['search']);
    $stmt = $conn->prepare("SELECT * FROM users WHERE username LIKE ? ORDER BY created_at DESC");
    $like = "%$searchQuery%";
    $stmt->bind_param("s", $like);
    $stmt->execute();
    $users = $stmt->get_result();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Users | Admin</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
</head>
<body class="bg-gray-100">

<div class="flex min-h-screen">
  <!-- Sidebar -->
  <aside class="w-64 bg-indigo-800 text-white flex flex-col">
    <div class="p-4 font-bold text-lg border-b border-indigo-600">Admin Panel</div>
    <nav class="flex-1 p-4 space-y-2">
      <a href="dashboard.php" class="block px-3 py-2 rounded hover:bg-indigo-700">🏠 Dashboard</a>
      <a href="approve_translations.php" class="block px-3 py-2 rounded hover:bg-indigo-700">📥 Pending Translations</a>
      <a href="manage_translations.php" class="block px-3 py-2 rounded hover:bg-indigo-700">✅ Approved Translations</a>
      <a href="manage_users.php" class="block px-3 py-2 rounded bg-indigo-700">👥 Manage Users</a>
    </nav>
    <div class="p-4 border-t border-indigo-600">
      <a href="logout.php" class="block px-3 py-2 rounded bg-red-600 text-center hover:bg-red-700">Logout</a>
    </div>
  </aside>

  <!-- Main Content -->
  <main class="flex-1 p-6 overflow-y-auto">
    <h1 class="text-3xl font-bold text-indigo-800 mb-6">Manage Users</h1>

    <!-- Search + Add -->
    <div class="flex justify-between mb-4">
      <form method="get" class="flex gap-2">
        <input type="text" name="search" placeholder="Search users..." value="<?= htmlspecialchars($searchQuery) ?>"
               class="border p-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
        <button type="submit" class="bg-indigo-700 text-white px-4 rounded hover:bg-indigo-600">Search</button>
      </form>
      <a href="add_user.php" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">➕ Add User</a>
    </div>

    <!-- Users Table -->
    <div class="overflow-x-auto bg-white shadow-lg rounded-xl p-4">
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-indigo-100">
          <tr>
            <th class="px-6 py-3 text-left text-sm font-medium text-indigo-700">ID</th>
            <th class="px-6 py-3 text-left text-sm font-medium text-indigo-700">Username</th>
            <th class="px-6 py-3 text-left text-sm font-medium text-indigo-700">Role</th>
            <th class="px-6 py-3 text-left text-sm font-medium text-indigo-700">Created At</th>
            <th class="px-6 py-3 text-center text-sm font-medium text-indigo-700">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
          <?php if ($users->num_rows > 0): ?>
            <?php while ($user = $users->fetch_assoc()): ?>
              <tr data-aos="fade-up">
                <td class="px-6 py-3"><?= $user['id'] ?></td>
                <td class="px-6 py-3"><?= htmlspecialchars($user['username']) ?></td>
                <td class="px-6 py-3"><?= ucfirst($user['role']) ?></td>
                <td class="px-6 py-3"><?= $user['created_at'] ?></td>
                <td class="px-6 py-3 text-center space-x-2">
                  <a href="edit_user.php?id=<?= $user['id'] ?>" class="text-blue-600 hover:underline">Edit</a>
                  <a href="manage_users.php?delete=<?= $user['id'] ?>" class="text-red-600 hover:underline"
                     onclick="return confirm('Are you sure you want to delete this user?');">Delete</a>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr><td colspan="5" class="px-6 py-4 text-center text-gray-500">No users found.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </main>
</div>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
AOS.init({ duration: 800, once: true });
</script>
</body>
</html>
