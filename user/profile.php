<?php
session_start();
require_once '../includes/config.php';

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];
$user_email = $_SESSION['user_email'];

// Get user data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

$error = '';
$success = '';

// Update profile
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    $full_name = trim($_POST['full_name']);
    $phone = trim($_POST['phone']);
    
    if (empty($full_name)) {
        $error = "Nama lengkap harus diisi!";
    } else {
        $stmt = $pdo->prepare("UPDATE users SET full_name = ?, phone = ? WHERE id = ?");
        if ($stmt->execute([$full_name, $phone, $user_id])) {
            $_SESSION['user_name'] = $full_name;
            $user_name = $full_name;
            $success = "Profile berhasil diupdate!";
            
            // Update user data
            $user['full_name'] = $full_name;
            $user['phone'] = $phone;
        } else {
            $error = "Gagal mengupdate profile. Silakan coba lagi.";
        }
    }
}

// Change password
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
        $error = "Semua field password harus diisi!";
    } elseif ($new_password !== $confirm_password) {
        $error = "Password baru dan konfirmasi password tidak cocok!";
    } elseif (strlen($new_password) < 6) {
        $error = "Password baru minimal 6 karakter!";
    } elseif (!password_verify($current_password, $user['password'])) {
        $error = "Password saat ini salah!";
    } else {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
        if ($stmt->execute([$hashed_password, $user_id])) {
            $success = "Password berhasil diubah!";
        } else {
            $error = "Gagal mengubah password. Silakan coba lagi.";
        }
    }
}

