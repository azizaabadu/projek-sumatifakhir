<?php
session_start();
require_once '../includes/config.php';

// Cek apakah admin sudah login
if (!isset($_SESSION['admin_id'])) {
    header('Location: ../login.php');
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $full_name = trim($_POST['full_name']);

    // Validasi
    if (empty($username) || empty($password) || empty($full_name)) {
        $error = "Semua field wajib diisi!";
    } elseif ($password !== $confirm_password) {
        $error = "Password dan konfirmasi password tidak cocok!";
    } elseif (strlen($password) < 6) {
        $error = "Password minimal 6 karakter!";
    } else {
        // Cek apakah username sudah ada
        $stmt = $pdo->prepare("SELECT id FROM admins WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            $error = "Username sudah digunakan!";
        } else {
            // Insert admin baru
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO admins (username, password, full_name) VALUES (?, ?, ?)");
            if ($stmt->execute([$username, $hashed_password, $full_name])) {
                $success = "Admin berhasil ditambahkan!";
                // Reset form
                $_POST = array();
            } else {
                $error = "Terjadi kesalahan saat menambahkan admin. Silakan coba lagi.";
            }
        }
    }
}

// Get all admins
$admins = $pdo->query("SELECT * FROM admins ORDER BY created_at DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Admin - Alor Tourism</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .sidebar { transition: all 0.3s ease; }
        .sidebar-collapsed { width: 70px; }
        .sidebar-collapsed .sidebar-text { display: none; }
        .main-content { transition: all 0.3s ease; }
    </style>
</head>
<body class="bg-gray-50 flex h-screen">
    <!-- Sidebar -->
    <?php include 'sidebar.php'; ?>

    <!-- Main Content -->
    <div class="main-content flex-1 flex flex-col overflow-hidden">
        <!-- Top Header -->
        <header class="bg-white shadow-sm border-b border-gray-200 px-6 py-4">
            <h1 class="text-2xl font-bold text-gray-800">Tambah Admin</h1>
            <p class="text-gray-600">Kelola akses administrator sistem</p>
        </header>

        <!-- Main Content Area -->
        <main class="flex-1 overflow-y-auto p-6 bg-gray-50">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Form Tambah Admin -->
                <div class="bg-white rounded-2xl shadow-sm p-6">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6">Tambah Admin Baru</h2>
                    
                    <?php if ($error): ?>
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
                            <?php echo $error; ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($success): ?>
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
                            <?php echo $success; ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" class="space-y-4">
                        <!-- Full Name -->
                        <div>
                            <label class="block text-gray-700 text-sm font-semibold mb-2" for="full_name">
                                Nama Lengkap
                            </label>
                            <input type="text" name="full_name" id="full_name"
                                value="<?php echo isset($_POST['full_name']) ? htmlspecialchars($_POST['full_name']) : ''; ?>"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all duration-300"
                                required>
                        </div>

                        <!-- Username -->
                        <div>
                            <label class="block text-gray-700 text-sm font-semibold mb-2" for="username">
                                Username
                            </label>
                            <input type="text" name="username" id="username"
                                value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all duration-300"
                                required>
                        </div>

                        <!-- Password -->
                        <div>
                            <label class="block text-gray-700 text-sm font-semibold mb-2" for="password">
                                Password
                            </label>
                            <input type="password" name="password" id="password"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all duration-300"
                                required>
                        </div>

                        <!-- Confirm Password -->
                        <div>
                            <label class="block text-gray-700 text-sm font-semibold mb-2" for="confirm_password">
                                Konfirmasi Password
                            </label>
                            <input type="password" name="confirm_password" id="confirm_password"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all duration-300"
                                required>
                        </div>

                        <button type="submit"
                            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-4 rounded-lg transition-all duration-300 transform hover:scale-105 focus:ring-4 focus:ring-blue-200">
                            <i class="fas fa-user-plus mr-2"></i>Tambah Admin
                        </button>
                    </form>
                </div>

                <!-- Daftar Admin -->
                <div class="bg-white rounded-2xl shadow-sm p-6">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6">Daftar Admin</h2>
                    
                    <?php if ($admins): ?>
                        <div class="space-y-4">
                            <?php foreach ($admins as $admin): ?>
                                <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg">
                                    <div>
                                        <h3 class="font-semibold text-gray-800"><?php echo htmlspecialchars($admin['full_name']); ?></h3>
                                        <p class="text-gray-600 text-sm">@<?php echo htmlspecialchars($admin['username']); ?></p>
                                        <p class="text-gray-500 text-xs">Bergabung: <?php echo date('d M Y', strtotime($admin['created_at'])); ?></p>
                                    </div>
                                    <div class="flex space-x-2">
                                        <?php if ($admin['id'] != $_SESSION['admin_id']): ?>
                                            <a href="delete-admin.php?id=<?php echo $admin['id']; ?>"
                                                onclick="return confirm('Hapus admin <?php echo htmlspecialchars($admin['full_name']); ?>?')"
                                                class="text-red-500 hover:text-red-700 transition duration-300">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        <?php else: ?>
                                            <span class="text-green-500 text-sm font-semibold">Anda</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-8">
                            <i class="fas fa-users text-gray-400 text-4xl mb-3"></i>
                            <p class="text-gray-500">Belum ada admin</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>

    <script>
        // Password match validation
        const password = document.getElementById('password');
        const confirmPassword = document.getElementById('confirm_password');

        function checkPasswordMatch() {
            if (password.value && confirmPassword.value) {
                if (password.value !== confirmPassword.value) {
                    confirmPassword.classList.add('border-red-500');
                } else {
                    confirmPassword.classList.remove('border-red-500');
                }
            }
        }

        password.addEventListener('input', checkPasswordMatch);
        confirmPassword.addEventListener('input', checkPasswordMatch);
    </script>
</body>
</html>