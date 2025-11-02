<?php
session_start();
include("../../config/db.php");

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
  header("Location: ../../auth/login.php");
  exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $username = $_POST['username'];
  $password = hash('sha256', $_POST['password']);
  $role = $_POST['role'];

  $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
  $stmt->bind_param("sss", $username, $password, $role);
  $stmt->execute();

  header("Location: index.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah User</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-blue-100 min-h-screen flex items-center justify-center">
  <form method="POST" class="bg-white border-4 border-black p-8 rounded-2xl shadow-[6px_6px_0_#000] w-96">
    <h2 class="text-2xl font-bold mb-4 text-center">➕ Tambah User</h2>
    <input name="username" placeholder="Username" required class="w-full border-2 border-black rounded-lg p-2 mb-3">
    <input type="password" name="password" placeholder="Password" required class="w-full border-2 border-black rounded-lg p-2 mb-3">
    <select name="role" class="w-full border-2 border-black rounded-lg p-2 mb-4" required>
      <option value="user">User</option>
      <option value="petugas">Petugas</option>
      <option value="admin">Admin</option>
    </select>
    <button class="w-full bg-blue-300 border-2 border-black rounded-lg py-2 font-semibold shadow-[3px_3px_0_#000] hover:translate-x-1 hover:translate-y-1">Simpan</button>
  </form>
</body>
</html>
