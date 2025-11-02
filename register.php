<?php
include("../config/db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $username = $_POST["username"];
  $password = $_POST["password"];
  $hashed = hash('sha256', $password);

  $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'user')");
  $stmt->bind_param("ss", $username, $hashed);
  if ($stmt->execute()) {
    header("Location: login.php");
    exit;
  } else {
    $error = "Gagal mendaftar, username mungkin sudah digunakan.";
  }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Register - BukuTersesat</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen flex items-center justify-center bg-blue-100">
  <form method="POST" class="bg-white border-4 border-black p-8 rounded-2xl shadow-[6px_6px_0_#000] w-80">
    <h2 class="text-2xl font-bold mb-4 text-center">📝 Register Akun</h2>
    <?php if (isset($error)): ?>
      <p class="text-red-500 text-sm mb-2"><?= $error ?></p>
    <?php endif; ?>
    <input name="username" placeholder="Username" required class="border-2 border-black rounded-lg w-full px-3 py-2 mb-3">
    <input type="password" name="password" placeholder="Password" required class="border-2 border-black rounded-lg w-full px-3 py-2 mb-3">
    <button class="w-full bg-blue-300 hover:bg-blue-400 border-2 border-black rounded-lg py-2 font-semibold shadow-[3px_3px_0_#000]">Daftar</button>
    <p class="text-sm text-center mt-4">Sudah punya akun? <a href="login.php" class="underline font-semibold">Login</a></p>
  </form>
</body>
</html>
