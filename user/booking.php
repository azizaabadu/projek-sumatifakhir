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
$booking_type = isset($_GET['type']) ? $_GET['type'] : 'transport';
$error = '';
$success = '';

// Get available transport
$transport_list = $pdo->query("SELECT * FROM transport WHERE available = 1 ORDER BY name")->fetchAll();

// Get available stay
$stay_list = $pdo->query("SELECT * FROM stay WHERE available = 1 ORDER BY name")->fetchAll();

// Process booking
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $item_type = $_POST['item_type'];
    $item_id = $_POST['item_id'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    
    // Validasi
    if (empty($start_date) || empty($end_date)) {
        $error = "Tanggal harus diisi!";
    } elseif ($start_date > $end_date) {
        $error = "Tanggal selesai harus setelah tanggal mulai!";
    } else {
        // Calculate total price based on days
        $start = new DateTime($start_date);
        $end = new DateTime($end_date);
        $days = $start->diff($end)->days + 1;
        
        if ($item_type == 'transport') {
            $stmt = $pdo->prepare("SELECT * FROM transport WHERE id = ?");
            $stmt->execute([$item_id]);
            $item = $stmt->fetch();
            $price_per_day = $item['price_per_day'];
        } else {
            $stmt = $pdo->prepare("SELECT * FROM stay WHERE id = ?");
            $stmt->execute([$item_id]);
            $item = $stmt->fetch();
            $price_per_day = $item['price_per_night'];
        }
        
        $total_price = $days * $price_per_day;
        
        // Insert booking
        $stmt = $pdo->prepare("INSERT INTO bookings (user_id, item_type, item_id, start_date, end_date, total_price) VALUES (?, ?, ?, ?, ?, ?)");
        
        if ($stmt->execute([$user_id, $item_type, $item_id, $start_date, $end_date, $total_price])) {
            $success = "Booking berhasil! Total: Rp " . number_format($total_price, 0, ',', '.');
        } else {
            $error = "Gagal melakukan booking. Silakan coba lagi.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking - Alor Tourism</title>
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
            <a href="booking.php" class="flex items-center space-x-3 p-3 bg-blue-100 text-blue-600 rounded-lg font-semibold">
                <i class="fas fa-calendar-plus w-5 text-center"></i>
                <span class="sidebar-text">Booking</span>
            </a>
            <a href="my-bookings.php" class="flex items-center space-x-3 p-3 text-gray-700 hover:bg-gray-100 rounded-lg transition duration-300">
                <i class="fas fa-list-alt w-5 text-center"></i>
                <span class="sidebar-text">Pesanan Saya</span>
            </a>
            <a href="profile.php" class="flex items-center space-x-3 p-3 text-gray-700 hover:bg-gray-100 rounded-lg transition duration-300">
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
            <h1 class="text-2xl font-bold text-gray-800">Booking</h1>
            <p class="text-gray-600">Pesan transportasi dan penginapan untuk trip Anda</p>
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
                    <a href="my-bookings.php" class="block mt-2 text-green-800 font-semibold hover:text-green-900">
                        Lihat pesanan saya →
                    </a>
                </div>
            <?php endif; ?>

            <!-- Booking Type Selection -->
            <div class="bg-white rounded-2xl shadow-sm p-6 mb-8">
                <div class="flex bg-gray-100 rounded-xl p-1">
                    <a href="?type=transport"
                        class="flex-1 py-3 px-4 rounded-lg font-semibold text-center transition-all duration-300 <?php echo $booking_type == 'transport' ? 'bg-blue-600 text-white' : 'text-gray-600'; ?>">
                        <i class="fas fa-motorcycle mr-2"></i>Transportasi
                    </a>
                    <a href="?type=stay"
                        class="flex-1 py-3 px-4 rounded-lg font-semibold text-center transition-all duration-300 <?php echo $booking_type == 'stay' ? 'bg-green-600 text-white' : 'text-gray-600'; ?>">
                        <i class="fas fa-hotel mr-2"></i>Penginapan
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Booking Form -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-2xl shadow-sm p-6 sticky top-4">
                        <h2 class="text-xl font-bold text-gray-800 mb-4">Form Booking</h2>
                        
                        <form method="POST" class="space-y-4">
                            <input type="hidden" name="item_type" value="<?php echo $booking_type; ?>">
                            
                            <!-- Item Selection -->
                            <div>
                                <label class="block text-gray-700 text-sm font-semibold mb-2">
                                    Pilih <?php echo $booking_type == 'transport' ? 'Transportasi' : 'Penginapan'; ?>
                                </label>
                                <select name="item_id" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all duration-300" required>
                                    <option value="">-- Pilih --</option>
                                    <?php if ($booking_type == 'transport'): ?>
                                        <?php foreach ($transport_list as $transport): ?>
                                            <option value="<?php echo $transport['id']; ?>">
                                                <?php echo htmlspecialchars($transport['name']); ?> - Rp <?php echo number_format($transport['price_per_day'], 0, ',', '.'); ?>/hari
                                            </option>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <?php foreach ($stay_list as $stay): ?>
                                            <option value="<?php echo $stay['id']; ?>">
                                                <?php echo htmlspecialchars($stay['name']); ?> - Rp <?php echo number_format($stay['price_per_night'], 0, ',', '.'); ?>/malam
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                            
                            <!-- Start Date -->
                            <div>
                                <label class="block text-gray-700 text-sm font-semibold mb-2" for="start_date">
                                    Tanggal Mulai
                                </label>
                                <input type="date" name="start_date" id="start_date" 
                                       min="<?php echo date('Y-m-d'); ?>"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all duration-300"
                                       required>
                            </div>
                            
                            <!-- End Date -->
                            <div>
                                <label class="block text-gray-700 text-sm font-semibold mb-2" for="end_date">
                                    Tanggal Selesai
                                </label>
                                <input type="date" name="end_date" id="end_date" 
                                       min="<?php echo date('Y-m-d'); ?>"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all duration-300"
                                       required>
                            </div>
                            
                            <button type="submit" 
                                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-4 rounded-lg transition-all duration-300 transform hover:scale-105 focus:ring-4 focus:ring-blue-200">
                                <i class="fas fa-calendar-check mr-2"></i>Booking Sekarang
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Available Items -->
                <div class="lg:col-span-2">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6">
                        <?php echo $booking_type == 'transport' ? 'Transportasi Tersedia' : 'Penginapan Tersedia'; ?>
                    </h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <?php if ($booking_type == 'transport'): ?>
                            <?php foreach ($transport_list as $transport): ?>
                                <div class="bg-white rounded-2xl shadow-sm overflow-hidden hover:shadow-md transition duration-300">
                                    <div class="h-48 bg-gray-200 flex items-center justify-center">
                                        <?php if ($transport['image']): ?>
                                            <img src="../assets/images/transport/<?php echo $transport['image']; ?>" alt="<?php echo htmlspecialchars($transport['name']); ?>" class="h-full w-full object-cover">
                                        <?php else: ?>
                                            <i class="fas fa-motorcycle text-gray-400 text-6xl"></i>
                                        <?php endif; ?>
                                    </div>
                                    <div class="p-6">
                                        <h3 class="text-xl font-bold text-gray-800 mb-2"><?php echo htmlspecialchars($transport['name']); ?></h3>
                                        <p class="text-gray-600 mb-3"><?php echo htmlspecialchars($transport['description']); ?></p>
                                        <div class="flex justify-between items-center">
                                            <span class="text-2xl font-bold text-blue-600">
                                                Rp <?php echo number_format($transport['price_per_day'], 0, ',', '.'); ?>/hari
                                            </span>
                                            <span class="bg-green-100 text-green-800 text-sm px-3 py-1 rounded-full">
                                                Tersedia
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <?php foreach ($stay_list as $stay): ?>
                                <div class="bg-white rounded-2xl shadow-sm overflow-hidden hover:shadow-md transition duration-300">
                                    <div class="h-48 bg-gray-200 flex items-center justify-center">
                                        <?php if ($stay['image']): ?>
                                            <img src="../assets/images/stay/<?php echo $stay['image']; ?>" alt="<?php echo htmlspecialchars($stay['name']); ?>" class="h-full w-full object-cover">
                                        <?php else: ?>
                                            <i class="fas fa-hotel text-gray-400 text-6xl"></i>
                                        <?php endif; ?>
                                    </div>
                                    <div class="p-6">
                                        <h3 class="text-xl font-bold text-gray-800 mb-2"><?php echo htmlspecialchars($stay['name']); ?></h3>
                                        <p class="text-gray-600 mb-1">📍 <?php echo htmlspecialchars($stay['location']); ?></p>
                                        <p class="text-gray-600 mb-3"><?php echo htmlspecialchars($stay['description']); ?></p>
                                        <div class="flex justify-between items-center">
                                            <span class="text-2xl font-bold text-green-600">
                                                Rp <?php echo number_format($stay['price_per_night'], 0, ',', '.'); ?>/malam
                                            </span>
                                            <span class="bg-green-100 text-green-800 text-sm px-3 py-1 rounded-full">
                                                Tersedia
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                    
                    <?php if (($booking_type == 'transport' && empty($transport_list)) || ($booking_type == 'stay' && empty($stay_list))): ?>
                        <div class="text-center py-12">
                            <i class="fas fa-calendar-times text-gray-400 text-6xl mb-4"></i>
                            <h3 class="text-xl font-bold text-gray-600 mb-2">Tidak ada <?php echo $booking_type == 'transport' ? 'transportasi' : 'penginapan'; ?> tersedia</h3>
                            <p class="text-gray-500">Silakan coba lagi nanti</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>

    <script>
        // Set minimum end date based on start date
        const startDate = document.getElementById('start_date');
        const endDate = document.getElementById('end_date');
        
        startDate.addEventListener('change', function() {
            endDate.min = this.value;
            if (endDate.value && endDate.value < this.value) {
                endDate.value = this.value;
            }
        });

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
    </script>
</body>
</html>