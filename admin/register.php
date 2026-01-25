<?php
session_start();
include '../db.php';

$success = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    if ($password !== $confirm) {
        $error = "Passwords do not match.";
    } else {
        // check if username already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? AND role = 'admin'");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($res->num_rows > 0) {
            $error = "Username already exists.";
        } else {
            $hash = password_hash($password, PASSWORD_BCRYPT);

            $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'admin')");
            $stmt->bind_param("ss", $username, $hash);

            if ($stmt->execute()) {
                $success = "✅ Admin account created successfully. <a href='login.php' class='underline text-indigo-700'>Login here</a>.";
            } else {
                $error = "Error: " . $stmt->error;
            }
        }

        $stmt->close();
    }
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Register | Indigenous Translator</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
</head>
<body class="relative min-h-screen"
      style="background-image: url('../bg.png'); background-size: cover; background-position: center; background-attachment: fixed;">

  <!-- Dark overlay -->
  <div class="absolute inset-0 bg-gradient-to-b from-indigo-900/80 via-black/60 to-indigo-900/80 z-0"></div>

  <!-- Content Wrapper -->
  <div class="relative z-10">

    <!-- Header -->
    <header class="bg-indigo-900/80 text-white shadow-md backdrop-blur-md">
      <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
        <h1 class="text-2xl font-bold tracking-wide">Indigenous Translator</h1>
        <nav class="space-x-6 hidden md:flex">
          <a href="../index.php" class="hover:text-gray-300 transition">Home</a>
          <a href="../about.php" class="hover:text-gray-300 transition">About</a>
          <a href="../contribute.php" class="hover:text-gray-300 transition">Contribute</a>
          <a href="login.php" class="hover:text-gray-300 transition">Admin Login</a>
          <a href="register.php" class="hover:text-gray-300 transition font-semibold underline">Register</a>
        </nav>
        <button class="md:hidden text-white focus:outline-none" id="menuBtn">☰</button>
      </div>
      <!-- Mobile Nav -->
      <div class="hidden bg-indigo-800 px-6 pb-4" id="mobileMenu">
        <a href="../index.php" class="block py-2 hover:text-gray-300">Home</a>
        <a href="../about.php" class="block py-2 hover:text-gray-300">About</a>
        <a href="../contribute.php" class="block py-2 hover:text-gray-300">Contribute</a>
        <a href="login.php" class="block py-2 hover:text-gray-300">Admin Login</a>
        <a href="register.php" class="block py-2 hover:text-gray-300">Register</a>
      </div>
    </header>

    <!-- Register Section -->
    <section class="flex items-center justify-center py-32 px-4" data-aos="zoom-in">
      <div class="max-w-md w-full bg-white/90 backdrop-blur-md rounded-2xl shadow-2xl p-8">
        <h2 class="text-3xl font-bold text-center text-indigo-800 mb-6">Admin Registration</h2>

        <?php if ($error): ?>
          <p class="text-red-600 text-center mb-4"><?= $error ?></p>
        <?php endif; ?>
        <?php if ($success): ?>
          <p class="text-green-700 text-center mb-4"><?= $success ?></p>
        <?php endif; ?>

        <form method="POST" class="space-y-4">
          <input type="text" name="username" placeholder="Choose Username" required
                 class="w-full border border-gray-300 p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">

          <input type="password" name="password" placeholder="Password" required
                 class="w-full border border-gray-300 p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">

          <input type="password" name="confirm_password" placeholder="Confirm Password" required
                 class="w-full border border-gray-300 p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">

          <button type="submit"
                  class="w-full bg-indigo-700 text-white py-3 rounded-lg shadow-lg hover:bg-indigo-600 transition transform hover:scale-105">
            Register
          </button>
        </form>
      </div>
    </section>

    <!-- Footer -->
    <footer class="bg-indigo-950/90 text-white py-6 backdrop-blur-md text-center" data-aos="fade-up">
      <p>&copy; <?php echo date("Y"); ?> Indigenous Translator. All rights reserved.</p>
    </footer>

  </div>

  <!-- Scripts -->
  <script>
    // Toggle Mobile Menu
    document.getElementById('menuBtn').addEventListener('click', function() {
      const menu = document.getElementById('mobileMenu');
      menu.classList.toggle('hidden');
    });
  </script>
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <script>
    AOS.init({
      duration: 1000,
      once: true,
    });
  </script>
</body>
</html>
