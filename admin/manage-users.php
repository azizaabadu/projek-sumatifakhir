<?php
session_start();
require_once '../includes/config.php';

// Cek apakah admin sudah login
if (!isset($_SESSION['admin_id'])) {
    header('Location: ../login.php');
    exit();
}

// Get all users
$users = $pdo->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll();

// Delete user
if (isset($_GET['delete'])) {
    $user_id = $_GET['delete'];
    // Delete user's bookings first
    $pdo->prepare("DELETE FROM bookings WHERE user_id = ?")->execute([$user_id]);
    // Then delete user
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    if ($stmt->execute([$user_id])) {
        $success = "User berhasil dihapus!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Users - Alor Tourism</title>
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
            <h1 class="text-2xl font-bold text-gray-800">Kelola Users</h1>
            <p class="text-gray-600">Lihat dan kelola semua user terdaftar</p>
        </header>

        <!-- Main Content Area -->
        <main class="flex-1 overflow-y-auto p-6 bg-gray-50">
            <?php if (isset($success)): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
                    <i class="fas fa-check-circle mr-2"></i><?php echo $success; ?>
                </div>
            <?php endif; ?>

            <?php if ($users): ?>
                <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Nama</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Email</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Telepon</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Bergabung</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <?php foreach ($users as $user): ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4">
                                        <p class="font-semibold text-gray-800"><?php echo htmlspecialchars($user['full_name']); ?></p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="text-gray-600"><?php echo htmlspecialchars($user['email']); ?></p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="text-gray-600"><?php echo $user['phone'] ? htmlspecialchars($user['phone']) : '-'; ?></p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="text-sm text-gray-600"><?php echo date('d M Y', strtotime($user['created_at'])); ?></p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <a href="?delete=<?php echo $user['id']; ?>"
                                            onclick="return confirm('Hapus user <?php echo htmlspecialchars($user['full_name']); ?>?')"
                                            class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-sm transition duration-300">
                                            <i class="fas fa-trash mr-1"></i>Hapus
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php else: ?>
                <div class="bg-white rounded-2xl shadow-sm p-12 text-center">
                    <i class="fas fa-users text-gray-400 text-6xl mb-4"></i>
                    <h3 class="text-xl font-bold text-gray-600 mb-2">Belum ada user</h3>
                    <p class="text-gray-500">Tidak ada user yang terdaftar</p>
                </div>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>