<?php
include 'config/database.php';

// Cek apakah user sudah login
if (!isLoggedIn()) {
    redirect('login.php');
}

$user_name = $_SESSION['user_name'];
$username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Aplikasi Sederhana</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
    <!-- Header -->
    <header class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <h1 class="text-xl font-bold text-gray-800">Dashboard</h1>
            <div class="flex items-center gap-4">
                <span class="text-gray-700">Halo, <?php echo htmlspecialchars($user_name); ?>!</span>
                <a href="logout.php" class="bg-red-500 text-white py-2 px-4 rounded hover:bg-red-600">
                    Logout
                </a>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 py-8">
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">Selamat Datang di Dashboard</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Card 1 -->
                <div class="bg-blue-50 p-6 rounded-lg border border-blue-200">
                    <h3 class="text-lg font-semibold text-blue-800 mb-2">Profil User</h3>
                    <p class="text-gray-600">Username: <?php echo htmlspecialchars($username); ?></p>
                    <p class="text-gray-600">Nama: <?php echo htmlspecialchars($user_name); ?></p>
                    <p class="text-gray-600">User ID: <?php echo $_SESSION['user_id']; ?></p>
                </div>
                
                <!-- Card 2 -->
                <div class="bg-green-50 p-6 rounded-lg border border-green-200">
                    <h3 class="text-lg font-semibold text-green-800 mb-2">Status Login</h3>
                    <p class="text-gray-600">Anda berhasil login ke sistem</p>
                    <p class="text-sm text-gray-500 mt-2">Login time: <?php echo date('Y-m-d H:i:s'); ?></p>
                </div>
                
                <!-- Card 3 -->
                <div class="bg-purple-50 p-6 rounded-lg border border-purple-200">
                    <h3 class="text-lg font-semibold text-purple-800 mb-2">Quick Actions</h3>
                    <div class="space-y-2">
                        <a href="index.php" class="block text-purple-600 hover:text-purple-800">Home</a>
                        <a href="logout.php" class="block text-purple-600 hover:text-purple-800">Logout</a>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>