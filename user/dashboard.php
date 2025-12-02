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

// Hitung jumlah booking user
$stmt = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE user_id = ?");
$stmt->execute([$user_id]);
$booking_count = $stmt->fetchColumn();

// Hitung jumlah transportasi yang tersedia
$transport_count = $pdo->query("SELECT COUNT(*) FROM transport WHERE available = 1")->fetchColumn();

// Hitung jumlah penginapan yang tersedia
$stay_count = $pdo->query("SELECT COUNT(*) FROM stay WHERE available = 1")->fetchColumn();

// Get recent bookings
$recent_bookings = $pdo->prepare("
    SELECT b.*, 
    CASE
        WHEN b.item_type = 'transport' THEN t.name
        WHEN b.item_type = 'stay' THEN s.name
    END as item_name
    FROM bookings b
    LEFT JOIN transport t ON b.item_type = 'transport' AND b.item_id = t.id
    LEFT JOIN stay s ON b.item_type = 'stay' AND b.item_id = s.id
    WHERE b.user_id = ?
    ORDER BY b.created_at DESC 
    LIMIT 3
");
$recent_bookings->execute([$user_id]);
$recent_bookings = $recent_bookings->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Alor Tourism</title>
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
            <a href="dashboard.php" class="flex items-center space-x-3 p-3 bg-blue-100 text-blue-600 rounded-lg font-semibold">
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
            <h1 class="text-2xl font-bold text-gray-800">Dashboard</h1>
            <p class="text-gray-600">Selamat datang, <?php echo htmlspecialchars($user_name); ?>! 🎉</p>
        </header>

        <!-- Main Content Area -->
        <main class="flex-1 overflow-y-auto p-6 bg-gray-50">
            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white rounded-2xl shadow-sm p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-blue-100 rounded-lg mr-4">
                            <i class="fas fa-calendar-check text-blue-600 text-xl"></i>
                        </div>
                        <div>
                            <p class="text-gray-600 text-sm">Total Pesanan</p>
                            <p class="text-2xl font-bold text-gray-800"><?php echo $booking_count; ?></p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-2xl shadow-sm p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-green-100 rounded-lg mr-4">
                            <i class="fas fa-motorcycle text-green-600 text-xl"></i>
                        </div>
                        <div>
                            <p class="text-gray-600 text-sm">Transportasi Tersedia</p>
                            <p class="text-2xl font-bold text-gray-800"><?php echo $transport_count; ?></p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-2xl shadow-sm p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-purple-100 rounded-lg mr-4">
                            <i class="fas fa-hotel text-purple-600 text-xl"></i>
                        </div>
                        <div>
                            <p class="text-gray-600 text-sm">Penginapan Tersedia</p>
                            <p class="text-2xl font-bold text-gray-800"><?php echo $stay_count; ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <!-- Book Transport -->
                <div class="bg-white rounded-2xl shadow-sm p-6">
                    <div class="flex items-center mb-4">
                        <div class="p-2 bg-blue-100 rounded-lg mr-3">
                            <i class="fas fa-motorcycle text-blue-600"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800">Sewa Transportasi</h3>
                    </div>
                    <p class="text-gray-600 mb-4">Sewa motor, boat, atau mobil untuk menjelajahi Alor</p>
                    <a href="booking.php?type=transport" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition duration-300 inline-block">
                        Pesan Sekarang
                    </a>
                </div>

                <!-- Book Stay -->
                <div class="bg-white rounded-2xl shadow-sm p-6">
                    <div class="flex items-center mb-4">
                        <div class="p-2 bg-green-100 rounded-lg mr-3">
                            <i class="fas fa-hotel text-green-600"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800">Booking Penginapan</h3>
                    </div>
                    <p class="text-gray-600 mb-4">Temukan hotel, resort, dan homestay terbaik di Alor</p>
                    <a href="booking.php?type=stay" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition duration-300 inline-block">
                        Pesan Sekarang
                    </a>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="bg-white rounded-2xl shadow-sm p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-semibold text-gray-800">Pesanan Terbaru</h3>
                    <a href="my-bookings.php" class="text-blue-600 hover:text-blue-800 text-sm font-semibold">
                        Lihat Semua →
                    </a>
                </div>

                <?php if ($recent_bookings): ?>
                    <div class="space-y-4">
                        <?php foreach ($recent_bookings as $booking): ?>
                            <?php
                            $start = new DateTime($booking['start_date']);
                            $end = new DateTime($booking['end_date']);
                            $days = $start->diff($end)->days + 1;
                            ?>
                            <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg">
                                <div class="flex items-center space-x-4">
                                    <div class="p-2 bg-blue-100 rounded-lg">
                                        <i class="fas fa-<?php echo $booking['item_type'] == 'transport' ? 'motorcycle' : 'hotel'; ?> text-blue-600"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-semibold text-gray-800"><?php echo htmlspecialchars($booking['item_name']); ?></h4>
                                        <p class="text-sm text-gray-600">
                                            <?php echo date('d M Y', strtotime($booking['start_date'])); ?> - 
                                            <?php echo date('d M Y', strtotime($booking['end_date'])); ?>
                                        </p>
                                    </div>
                                </div>
                                <span class="px-3 py-1 rounded-full text-sm font-semibold
                                    <?php echo $booking['status'] == 'confirmed' ? 'bg-green-100 text-green-800' :
                                          ($booking['status'] == 'pending' ? 'bg-yellow-100 text-yellow-800' :
                                          ($booking['status'] == 'completed' ? 'bg-blue-100 text-blue-800' :
                                          'bg-gray-100 text-gray-800')); ?>">
                                    <?php
                                        $status_text = [
                                            'pending' => 'Menunggu',
                                            'confirmed' => 'Dikonfirmasi',
                                            'completed' => 'Selesai',
                                            'cancelled' => 'Dibatalkan'
                                        ];
                                        echo $status_text[$booking['status']] ?? ucfirst($booking['status']);
                                    ?>
                                </span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-8">
                        <i class="fas fa-history text-gray-400 text-4xl mb-3"></i>
                        <p class="text-gray-500">Belum ada aktivitas terbaru</p>
                        <a href="booking.php" class="text-blue-600 hover:text-blue-800 mt-2 inline-block">
                            Mulai pesan pertama Anda →
                        </a>
                    </div>
                <?php endif; ?>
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
    </script>
</body>
</html>