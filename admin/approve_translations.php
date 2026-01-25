<?php
session_start();
include '../db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$pending = $conn->query("SELECT * FROM pending_translations WHERE status='pending' ORDER BY created_at DESC");

function getMimeType($filename) {
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    return match($ext) {
        'mp3' => 'audio/mpeg',
        'wav' => 'audio/wav',
        'ogg' => 'audio/ogg',
        'webm' => 'audio/webm',
        default => 'audio/mpeg',
    };
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Approve Translations | Admin</title>
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
</head>
<body class="bg-gray-100">

<div class="flex min-h-screen">
  <!-- Sidebar -->
  <aside class="w-64 bg-indigo-800 text-white flex flex-col">
    <div class="p-4 font-bold text-lg border-b border-indigo-600">Admin Panel</div>
    <nav class="flex-1 p-4 space-y-2">
      <a href="dashboard.php" class="block px-3 py-2 rounded hover:bg-indigo-700">🏠 Dashboard</a>
      <a href="approve_translations.php" class="block px-3 py-2 rounded bg-indigo-700">📥 Pending Translations</a>
      <a href="manage_translations.php" class="block px-3 py-2 rounded hover:bg-indigo-700">✅ Approved Translations</a>
      <a href="manage_users.php" class="block px-3 py-2 rounded hover:bg-indigo-700">👥 Manage Users</a>
    </nav>
    <div class="p-4 border-t border-indigo-600">
      <a href="logout.php" class="block px-3 py-2 rounded bg-red-600 text-center hover:bg-red-700">Logout</a>
    </div>
  </aside>

  <!-- Main Content -->
  <main class="flex-1 p-6 overflow-y-auto">
    <h1 class="text-3xl font-bold text-indigo-800 mb-6">Pending Translations</h1>

    <?php if ($pending->num_rows > 0): ?>
      <div class="grid gap-6">
        <?php while ($row = $pending->fetch_assoc()): ?>
          <div class="bg-white shadow-lg rounded-xl p-6" id="translation-<?= $row['id'] ?>" data-aos="fade-up">
            <h2 class="font-bold text-indigo-700 mb-2">ID: <?= $row['id'] ?></h2>

            <!-- Editable Inputs with TTS Preview -->
            <?php foreach (['english','ngas','mwaghwavul'] as $lang): ?>
              <label class="block font-semibold"><?= ucfirst($lang) ?></label>
              <div class="flex gap-2 mb-2">
                <input type="text" class="flex-1 border p-2 rounded editable-field" value="<?= htmlspecialchars($row[$lang]) ?>" data-field="<?= $lang ?>">
                <button type="button" class="bg-blue-500 text-white px-3 rounded hover:bg-blue-600 tts-btn" data-field="<?= $lang ?>">🔊 Preview</button>
              </div>

              <!-- Existing audio -->
              <?php if (!empty($row[$lang.'_audio'])): ?>
                <p class="text-sm text-gray-500">Current Audio:</p>
                <audio controls class="w-full mb-2">
                  <source src="../<?= $row[$lang.'_audio'] ?>" type="<?= getMimeType('../'.$row[$lang.'_audio']) ?>">
                </audio>
              <?php endif; ?>

              <!-- Upload new audio -->
              <input type="file" class="w-full mb-4 audio-upload" data-field="<?= $lang ?>_audio" accept="audio/*">
            <?php endforeach; ?>

            <!-- Actions -->
            <div class="flex gap-2 mt-4">
              <button class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded approve-btn" data-id="<?= $row['id'] ?>">✅ Approve</button>
              <button class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded reject-btn" data-id="<?= $row['id'] ?>">❌ Reject</button>
            </div>

            <p class="mt-2 text-sm text-gray-500" id="status-<?= $row['id'] ?>"></p>
          </div>
        <?php endwhile; ?>
      </div>
    <?php else: ?>
      <p class="text-gray-700">No pending translations.</p>
    <?php endif; ?>
  </main>
</div>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
AOS.init({ duration: 800, once: true });

// TTS Preview
document.querySelectorAll('.tts-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    const field = btn.dataset.field;
    const input = btn.closest('div').querySelector('.editable-field[data-field="'+field+'"]');
    const text = input.value.trim();
    if (text && 'speechSynthesis' in window) {
      const utter = new SpeechSynthesisUtterance(text);
      utter.lang = 'en-US'; // You can customize per language if needed
      utter.rate = 1;
      utter.pitch = 1;
      window.speechSynthesis.speak(utter);
    }
  });
});

// Approve with editable text and audio
document.querySelectorAll('.approve-btn').forEach(btn => {
  btn.addEventListener('click', async () => {
    const id = btn.dataset.id;
    const card = document.getElementById('translation-' + id);
    const inputs = card.querySelectorAll('input[data-field]');
    const formData = new FormData();

    formData.append('id', id);
    formData.append('action', 'approve');

    inputs.forEach(input => {
      if (input.type === 'file' && input.files[0]) {
        formData.append(input.dataset.field, input.files[0]);
      } else {
        formData.append(input.dataset.field, input.value);
      }
    });

    const res = await axios.post('ajax_admin_approve.php', formData, {
      headers: { 'Content-Type': 'multipart/form-data' }
    });

    document.getElementById('status-' + id).textContent = res.data.message;
    if (res.data.success) card.remove();
  });
});

// Reject
document.querySelectorAll('.reject-btn').forEach(btn => {
  btn.addEventListener('click', async () => {
    const id = btn.dataset.id;
    const res = await axios.post('ajax_admin_approve.php', { id, action: 'reject' });
    document.getElementById('status-' + id).textContent = res.data.message;
    if (res.data.success) document.getElementById('translation-' + id).remove();
  });
});
</script>
</body>
</html>
