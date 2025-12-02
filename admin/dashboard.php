<?php
session_start();
require_once '../includes/config.php';

// Cek apakah admin sudah login
if (!isset($_SESSION['admin_id'])) {
    header('Location: ../login.php');
    exit();
}

$admin_name = $_SESSION['admin_name'];

// Hitung statistik
$users_count = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$bookings_count = $pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
$transport_count = $pdo->query("SELECT COUNT(*) FROM transport")->fetchColumn();
$stay_count = $pdo->query("SELECT COUNT(*) FROM stay")->fetchColumn();

// Recent bookings
$recent_bookings = $pdo->query("SELECT b.*, u.full_name FROM bookings b JOIN users u ON b.user_id = u.id ORDER BY b.created_at DESC LIMIT 5")->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Alor Tourism</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 flex h-screen">
    <!-- Sidebar -->
    <?php include 'sidebar.php'; ?>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col overflow-hidden">
        <!-- Top Header -->
        <header class="bg-white shadow-sm border-b border-gray-200">
            <div class="flex justify-between items-center px-6 py-4">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Dashboard</h1>
                    <p class="text-gray-600">Selamat datang di panel administrator</p>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="text-right">
                        <p class="text-sm text-gray-600"><?php echo date('l, d F Y'); ?></p>
                        <p class="text-sm text-gray-500"><?php echo date('H:i'); ?></p>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content Area -->
        <main class="flex-1 overflow-y-auto p-6 bg-gray-50">
            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-white rounded-2xl shadow-sm p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-blue-100 rounded-lg mr-4">
                            <i class="fas fa-users text-blue-600 text-xl"></i>
                        </div>
                        <div>
                            <p class="text-gray-600 text-sm">Total Users</p>
                            <p class="text-2xl font-bold text-gray-800"><?php echo $users_count; ?></p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-2xl shadow-sm p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-green-100 rounded-lg mr-4">
                            <i class="fas fa-calendar-check text-green-600 text-xl"></i>
                        </div>
                        <div>
                            <p class="text-gray-600 text-sm">Total Pesanan</p>
                            <p class="text-2xl font-bold text-gray-800"><?php echo $bookings_count; ?></p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-2xl shadow-sm p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-purple-100 rounded-lg mr-4">
                            <i class="fas fa-motorcycle text-purple-600 text-xl"></i>
                        </div>
                        <div>
                            <p class="text-gray-600 text-sm">Transportasi</p>
                            <p class="text-2xl font-bold text-gray-800"><?php echo $transport_count; ?></p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-2xl shadow-sm p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-orange-100 rounded-lg mr-4">
                            <i class="fas fa-hotel text-orange-600 text-xl"></i>
                        </div>
                        <div>
                            <p class="text-gray-600 text-sm">Penginapan</p>
                            <p class="text-2xl font-bold text-gray-800"><?php echo $stay_count; ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <a href="manage-transport.php" class="bg-white rounded-2xl shadow-sm p-6 hover:shadow-md transition duration-300">
                    <div class="flex items-center mb-3">
                        <div class="p-2 bg-blue-100 rounded-lg mr-3">
                            <i class="fas fa-plus text-blue-600"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800">Kelola Transportasi</h3>
                    </div>
                    <p class="text-gray-600 text-sm">Tambah, edit, atau hapus data transportasi</p>
                </a>

                <a href="manage-stay.php" class="bg-white rounded-2xl shadow-sm p-6 hover:shadow-md transition duration-300">
                    <div class="flex items-center mb-3">
                        <div class="p-2 bg-green-100 rounded-lg mr-3">
                            <i class="fas fa-plus text-green-600"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800">Kelola Penginapan</h3>
                    </div>
                    <p class="text-gray-600 text-sm">Kelola data hotel, resort, dan homestay</p>
                </a>

                <a href="manage-bookings.php" class="bg-white rounded-2xl shadow-sm p-6 hover:shadow-md transition duration-300">
                    <div class="flex items-center mb-3">
                        <div class="p-2 bg-purple-100 rounded-lg mr-3">
                            <i class="fas fa-list text-purple-600"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800">Kelola Pesanan</h3>
                    </div>
                    <p class="text-gray-600 text-sm">Lihat dan konfirmasi pesanan users</p>
                </a>
            </div>

            <!-- Recent Bookings -->
            <div class="bg-white rounded-2xl shadow-sm p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-semibold text-gray-800">Pesanan Terbaru</h3>
                    <a href="manage-bookings.php" class="text-blue-600 hover:text-blue-800 text-sm font-semibold">
                        Lihat Semua →
                    </a>
                </div>
                
                <?php if ($recent_bookings): ?>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="bg-gray-50">
                                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600">User</th>
                                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600">Tipe</th>
                                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600">Tanggal</th>
                                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_bookings as $booking): ?>
                                <tr class="border-t hover:bg-gray-50">
                                    <td class="px-4 py-3 text-sm"><?php echo htmlspecialchars($booking['full_name']); ?></td>
                                    <td class="px-4 py-3 text-sm"><?php echo ucfirst($booking['item_type']); ?></td>
                                    <td class="px-4 py-3 text-sm"><?php echo date('d M Y', strtotime($booking['created_at'])); ?></td>
                                    <td class="px-4 py-3 text-sm">
                                        <span class="px-2 py-1 rounded-full text-xs 
                                            <?php echo $booking['status'] == 'confirmed' ? 'bg-green-100 text-green-800' : 
                                                  ($booking['status'] == 'pending' ? 'bg-yellow-100 text-yellow-800' : 
                                                  'bg-gray-100 text-gray-800'); ?>">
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
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-8">
                        <i class="fas fa-calendar-times text-gray-400 text-4xl mb-3"></i>
                        <p class="text-gray-500">Belum ada pesanan</p>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>
</html>