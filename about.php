<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>About Us | Indigenous Translator</title>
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
        <a href="about.php" class="hover:text-gray-300 transition font-semibold underline">About</a>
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

  <!-- About Section -->
  <section class="max-w-5xl mx-auto px-6 py-12">
    <h2 class="text-4xl font-bold text-indigo-800 mb-6 text-center">About Indigenous Translator</h2>
    <p class="text-lg leading-relaxed text-gray-700 mb-6 text-center">
      The <strong>Ngas & Mwaghwavul Indigenous Translator</strong> is a digital initiative created 
      to preserve and promote indigenous languages of Plateau State, Nigeria.  
      Our platform allows users to translate words between English, Ngas, and Mwaghwavul, 
      while also contributing new translations with audio recordings.
    </p>
    <div class="grid md:grid-cols-2 gap-8 mt-10">
      <div class="bg-white shadow-lg rounded-xl p-6 border border-indigo-200">
        <h3 class="text-2xl font-semibold text-indigo-700 mb-3">Our Mission</h3>
        <p class="text-gray-600 leading-relaxed">
          To preserve indigenous languages by providing a platform where speakers, learners, 
          and researchers can access translations and contribute their knowledge 
          for future generations.
        </p>
      </div>
      <div class="bg-white shadow-lg rounded-xl p-6 border border-indigo-200">
        <h3 class="text-2xl font-semibold text-indigo-700 mb-3">Our Vision</h3>
        <p class="text-gray-600 leading-relaxed">
          To become a leading open-source indigenous language resource, empowering communities, 
          bridging communication gaps, and promoting cultural identity globally.
        </p>
      </div>
    </div>
    <div class="mt-10 text-center">
      <a href="contribute.php" class="bg-indigo-700 text-white px-6 py-3 rounded-lg shadow-lg hover:bg-indigo-600 transition">
        Start Contributing
      </a>
    </div>
  </section>

  <!-- Footer -->
  <footer class="bg-indigo-950/90 text-white py-6 backdrop-blur-md text-center mt-12">
    <p>&copy; <?php echo date("Y"); ?> Indigenous Translator. All rights reserved.</p>
  </footer>

  <!-- Scripts -->
  <script>
    // Toggle Mobile Menu
    document.getElementById('menuBtn').addEventListener('click', function() {
      const menu = document.getElementById('mobileMenu');
      menu.classList.toggle('hidden');
    });
  </script>

</body>
</html>
