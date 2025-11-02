<?php
session_start();
include("../../config/db.php");

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
  header("Location: ../../auth/login.php");
  exit;
}

$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM users WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $username = $_POST['username'];
  $role = $_POST['role'];
  $password = $_POST['password'];

  if (!empty($password)) {
    $hashed = hash('sha256', $password);
    $stmt = $conn->prepare("UPDATE users SET username=?, password=?, role=? WHERE id=?");
    $stmt->bind_param("sssi", $username, $hashed, $role, $id);
  } else {
    $stmt = $conn->prepare("UPDATE users SET username=?, role=? WHERE id=?");
    $stmt->bind_param("ssi", $username, $role, $id);
  }
  $stmt->execute();

  header("Location: index.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit User</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-blue-100 min-h-screen flex items-center justify-center">
  <form method="POST" class="bg-white border-4 border-black p-8 rounded-2xl shadow-[6px_6px_0_#000] w-96">
    <h2 class="text-2xl font-bold mb-4 text-center">✏️ Edit User</h2>
    <input name="username" value="<?= htmlspecialchars($user['username']) ?>" required class="w-full border-2 border-black rounded-lg p-2 mb-3">
    <input type="password" name="password" placeholder="Kosongkan jika tidak diubah" class="w-full border-2 border-black rounded-lg p-2 mb-3">
    <select name="role" class="w-full border-2 border-black rounded-lg p-2 mb-4" required>
      <option value="user" <?= $user['role']=='user'?'selected':'' ?>>User</option>
      <option value="petugas" <?= $user['role']=='petugas'?'selected':'' ?>>Petugas</option>
      <option value="admin" <?= $user['role']=='admin'?'selected':'' ?>>Admin</option>
    </select>
    <button class="w-full bg-yellow-300 border-2 border-black rounded-lg py-2 font-semibold shadow-[3px_3px_0_#000] hover:translate-x-1 hover:translate-y-1">Simpan Perubahan</button>
  </form>
</body>
</html>
