<?php
session_start();
require_once 'includes/config.php';

$error = '';
$success = '';

// Check for register success message
if (isset($_GET['message']) && $_GET['message'] == 'register_success') {
    $success = "Registrasi berhasil! Silakan login dengan akun Anda.";
}

// Check for logout message
if (isset($_GET['message']) && $_GET['message'] == 'logout_success') {
    $success = "Anda telah berhasil logout!";
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $role = $_POST['role'];
    
    if ($role == 'user') {
        // Login user
        $email = $_POST['email'];
        $password = $_POST['password'];
        
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['role'] = 'user';
            header('Location: user/dashboard.php');
            exit();
        } else {
            $error = "Email atau password salah!";
        }
        
    } elseif ($role == 'admin') {
        // Login admin
        $username = $_POST['username'];
        $password = $_POST['password'];
        
        $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
        $stmt->execute([$username]);
        $admin = $stmt->fetch();
        
        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            $_SESSION['admin_name'] = $admin['full_name'];
            $_SESSION['role'] = 'admin';
            header('Location: admin/dashboard.php');
            exit();
        } else {
            $error = "Username atau password admin salah!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Alor Island</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full">

        <!-- Login Card -->
        <div class="bg-white rounded-2xl shadow-2xl p-8">
            <?php if ($error): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <!-- Role Selection -->
            <div class="flex bg-gray-100 rounded-xl p-1 mb-6">
                <button type="button" class="role-btn flex-1 py-3 px-4 rounded-lg font-semibold transition-all duration-300 bg-blue-600 text-white" data-role="user">
                    Wisatawan
                </button>
                <button type="button" class="role-btn flex-1 py-3 px-4 rounded-lg font-semibold transition-all duration-300 text-gray-600" data-role="admin">
                    Admin
                </button>
            </div>

            <!-- User Login Form -->
            <form id="userForm" class="login-form space-y-4" method="POST">
                <input type="hidden" name="role" value="user">
                <h2 class="text-2xl font-bold text-gray-800 text-center mb-6">Login sebagai Wisatawan</h2>
                
                <div class="relative">
                    <i class="fas fa-envelope absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    <input type="email" name="email" placeholder="Email" 
                           class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all duration-300"
                           required>
                </div>
                
                <div class="relative">
                    <i class="fas fa-lock absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    <input type="password" name="password" placeholder="Password" 
                           class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all duration-300"
                           required>
                </div>
                
                <button type="submit" 
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-4 rounded-lg transition-all duration-300 transform hover:scale-105 focus:ring-4 focus:ring-blue-200">
                    Login
                </button>
                
                <div class="flex justify-between text-sm mt-4">
                    <a href="#" class="text-blue-600 hover:text-blue-800 transition-colors duration-300">
                        Lupa Password?
                    </a>
                    <a href="register.php" class="text-blue-600 hover:text-blue-800 transition-colors duration-300">
                        Daftar Akun Baru
                    </a>
                </div>
            </form>

            <!-- Admin Login Form -->
            <form id="adminForm" class="login-form space-y-4 hidden" method="POST">
                <input type="hidden" name="role" value="admin">
                <h2 class="text-2xl font-bold text-gray-800 text-center mb-6">Login sebagai Admin</h2>
                
                <div class="relative">
                    <i class="fas fa-user-shield absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    <input type="text" name="username" placeholder="Username Admin" 
                           class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all duration-300"
                           required>
                </div>
                
                <div class="relative">
                    <i class="fas fa-lock absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    <input type="password" name="password" placeholder="Password" 
                           class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all duration-300"
                           required>
                </div>
                
                <button type="submit" 
                        class="w-full bg-red-600 hover:bg-red-700 text-white font-semibold py-3 px-4 rounded-lg transition-all duration-300 transform hover:scale-105 focus:ring-4 focus:ring-red-200">
                    Login Admin
                </button>
            </form>

            <!-- Guest Option -->
            <div class="border-t border-gray-200 mt-6 pt-6 text-center">
                <p class="text-gray-600 mb-3">Atau lanjutkan sebagai</p>
                <a href="index.php" class="inline-block bg-gray-100 hover:bg-gray-200 text-gray-800 font-semibold py-2 px-6 rounded-lg transition-all duration-300">
                    Guest
                </a>
            </div>
        </div>
    </div>

    <script>
        // Switch antara form User dan Admin
        document.querySelectorAll('.role-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                // Update active button
                document.querySelectorAll('.role-btn').forEach(b => {
                    b.classList.remove('bg-blue-600', 'text-white');
                    b.classList.add('text-gray-600');
                });
                this.classList.remove('text-gray-600');
                this.classList.add('bg-blue-600', 'text-white');
                
                // Show corresponding form
                const role = this.dataset.role;
                document.querySelectorAll('.login-form').forEach(form => form.classList.add('hidden'));
                document.getElementById(role + 'Form').classList.remove('hidden');
            });
        });

        // Form validation enhancement
        document.querySelectorAll('input').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.classList.add('ring-2', 'ring-blue-500');
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.classList.remove('ring-2', 'ring-blue-500');
            });
        });
    </script>
</body>
</html>