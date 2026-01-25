<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: ");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard | Indigenous Translator</title>
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://unpkg.com/feather-icons"></script>
<style>
  /* Smooth sidebar transition */
  .sidebar-enter {
    transform: translateX(-100%);
  }
  .sidebar-enter-active {
    transform: translateX(0);
    transition: transform 0.3s ease;
  }
  .sidebar-exit {
    transform: translateX(0);
  }
  .sidebar-exit-active {
    transform: translateX(-100%);
    transition: transform 0.3s ease;
  }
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
      <a href="manage_users.php" class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-indigo-800 transition">
        <i data-feather="users"></i> Manage Users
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

  <!-- Main content -->
  <main class="flex-1 p-10 overflow-y-auto">
    <h1 class="text-4xl font-bold text-indigo-900 mb-6 drop-shadow-lg">Welcome, <?= htmlspecialchars($_SESSION['admin_user']) ?> 👋</h1>
    <p class="text-gray-700 text-lg mb-6">Use the sidebar to manage translations, users, and review contributions.</p>

    <!-- Quick stats cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <div class="bg-white shadow-lg rounded-xl p-6 hover:shadow-2xl transition transform hover:-translate-y-1">
        <div class="flex items-center gap-3">
          <i data-feather="inbox" class="text-indigo-600"></i>
          <h2 class="text-xl font-semibold">Pending Translations</h2>
        </div>
        <?php
          include 'db.php';
          $pending = $conn->query("SELECT COUNT(*) as total FROM pending_translations WHERE status='pending'")->fetch_assoc()['total'];
        ?>
        <p class="text-3xl font-bold text-indigo-800 mt-4"><?= $pending ?></p>
      </div>

      <div class="bg-white shadow-lg rounded-xl p-6 hover:shadow-2xl transition transform hover:-translate-y-1">
        <div class="flex items-center gap-3">
          <i data-feather="check-circle" class="text-green-600"></i>
          <h2 class="text-xl font-semibold">Approved Translations</h2>
        </div>
        <?php
          $approved = $conn->query("SELECT COUNT(*) as total FROM translations")->fetch_assoc()['total'];
        ?>
        <p class="text-3xl font-bold text-green-700 mt-4"><?= $approved ?></p>
      </div>

      <div class="bg-white shadow-lg rounded-xl p-6 hover:shadow-2xl transition transform hover:-translate-y-1">
        <div class="flex items-center gap-3">
          <i data-feather="users" class="text-yellow-600"></i>
          <h2 class="text-xl font-semibold">Total Users</h2>
        </div>
        <?php
          $users = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'];
        ?>
        <p class="text-3xl font-bold text-yellow-700 mt-4"><?= $users ?></p>
      </div>
    </div>

    <!-- Latest pending translations -->
    <div class="mt-10">
      <h2 class="text-2xl font-bold text-indigo-900 mb-4">Recent Pending Translations</h2>
      <div class="overflow-x-auto bg-white rounded-xl shadow-lg">
        <table class="w-full text-left border-collapse">
          <thead class="bg-indigo-100">
            <tr>
              <th class="px-4 py-2">ID</th>
              <th class="px-4 py-2">English</th>
              <th class="px-4 py-2">Ngas</th>
              <th class="px-4 py-2">Mwaghwavul</th>
              <th class="px-4 py-2">Status</th>
              <th class="px-4 py-2">Submitted At</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $pendingTranslations = $conn->query("SELECT * FROM pending_translations ORDER BY created_at DESC LIMIT 5");
            while ($row = $pendingTranslations->fetch_assoc()):
            ?>
            <tr class="border-t hover:bg-indigo-50 transition">
              <td class="px-4 py-2"><?= $row['id'] ?></td>
              <td class="px-4 py-2"><?= htmlspecialchars($row['english']) ?></td>
              <td class="px-4 py-2"><?= htmlspecialchars($row['ngas']) ?></td>
              <td class="px-4 py-2"><?= htmlspecialchars($row['mwaghwavul']) ?></td>
              <td class="px-4 py-2 capitalize"><?= $row['status'] ?></td>
              <td class="px-4 py-2"><?= $row['created_at'] ?></td>
            </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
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
