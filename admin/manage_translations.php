<?php
session_start();
include '../db.php';

// ✅ Protect page (admins only)
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch approved translations
$translations = $conn->query("SELECT * FROM translations ORDER BY created_at DESC");

// Function to detect MIME type for audio
function getMimeType($filename) {
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    switch ($ext) {
        case 'mp3': return 'audio/mpeg';
        case 'wav': return 'audio/wav';
        case 'ogg': return 'audio/ogg';
        case 'webm': return 'audio/webm';
        default: return 'audio/mpeg';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Translations | Admin Dashboard</title>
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
    <a href="manage_translations.php" class="flex items-center gap-3 px-4 py-2 rounded-lg bg-indigo-800 transition">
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
  <h1 class="text-4xl font-bold text-indigo-900 mb-6 drop-shadow-lg">Approved Translations</h1>

  <div class="overflow-x-auto bg-white rounded-xl shadow-lg">
    <table class="w-full text-left border-collapse">
      <thead class="bg-indigo-100">
        <tr>
          <th class="px-4 py-2">ID</th>
          <th class="px-4 py-2">English</th>
          <th class="px-4 py-2">Ngas</th>
          <th class="px-4 py-2">Mwaghwavul</th>
          <th class="px-4 py-2">Audio</th>
          <th class="px-4 py-2">Created At</th>
          <th class="px-4 py-2">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = $translations->fetch_assoc()): ?>
        <tr class="border-t hover:bg-indigo-50 transition">
          <td class="px-4 py-2"><?= $row['id'] ?></td>
          <td class="px-4 py-2"><?= htmlspecialchars($row['english']) ?></td>
          <td class="px-4 py-2"><?= htmlspecialchars($row['ngas']) ?></td>
          <td class="px-4 py-2"><?= htmlspecialchars($row['mwaghwavul']) ?></td>
          <td class="px-4 py-2 space-y-1">
            <?php if ($row['english_audio']): ?>
              <audio controls class="w-full">
                <source src="../<?= $row['english_audio'] ?>" type="<?= getMimeType($row['english_audio']) ?>">
              </audio>
            <?php endif; ?>
            <?php if ($row['ngas_audio']): ?>
              <audio controls class="w-full">
                <source src="../<?= $row['ngas_audio'] ?>" type="<?= getMimeType($row['ngas_audio']) ?>">
              </audio>
            <?php endif; ?>
            <?php if ($row['mwaghwavul_audio']): ?>
              <audio controls class="w-full">
                <source src="../<?= $row['mwaghwavul_audio'] ?>" type="<?= getMimeType($row['mwaghwavul_audio']) ?>">
              </audio>
            <?php endif; ?>
          </td>
          <td class="px-4 py-2"><?= $row['created_at'] ?></td>
          <td class="px-4 py-2 flex gap-2">
            <a href="edit_translation.php?id=<?= $row['id'] ?>" class="px-3 py-1 rounded bg-yellow-500 hover:bg-yellow-400 text-white flex items-center gap-1">
              <i data-feather="edit-2"></i> Edit
            </a>
            <a href="delete_translation.php?id=<?= $row['id'] ?>" onclick="return confirm('Are you sure?')" class="px-3 py-1 rounded bg-red-600 hover:bg-red-700 text-white flex items-center gap-1">
              <i data-feather="trash-2"></i> Delete
            </a>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</main>

<script>
  feather.replace();
  const toggleBtn = document.getElementById('sidebarToggle');
  const sidebar = document.querySelector('aside');
  toggleBtn?.addEventListener('click', () => sidebar.classList.toggle('-translate-x-full'));
</script>
</body>
</html>
