<?php
// contribute.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    include 'db.php'; // $conn (MySQLi)

    $english = trim($_POST['english']);
    $language = $_POST['language'];
    $local_word = trim($_POST['local_word']);

    // Upload directory
    $uploadDir = "uploads/audio/";
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

    $audio_path = null;
    if (!empty($_FILES['local_audio']['name'])) {
        $ext = pathinfo($_FILES['local_audio']['name'], PATHINFO_EXTENSION) ?: "webm";
        $audio_path = $uploadDir . time() . "_" . $language . "." . $ext;
        if (!move_uploaded_file($_FILES['local_audio']['tmp_name'], $audio_path)) {
            echo "<p class='text-red-600'>❌ Failed to save audio file.</p>";
            exit;
        }
    }

    // Insert into DB
    if ($language === "ngas") {
        $stmt = $conn->prepare("INSERT INTO pending_translations 
            (english, ngas, ngas_audio, status) 
            VALUES (?, ?, ?, 'pending')");
        $stmt->bind_param("sss", $english, $local_word, $audio_path);
    } else {
        $stmt = $conn->prepare("INSERT INTO pending_translations 
            (english, mwaghwavul, mwaghwavul_audio, status) 
            VALUES (?, ?, ?, 'pending')");
        $stmt->bind_param("sss", $english, $local_word, $audio_path);
    }

    if ($stmt->execute()) {
        echo "<p class='text-green-600 text-center mt-4'>✅ Contribution submitted for review.</p>";
    } else {
        echo "<p class='text-red-600 text-center mt-4'>❌ Error: " . $stmt->error . "</p>";
    }

    $stmt->close();
    $conn->close();
    exit; // stop HTML when handling POST
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Contribute Translation</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-r from-indigo-100 via-white to-indigo-50 text-gray-800">

  <!-- Header -->
  <header class="bg-indigo-900/90 text-white shadow-md backdrop-blur-md">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
      <h1 class="text-2xl font-bold tracking-wide">Indigenous Translator</h1>
      <nav class="space-x-6 hidden md:flex">
        <a href="index.php" class="hover:text-gray-300 transition">Home</a>
        <a href="about.php" class="hover:text-gray-300 transition">About</a>
        <a href="contribute.php" class="hover:text-gray-300 transition font-semibold underline">Contribute</a>
        <a href="admin/" class="hover:text-gray-300 transition">Admin</a>
      </nav>
      <button class="md:hidden text-white focus:outline-none" id="menuBtn">☰</button>
    </div>
  </header>

  <!-- Contribution Form -->
  <div class="max-w-2xl mx-auto bg-white p-8 shadow-xl rounded-lg mt-10 border border-indigo-200">
    <h2 class="text-3xl font-bold text-indigo-700 mb-6 text-center">Contribute a Translation</h2>
    <form id="contributeForm" class="space-y-6">
      
      <!-- Select Language -->
      <div>
        <label class="block font-semibold mb-1">Choose Language</label>
        <select name="language" id="language" class="w-full border rounded p-2" required>
          <option value="">-- Select --</option>
          <option value="ngas">Ngas</option>
          <option value="mwaghwavul">Mwaghwavul</option>
        </select>
      </div>

      <!-- Local Word -->
      <div>
        <label class="block font-semibold mb-1">Word in Selected Language</label>
        <input type="text" name="local_word" class="w-full border rounded p-2" required>
      </div>

      <!-- English Equivalent -->
      <div>
        <label class="block font-semibold mb-1">Equivalent in English</label>
        <input type="text" name="english" class="w-full border rounded p-2" required>
      </div>

      <!-- Audio Recording -->
      <div>
        <label class="block font-semibold mb-1">Record Pronunciation</label>
        <div class="flex items-center gap-2 mt-2">
          <button type="button" onclick="startRecording()" class="bg-indigo-600 text-white px-3 py-1 rounded">🎤 Record</button>
          <button type="button" onclick="stopRecording()" class="bg-gray-600 text-white px-3 py-1 rounded">⏹ Stop</button>
          <audio id="playback" controls class="hidden"></audio>
        </div>
        <div id="indicator" class="hidden flex items-center gap-2 mt-2 text-red-600 font-semibold">
          <span class="animate-ping w-3 h-3 rounded-full bg-red-600"></span>
          <span>Recording... <span id="time">00:00</span></span>
        </div>
      </div>

      <button type="submit" class="w-full bg-green-600 text-white px-6 py-3 rounded shadow hover:bg-green-700">
        Submit for Approval
      </button>
    </form>
    <div id="response" class="mt-4 text-center"></div>
  </div>

  <!-- Footer -->
  <footer class="bg-indigo-950/90 text-white py-6 backdrop-blur-md text-center mt-12">
    <p>&copy; <?= date("Y"); ?> Indigenous Translator. All rights reserved.</p>
  </footer>

  <!-- Scripts -->
  <script>
  document.getElementById('menuBtn')?.addEventListener('click', () => {
    document.getElementById('mobileMenu')?.classList.toggle('hidden');
  });

  let mediaRecorder, chunks = [], timer = 0, interval;

  async function startRecording() {
    const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
    mediaRecorder = new MediaRecorder(stream);
    chunks = [];

    mediaRecorder.ondataavailable = e => chunks.push(e.data);
    mediaRecorder.onstop = () => {
      const blob = new Blob(chunks, { type: "audio/webm" });
      const url = URL.createObjectURL(blob);
      const playback = document.getElementById("playback");
      playback.src = url;
      playback.classList.remove("hidden");
      stopIndicator();
    };

    mediaRecorder.start();
    startIndicator();
  }

  function stopRecording() {
    if (mediaRecorder && mediaRecorder.state !== "inactive") {
      mediaRecorder.stop();
    }
  }

  function startIndicator() {
    document.getElementById("indicator").classList.remove("hidden");
    timer = 0;
    interval = setInterval(() => {
      timer++;
      const sec = timer % 60;
      const min = Math.floor(timer / 60);
      document.getElementById("time").textContent = 
        `${min.toString().padStart(2,'0')}:${sec.toString().padStart(2,'0')}`;
    }, 1000);
  }

  function stopIndicator() {
    document.getElementById("indicator").classList.add("hidden");
    clearInterval(interval);
  }

  // Handle Form Submit with Fetch
  document.getElementById("contributeForm").addEventListener("submit", async (e) => {
    e.preventDefault();
    const form = e.target;
    const formData = new FormData(form);

    if (chunks.length) {
      const blob = new Blob(chunks, { type: "audio/webm" });
      formData.append("local_audio", blob, "contribution.webm");
    }

    const res = await fetch("contribute.php", { method: "POST", body: formData });
    const text = await res.text();
    document.getElementById("response").innerHTML = text;
    form.reset();
    document.getElementById("playback").classList.add("hidden");
  });
  </script>
</body>
</html>
