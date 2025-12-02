<?php
session_start();
require_once '../includes/config.php';

// Cek apakah admin sudah login
if (!isset($_SESSION['admin_id'])) {
    header('Location: ../login.php');
    exit();
}

$success = '';

// Update booking status
if (isset($_GET['update_status'])) {
    $booking_id = $_GET['update_status'];
    $new_status = $_GET['status'];
    $stmt = $pdo->prepare("UPDATE bookings SET status = ? WHERE id = ?");
    if ($stmt->execute([$new_status, $booking_id])) {
        $success = "Status booking berhasil diupdate!";
    }
}

// Get all bookings with user and item details
$bookings = $pdo->query("
    SELECT b.*, u.full_name, u.email,
    CASE
        WHEN b.item_type = 'transport' THEN t.name
        WHEN b.item_type = 'stay' THEN s.name
    END as item_name,
    CASE
        WHEN b.item_type = 'transport' THEN t.price_per_day
        WHEN b.item_type = 'stay' THEN s.price_per_night
    END as price_per_unit
    FROM bookings b
    JOIN users u ON b.user_id = u.id
    LEFT JOIN transport t ON b.item_type = 'transport' AND b.item_id = t.id
    LEFT JOIN stay s ON b.item_type = 'stay' AND b.item_id = s.id
    ORDER BY b.created_at DESC
")->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pesanan - Alor Tourism</title>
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
            <h1 class="text-2xl font-bold text-gray-800">Kelola Pesanan</h1>
            <p class="text-gray-600">Lihat dan kelola semua pesanan dari users</p>
        </header>

        <!-- Main Content Area -->
        <main class="flex-1 overflow-y-auto p-6 bg-gray-50">
            <?php if ($success): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
                    <i class="fas fa-check-circle mr-2"></i><?php echo $success; ?>
                </div>
            <?php endif; ?>

            <?php if ($bookings): ?>
                <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">User</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Item</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Tanggal</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Total</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <?php foreach ($bookings as $booking): ?>
                                <?php
                                    $start = new DateTime($booking['start_date']);
                                    $end = new DateTime($booking['end_date']);
                                    $days = $start->diff($end)->days + 1;
                                ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4">
                                        <div>
                                            <p class="font-semibold text-gray-800"><?php echo htmlspecialchars($booking['full_name']); ?></p>
                                            <p class="text-sm text-gray-600"><?php echo htmlspecialchars($booking['email']); ?></p>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="font-semibold"><?php echo htmlspecialchars($booking['item_name']); ?></p>
                                        <p class="text-sm text-gray-600 capitalize">
                                            <?php echo $booking['item_type'] == 'transport' ? 'Transportasi' : 'Penginapan'; ?>
                                        </p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="text-sm"><?php echo date('d M Y', strtotime($booking['start_date'])); ?></p>
                                        <p class="text-sm text-gray-600">s/d <?php echo date('d M Y', strtotime($booking['end_date'])); ?></p>
                                        <p class="text-xs text-gray-500"><?php echo $days; ?> <?php echo $booking['item_type'] == 'transport' ? 'hari' : 'malam'; ?></p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="font-semibold text-blue-600">Rp <?php echo number_format($booking['total_price'], 0, ',', '.'); ?></p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold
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
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex space-x-2">
                                            <?php if ($booking['status'] == 'pending'): ?>
                                                <a href="?update_status=<?php echo $booking['id']; ?>&status=confirmed"
                                                    class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded text-sm transition duration-300">
                                                    Konfirmasi
                                                </a>
                                            <?php endif; ?>
                                            <?php if ($booking['status'] == 'confirmed'): ?>
                                                <a href="?update_status=<?php echo $booking['id']; ?>&status=completed"
                                                    class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm transition duration-300">
                                                    Selesai
                                                </a>
                                            <?php endif; ?>
                                            <?php if (in_array($booking['status'], ['pending', 'confirmed'])): ?>
                                                <a href="?update_status=<?php echo $booking['id']; ?>&status=cancelled"
                                                    class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-sm transition duration-300">
                                                    Batalkan
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php else: ?>
                <div class="bg-white rounded-2xl shadow-sm p-12 text-center">
                    <i class="fas fa-calendar-times text-gray-400 text-6xl mb-4"></i>
                    <h3 class="text-xl font-bold text-gray-600 mb-2">Belum ada pesanan</h3>
                    <p class="text-gray-500">Tidak ada pesanan yang ditemukan</p>
                </div>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>