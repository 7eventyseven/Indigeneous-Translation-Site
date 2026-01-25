<?php
// translate.php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'db.php';

if (!$conn) {
    die("DB Connection failed: " . mysqli_connect_error());
}

$message = "";
$result = null;
$query = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $query = trim($_POST['query']);
    $query = htmlspecialchars($query, ENT_QUOTES);

    // Search in main translations table
    $sql = "SELECT * FROM translations WHERE english = ? OR ngas = ? OR mwaghwavul = ? LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $query, $query, $query);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();

    // If not found, check approved pending_translations
    if (!$result) {
        $sql2 = "SELECT * FROM pending_translations 
                 WHERE (english = ? OR ngas = ? OR mwaghwavul = ?) 
                   AND status = 'approved' LIMIT 1";
        $stmt2 = $conn->prepare($sql2);
        $stmt2->bind_param("sss", $query, $query, $query);
        $stmt2->execute();
        $result = $stmt2->get_result()->fetch_assoc();
    }

    // If still not found
    if (!$result) {
        $message = "No translation found for <strong>$query</strong>. 
                   Would you like to <a href='contribute.php?word=$query' class='underline text-indigo-600 hover:text-indigo-800'>add it</a>?";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Translate | Indigenous Translator</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
</head>
<body class="relative min-h-screen" style="background-image: url('bg.png'); background-size: cover; background-position: center; background-attachment: fixed;">

<div class="absolute inset-0 bg-gradient-to-b from-indigo-900/70 via-black/50 to-indigo-900/70 z-0"></div>

<div class="relative z-10 flex flex-col min-h-screen">

  <!-- Header -->
  <header class="bg-indigo-900/80 text-white shadow-md backdrop-blur-md">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
      <h1 class="text-2xl font-bold tracking-wide">Indigenous Translator</h1>
      <nav class="space-x-6 hidden md:flex">
        <a href="index.php" class="hover:text-gray-300 transition">Home</a>
        <a href="about.php" class="hover:text-gray-300 transition">About</a>
        <a href="contribute.php" class="hover:text-gray-300 transition">Contribute</a>
        <a href="admin/" class="hover:text-gray-300 transition">Admin</a>
      </nav>
      <button class="md:hidden text-white focus:outline-none" id="menuBtn">☰</button>
    </div>
    <div class="hidden bg-indigo-800 px-6 pb-4" id="mobileMenu">
      <a href="index.php" class="block py-2 hover:text-gray-300">Home</a>
      <a href="about.php" class="block py-2 hover:text-gray-300">About</a>
      <a href="contribute.php" class="block py-2 hover:text-gray-300">Contribute</a>
      <a href="admin/login.php" class="block py-2 hover:text-gray-300">Admin</a>
    </div>
  </header>

  <!-- Main Result Section -->
  <main class="flex-grow">
    <div class="max-w-3xl mx-auto py-16 px-6" data-aos="fade-up">
      <h1 class="text-3xl font-bold text-white mb-8 drop-shadow">Translation Result</h1>

      <?php if ($result): ?>
        <div class="bg-white bg-opacity-90 backdrop-blur-md shadow-2xl rounded-xl p-6 space-y-4">
          <p class="text-lg text-gray-800"><strong>Input:</strong> <?= htmlspecialchars($query) ?></p>
          <p class="text-lg text-gray-800"><strong>English:</strong> <?= htmlspecialchars($result['english'] ?? '') ?></p>
          <p class="text-lg text-gray-800"><strong>Ngas:</strong> <?= htmlspecialchars($result['ngas'] ?? '') ?></p>
          <p class="text-lg text-gray-800"><strong>Mwaghwavul:</strong> <?= htmlspecialchars($result['mwaghwavul'] ?? '') ?></p>

          <!-- Audio Section -->
          <?php 
          $audioFields = ['english','ngas','mwaghwavul'];
          foreach($audioFields as $lang):
              $audioKey = $lang.'_audio';
              if(!empty($result[$audioKey])): ?>
                <div>
                  <p class="font-medium text-indigo-700">🔊 <?= ucfirst($lang) ?>:</p>
                  <audio controls autoplay class="w-full">
                    <source src="<?= htmlspecialchars($result[$audioKey]) ?>" type="audio/webm">
                  </audio>
                </div>
          <?php endif; endforeach; ?>
        </div>

        <!-- Fallback TTS for missing audio -->
        <script>
        if('speechSynthesis' in window){
          const fallbackTexts = [];
          <?php foreach($audioFields as $lang):
            $audioKey = $lang.'_audio';
            if(empty($result[$audioKey]) && !empty($result[$lang])): ?>
              fallbackTexts.push("<?= addslashes($result[$lang]) ?>");
          <?php endif; endforeach; ?>
          
          fallbackTexts.forEach(txt=>{
            const utter = new SpeechSynthesisUtterance(txt);
            utter.lang = 'en-US';
            utter.rate = 1;
            utter.pitch = 1;
            window.speechSynthesis.speak(utter);
          });
        }
        </script>

      <?php else: ?>
        <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 rounded shadow-lg">
          <?= $message ?>
        </div>
      <?php endif; ?>

      <div class="mt-8">
        <a href="index.php" class="bg-yellow-500 hover:bg-yellow-400 text-black px-6 py-3 rounded-full shadow-lg transition transform hover:scale-105">
          ← Back to Home
        </a>
      </div>
    </div>
  </main>

  <footer class="bg-indigo-950/90 text-white py-6 backdrop-blur-md" data-aos="fade-up">
    <div class="max-w-6xl mx-auto px-6 flex flex-col md:flex-row justify-between items-center">
      <p>&copy; <?= date("Y") ?> Indigenous Translator. All rights reserved.</p>
      <div class="flex gap-4 mt-4 md:mt-0">
        <a href="#" class="hover:text-gray-300">Privacy</a>
        <a href="#" class="hover:text-gray-300">Terms</a>
        <a href="contact.php" class="hover:text-gray-300">Contact</a>
      </div>
    </div>
  </footer>
</div>

<script>
document.getElementById('menuBtn').addEventListener('click', function(){
  document.getElementById('mobileMenu').classList.toggle('hidden');
});
</script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
AOS.init({ duration: 1000, once: true });
</script>
</body>
</html>
