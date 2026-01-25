<?php
// index.php - Home page of Ngas & Mwaghwavul Translation System
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ngas & Mwaghwavul Translation System</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
</head>
<body class="relative min-h-screen" style="background-image: url('bg.png'); background-size: cover; background-position: center; background-attachment: fixed;">

  <!-- Dark overlay -->
  <div class="absolute inset-0 bg-gradient-to-b from-indigo-900/70 via-black/50 to-indigo-900/70 z-0"></div>

  <div class="relative z-10">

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
      <!-- Mobile Nav -->
      <div class="hidden bg-indigo-800 px-6 pb-4" id="mobileMenu">
        <a href="index.php" class="block py-2 hover:text-gray-300">Home</a>
        <a href="about.php" class="block py-2 hover:text-gray-300">About</a>
        <a href="contribute.php" class="block py-2 hover:text-gray-300">Contribute</a>
        <a href="admin/login.php" class="block py-2 hover:text-gray-300">Admin</a>
      </div>
    </header>

    <!-- Hero -->
    <section class="py-32 text-center" data-aos="fade-up">
      <div class="max-w-4xl mx-auto px-6">
        <h2 class="text-4xl md:text-5xl font-extrabold text-white drop-shadow-xl mb-6">
          Ngas & Mwaghwavul Translation System
        </h2>
        <p class="text-lg text-gray-200 mb-8 leading-relaxed">
          Preserving indigenous languages through technology. Translate between 
          <span class="font-semibold text-yellow-300">English</span>, 
          <span class="font-semibold text-green-300">Ngas</span>, and 
          <span class="font-semibold text-pink-300">Mwaghwavul</span> with ease.
        </p>
        <a href="#translate" class="bg-yellow-500 hover:bg-yellow-400 text-black px-8 py-3 rounded-full shadow-lg transition transform hover:scale-105">
          Start Translating
        </a>
      </div>
    </section>

    <!-- Translation Box -->
    <section id="translate" class="py-16" data-aos="zoom-in">
      <div class="max-w-4xl mx-auto bg-white p-8 shadow-2xl rounded-2xl backdrop-blur-md">
        <h3 class="text-2xl font-bold text-center text-indigo-700 mb-6">Translate Now</h3>
        <form id="translateForm" class="flex flex-col md:flex-row items-center gap-4">
          <input type="text" name="query" id="queryInput" placeholder="Enter text to translate..."
                 class="flex-1 border border-gray-300 p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" required>
          <select name="target_language" id="targetLang"
                  class="border border-gray-300 p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
            <option value="ngas">Ngas</option>
            <option value="mwaghwavul">Mwaghwavul</option>
            <option value="english">English</option>
          </select>
          <button type="submit" 
                  class="bg-indigo-700 text-white px-6 py-3 rounded-lg shadow hover:bg-indigo-600 transition transform hover:scale-105">
            Translate
          </button>
        </form>

        <div id="translateResult" class="mt-6 space-y-4"></div>
      </div>
    </section>

    <!-- Footer -->
    <footer class="bg-indigo-950/90 text-white py-6 backdrop-blur-md text-center mt-12">
      <p>&copy; <?= date("Y"); ?> Indigenous Translator. All rights reserved.</p>
    </footer>
  </div>

  <!-- Scripts -->
  <script>
    // Mobile menu toggle
    document.getElementById('menuBtn').addEventListener('click', () => {
      document.getElementById('mobileMenu').classList.toggle('hidden');
    });

    // Translation AJAX
    const form = document.getElementById('translateForm');
    const resultDiv = document.getElementById('translateResult');

    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      const formData = new FormData(form);
      resultDiv.innerHTML = '<p class="text-gray-600">Searching...</p>';

      try {
        const res = await fetch('ajax_translate.php', { method: 'POST', body: formData });
        const data = await res.json();

        if(!data.success){
          resultDiv.innerHTML = `<div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 rounded shadow-lg">${data.message}</div>`;
          return;
        }

        // Build result HTML
        let html = `<div class="bg-white bg-opacity-90 backdrop-blur-md shadow-2xl rounded-xl p-6 space-y-4">
                      <p class="text-lg text-gray-800"><strong>Input:</strong> ${data.query}</p>
                      <p class="text-lg text-gray-800"><strong>English:</strong> ${data.translations.english}</p>
                      <p class="text-lg text-gray-800"><strong>Ngas:</strong> ${data.translations.ngas}</p>
                      <p class="text-lg text-gray-800"><strong>Mwaghwavul:</strong> ${data.translations.mwaghwavul}</p>`;

        for(let lang of ['english','ngas','mwaghwavul']){
          if(data.audio[lang]){
            html += `<div>
                       <p class="font-medium text-indigo-700">🔊 ${lang.charAt(0).toUpperCase()+lang.slice(1)}:</p>
                       <audio controls autoplay class="w-full">
                         <source src="${data.audio[lang]}" type="audio/webm">
                       </audio>
                     </div>`;
          }
        }
        html += `</div>`;
        resultDiv.innerHTML = html;

        // Fallback TTS if no audio
        if('speechSynthesis' in window){
          for(let lang of ['english','ngas','mwaghwavul']){
            if(!data.audio[lang] && data.translations[lang]){
              const utter = new SpeechSynthesisUtterance(data.translations[lang]);
              utter.lang = 'en-US';
              utter.rate = 1;
              utter.pitch = 1;
              window.speechSynthesis.speak(utter);
            }
          }
        }
      } catch(err){
        resultDiv.innerHTML = `<div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded shadow-lg">Error: ${err.message}</div>`;
      }
    });
  </script>

  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <script>
    AOS.init({ duration: 1000, once: true });
  </script>
</body>
</html>
