<?php
session_start();
include '../db.php';

// ✅ Protect page
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Get translation ID
$id = intval($_GET['id']);
$translation = $conn->query("SELECT * FROM translations WHERE id = $id")->fetch_assoc();
if (!$translation) {
    die("Translation not found.");
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $english = $_POST['english'];
    $ngas = $_POST['ngas'];
    $mwaghwavul = $_POST['mwaghwavul'];

    // Handle audio uploads
    $audio_fields = ['english_audio', 'ngas_audio', 'mwaghwavul_audio'];
    foreach ($audio_fields as $field) {
        if (!empty($_FILES[$field]['name'])) {
            $targetDir = "../uploads/";
            if (!is_dir($targetDir)) mkdir($targetDir, 0755, true);
            $fileName = time() . '_' . basename($_FILES[$field]['name']);
            $targetFile = $targetDir . $fileName;
            if (move_uploaded_file($_FILES[$field]['tmp_name'], $targetFile)) {
                $translation[$field] = "uploads/" . $fileName;
            }
        }
    }

    // Update database
    $stmt = $conn->prepare("UPDATE translations SET english=?, ngas=?, mwaghwavul=?, english_audio=?, ngas_audio=?, mwaghwavul_audio=? WHERE id=?");
    $stmt->bind_param(
        "ssssssi",
        $english,
        $ngas,
        $mwaghwavul,
        $translation['english_audio'],
        $translation['ngas_audio'],
        $translation['mwaghwavul_audio'],
        $id
    );
    $stmt->execute();

    header("Location: manage_translations.php");
    exit();
}

// Function to get MIME type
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
<title>Edit Translation | Admin Dashboard</title>
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://unpkg.com/feather-icons"></script>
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
  </nav>
  <div class="p-6 border-t border-indigo-700">
    <a href="logout.php" class="flex items-center justify-center gap-2 px-4 py-2 rounded-lg bg-red-600 hover:bg-red-700 transition">
      <i data-feather="log-out"></i> Logout
    </a>
  </div>
</aside>

<!-- Main content -->
<main class="flex-1 p-10 overflow-y-auto">
  <h1 class="text-4xl font-bold text-indigo-900 mb-6 drop-shadow-lg">Edit Translation</h1>

  <form method="POST" enctype="multipart/form-data" class="bg-white p-8 rounded-xl shadow-lg space-y-6">
    <div>
      <label class="block font-semibold mb-1">English</label>
      <input type="text" name="english" class="w-full border border-gray-300 p-3 rounded-lg" value="<?= htmlspecialchars($translation['english']) ?>" required>
    </div>

    <div>
      <label class="block font-semibold mb-1">Ngas</label>
      <input type="text" name="ngas" class="w-full border border-gray-300 p-3 rounded-lg" value="<?= htmlspecialchars($translation['ngas']) ?>" required>
    </div>

    <div>
      <label class="block font-semibold mb-1">Mwaghwavul</label>
      <input type="text" name="mwaghwavul" class="w-full border border-gray-300 p-3 rounded-lg" value="<?= htmlspecialchars($translation['mwaghwavul']) ?>" required>
    </div>

    <div class="space-y-4">
      <div>
        <label class="block font-semibold mb-1">English Audio</label>
        <?php if ($translation['english_audio']): ?>
          <audio controls class="w-full mb-2">
            <source src="../<?= $translation['english_audio'] ?>" type="<?= getMimeType($translation['english_audio']) ?>">
          </audio>
        <?php endif; ?>
        <input type="file" name="english_audio" class="w-full border border-gray-300 p-2 rounded-lg">
      </div>

      <div>
        <label class="block font-semibold mb-1">Ngas Audio</label>
        <?php if ($translation['ngas_audio']): ?>
          <audio controls class="w-full mb-2">
            <source src="../<?= $translation['ngas_audio'] ?>" type="<?= getMimeType($translation['ngas_audio']) ?>">
          </audio>
        <?php endif; ?>
        <input type="file" name="ngas_audio" class="w-full border border-gray-300 p-2 rounded-lg">
      </div>

      <div>
        <label class="block font-semibold mb-1">Mwaghwavul Audio</label>
        <?php if ($translation['mwaghwavul_audio']): ?>
          <audio controls class="w-full mb-2">
            <source src="../<?= $translation['mwaghwavul_audio'] ?>" type="<?= getMimeType($translation['mwaghwavul_audio']) ?>">
          </audio>
        <?php endif; ?>
        <input type="file" name="mwaghwavul_audio" class="w-full border border-gray-300 p-2 rounded-lg">
      </div>
    </div>

    <button type="submit" class="px-6 py-3 bg-indigo-700 text-white rounded-lg hover:bg-indigo-600 transition">Update Translation</button>
    <a href="manage_translations.php" class="px-6 py-3 bg-gray-400 text-white rounded-lg hover:bg-gray-500 transition">Cancel</a>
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