// Hitung statistik user (DIPINDAHKAN KE SINI - SEBELUM HTML)
$stmt = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE user_id = ?");
$stmt->execute([$user_id]);
$total_bookings = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE user_id = ? AND status = 'pending'");
$stmt->execute([$user_id]);
$pending_bookings = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE user_id = ? AND status = 'confirmed'");
$stmt->execute([$user_id]);
$confirmed_bookings = $stmt->fetchColumn();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - Alor Tourism</title>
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
    <div class="sidebar bg-white shadow-lg w-64 flex flex-col">
        <!-- Logo -->
        <div class="p-6 border-b border-gray-200">
            <div class="flex items-center space-x-3">
                <img src="../assets/images/logo.png" alt="MOM ISLAND" class="h-8">
                <span class="text-xl font-bold text-gray-800 sidebar-text">Alor Tourism</span>
            </div>
        </div>
        
        <!-- User Info -->
        <div class="p-4 border-b border-gray-200">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-user text-blue-600"></i>
                </div>
                <div class="sidebar-text">
                    <p class="text-sm font-semibold text-gray-800"><?php echo htmlspecialchars($user_name); ?></p>
                    <p class="text-xs text-gray-600">Wisatawan</p>
                </div>
            </div>
        </div>
        
        <!-- Navigation Menu -->
        <nav class="flex-1 p-4 space-y-2">
            <a href="dashboard.php" class="flex items-center space-x-3 p-3 text-gray-700 hover:bg-gray-100 rounded-lg transition duration-300">
                <i class="fas fa-tachometer-alt w-5 text-center"></i>
                <span class="sidebar-text">Dashboard</span>
            </a>
            <a href="booking.php" class="flex items-center space-x-3 p-3 text-gray-700 hover:bg-gray-100 rounded-lg transition duration-300">
                <i class="fas fa-calendar-plus w-5 text-center"></i>
                <span class="sidebar-text">Booking</span>
            </a>
            <a href="my-bookings.php" class="flex items-center space-x-3 p-3 text-gray-700 hover:bg-gray-100 rounded-lg transition duration-300">
                <i class="fas fa-list-alt w-5 text-center"></i>
                <span class="sidebar-text">Pesanan Saya</span>
            </a>
            <a href="profile.php" class="flex items-center space-x-3 p-3 bg-blue-100 text-blue-600 rounded-lg font-semibold">
                <i class="fas fa-user-edit w-5 text-center"></i>
                <span class="sidebar-text">Profile</span>
            </a>
        </nav>
        
        <!-- Logout -->
        <div class="p-4 border-t border-gray-200">
            <a href="../logout.php" class="flex items-center space-x-3 p-3 text-red-600 hover:bg-red-50 rounded-lg transition duration-300">
                <i class="fas fa-sign-out-alt w-5 text-center"></i>
                <span class="sidebar-text">Logout</span>
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content flex-1 flex flex-col overflow-hidden">
        <!-- Top Header -->
        <header class="bg-white shadow-sm border-b border-gray-200 px-6 py-4">
            <h1 class="text-2xl font-bold text-gray-800">Profile Saya</h1>
            <p class="text-gray-600">Kelola informasi profile dan akun Anda</p>
        </header>

        <!-- Main Content Area -->
        <main class="flex-1 overflow-y-auto p-6 bg-gray-50">
            <!-- Messages -->
            <?php if ($error): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
                    <i class="fas fa-exclamation-circle mr-2"></i><?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
                    <i class="fas fa-check-circle mr-2"></i><?php echo $success; ?>
                </div>
            <?php endif; ?>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Edit Profile -->
                <div class="bg-white rounded-2xl shadow-sm p-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-6">Edit Profile</h2>
                    
                    <form method="POST" class="space-y-4">
                        <input type="hidden" name="update_profile" value="1">
                        
                        <div>
                            <label class="block text-gray-700 text-sm font-semibold mb-2" for="full_name">
                                Nama Lengkap
                            </label>
                            <input type="text" name="full_name" id="full_name" 
                                   value="<?php echo htmlspecialchars($user['full_name']); ?>"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all duration-300"
                                   required>
                        </div>

                        <div>
                            <label class="block text-gray-700 text-sm font-semibold mb-2" for="email">
                                Email
                            </label>
                            <input type="email" name="email" id="email" 
                                   value="<?php echo htmlspecialchars($user['email']); ?>"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-100 cursor-not-allowed"
                                   disabled>
                            <p class="text-sm text-gray-500 mt-1">Email tidak dapat diubah</p>
                        </div>

                        <div>
                            <label class="block text-gray-700 text-sm font-semibold mb-2" for="phone">
                                Nomor Telepon
                            </label>
                            <input type="tel" name="phone" id="phone" 
                                   value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all duration-300"
                                   placeholder="Masukkan nomor telepon">
                        </div>

                        <div>
                            <label class="block text-gray-700 text-sm font-semibold mb-2">
                                Bergabung Sejak
                            </label>
                            <p class="text-gray-600">
                                <?php echo date('d F Y', strtotime($user['created_at'])); ?>
                            </p>
                        </div>

                        <button type="submit" 
                                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-4 rounded-lg transition-all duration-300 transform hover:scale-105 focus:ring-4 focus:ring-blue-200">
                            <i class="fas fa-save mr-2"></i>Update Profile
                        </button>
                    </form>
                </div>

                <!-- Change Password -->
                <div class="bg-white rounded-2xl shadow-sm p-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-6">Ubah Password</h2>
                    
                    <form method="POST" class="space-y-4">
                        <input type="hidden" name="change_password" value="1">
                        
                        <div>
                            <label class="block text-gray-700 text-sm font-semibold mb-2" for="current_password">
                                Password Saat Ini
                            </label>
                            <input type="password" name="current_password" id="current_password" 
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all duration-300"
                                   required>
                        </div>

                        <div>
                            <label class="block text-gray-700 text-sm font-semibold mb-2" for="new_password">
                                Password Baru
                            </label>
                            <input type="password" name="new_password" id="new_password" 
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all duration-300"
                                   required>
                            <p class="text-sm text-gray-500 mt-1">Minimal 6 karakter</p>
                        </div>

                        <div>
                            <label class="block text-gray-700 text-sm font-semibold mb-2" for="confirm_password">
                                Konfirmasi Password Baru
                            </label>
                            <input type="password" name="confirm_password" id="confirm_password" 
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all duration-300"
                                   required>
                        </div>

                        <button type="submit" 
                                class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-3 px-4 rounded-lg transition-all duration-300 transform hover:scale-105 focus:ring-4 focus:ring-green-200">
                            <i class="fas fa-key mr-2"></i>Ubah Password
                        </button>
                    </form>
                </div>
            </div>

            <!-- Account Info -->
            <div class="bg-white rounded-2xl shadow-sm p-6 mt-8">
                <h2 class="text-xl font-bold text-gray-800 mb-4">Informasi Akun</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800 mb-3">Statistik Akun</h3>
                        <div class="space-y-2">
                            <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                <span class="text-gray-600">Total Pesanan</span>
                                <span class="font-semibold text-blue-600"><?php echo $total_bookings; ?></span>
                            </div>
                            <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                <span class="text-gray-600">Pesanan Menunggu</span>
                                <span class="font-semibold text-yellow-600"><?php echo $pending_bookings; ?></span>
                            </div>
                            <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                <span class="text-gray-600">Pesanan Dikonfirmasi</span>
                                <span class="font-semibold text-green-600"><?php echo $confirmed_bookings; ?></span>
                            </div>
                            <div class="flex justify-between items-center py-2">
                                <span class="text-gray-600">Member Sejak</span>
                                <span class="font-semibold text-gray-800"><?php echo date('M Y', strtotime($user['created_at'])); ?></span>
                            </div>
                        </div>
                    </div>
                    
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800 mb-3">Aksi Cepat</h3>
                        <div class="space-y-3">
                            <a href="my-bookings.php" class="flex items-center space-x-3 p-3 text-blue-600 hover:bg-blue-50 rounded-lg transition duration-300">
                                <i class="fas fa-list-alt"></i>
                                <span>Lihat Semua Pesanan</span>
                            </a>
                            <a href="booking.php" class="flex items-center space-x-3 p-3 text-green-600 hover:bg-green-50 rounded-lg transition duration-300">
                                <i class="fas fa-plus-circle"></i>
                                <span>Buat Pesanan Baru</span>
                            </a>
                            <a href="../logout.php" class="flex items-center space-x-3 p-3 text-red-600 hover:bg-red-50 rounded-lg transition duration-300">
                                <i class="fas fa-sign-out-alt"></i>
                                <span>Logout</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        // Sidebar toggle functionality (optional)
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebar = document.querySelector('.sidebar');
        const mainContent = document.querySelector('.main-content');

        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', function() {
                sidebar.classList.toggle('sidebar-collapsed');
                mainContent.classList.toggle('ml-0');
                mainContent.classList.toggle('ml-64');
            });
        }

        // Password confirmation validation
        const newPassword = document.getElementById('new_password');
        const confirmPassword = document.getElementById('confirm_password');

        function checkPasswordMatch() {
            if (newPassword.value && confirmPassword.value) {
                if (newPassword.value !== confirmPassword.value) {
                    confirmPassword.classList.add('border-red-500');
                } else {
                    confirmPassword.classList.remove('border-red-500');
                }
            }
        }

        newPassword.addEventListener('input', checkPasswordMatch);
        confirmPassword.addEventListener('input', checkPasswordMatch);
    </script>
</body>
</html>