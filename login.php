<?php
session_start();
include("../config/db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $username = $_POST["username"];
  $password = $_POST["password"];

  $stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
  $stmt->bind_param("s", $username);
  $stmt->execute();
  $result = $stmt->get_result();
  $user = $result->fetch_assoc();

  if ($user && hash('sha256', $password) === $user['password']) {
    $_SESSION["user"] = $user;
    header("Location: ../pages/dashboard.php");
    exit;
  } else {
    $error = "Username atau password salah!";
  }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login - BukuTersesat</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen flex items-center justify-center bg-pink-100">
  <form method="POST" class="bg-white border-4 border-black p-8 rounded-2xl shadow-[6px_6px_0_#000] w-80">
    <h2 class="text-2xl font-bold mb-4 text-center">📊 BukuTersesat Login</h2>
    <?php if (isset($error)): ?>
      <p class="text-red-500 text-sm mb-2"><?= $error ?></p>
    <?php endif; ?>
    <input name="username" placeholder="Username" required class="border-2 border-black rounded-lg w-full px-3 py-2 mb-3">
    <input type="password" name="password" placeholder="Password" required class="border-2 border-black rounded-lg w-full px-3 py-2 mb-3">
    <button class="w-full bg-pink-300 hover:bg-pink-400 border-2 border-black rounded-lg py-2 font-semibold shadow-[3px_3px_0_#000]">Login</button>
    <p class="text-sm text-center mt-4">Belum punya akun? <a href="register.php" class="underline font-semibold">Daftar</a></p>
  </form>
</body>
</html>
