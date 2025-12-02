<?php
// Cek apakah admin sudah login
if (!isset($_SESSION['admin_id'])) {
    header('Location: ../login.php');
    exit();
}

// Get stats for semua halaman
try {
    $users_count = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
    $bookings_count = $pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
    $transport_count = $pdo->query("SELECT COUNT(*) FROM transport")->fetchColumn();
    $stay_count = $pdo->query("SELECT COUNT(*) FROM stay")->fetchColumn();
    
    // Untuk discover dan gallery, gunakan try-catch jika tabel belum ada
    try {
        $discover_count = $pdo->query("SELECT COUNT(*) FROM discover_items")->fetchColumn();
    } catch (Exception $e) {
        $discover_count = 0;
    }
    
    try {
        $gallery_count = $pdo->query("SELECT COUNT(*) FROM gallery_items")->fetchColumn();
    } catch (Exception $e) {
        $gallery_count = 0;
    }
} catch (PDOException $e) {
    // Default values jika error
    $users_count = $bookings_count = $transport_count = $stay_count = $discover_count = $gallery_count = 0;
}
?>

<!-- SIDEBAR UNTUK SEMUA HALAMAN ADMIN -->
<div class="sidebar bg-white shadow-lg w-64 flex flex-col">
    <!-- Logo -->
    <div class="p-6 border-b border-gray-200">
        <div class="flex items-center space-x-3">
            <img src="../assets/images/logo.png" alt="Alor Tourism" class="h-8">
            <span class="text-xl font-bold text-gray-800">Admin Panel</span>
        </div>
    </div>

    <!-- Admin Info -->
    <div class="p-4 border-b border-gray-200">
        <div class="flex items-center space-x-3">
            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                <i class="fas fa-user-shield text-blue-600"></i>
            </div>
            <div>
                <p class="text-sm font-semibold text-gray-800"><?php echo htmlspecialchars($_SESSION['admin_name']); ?></p>
                <p class="text-xs text-gray-600">Administrator</p>
            </div>
        </div>
    </div>

    <!-- Navigation Menu - SAMA UNTUK SEMUA HALAMAN -->
    <nav class="flex-1 p-4 space-y-2">
        <!-- Dashboard -->
        <a href="dashboard.php" class="nav-menu <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
            <i class="fas fa-tachometer-alt w-5 text-center"></i>
            <span>Dashboard</span>
        </a>

        <!-- Content Management -->
        <div class="nav-section">CONTENT</div>
        
        <a href="manage-discover.php" class="nav-menu <?php echo basename($_SERVER['PHP_SELF']) == 'manage-discover.php' ? 'active' : ''; ?>">
            <i class="fas fa-compass w-5 text-center"></i>
            <span>Discover</span>
            <span class="nav-badge"><?php echo $discover_count; ?></span>
        </a>
        
        <a href="manage-gallery.php" class="nav-menu <?php echo basename($_SERVER['PHP_SELF']) == 'manage-gallery.php' ? 'active' : ''; ?>">
            <i class="fas fa-images w-5 text-center"></i>
            <span>Gallery</span>
            <span class="nav-badge"><?php echo $gallery_count; ?></span>
        </a>

        <!-- Tourism Management -->
        <div class="nav-section">TOURISM</div>
        
        <a href="manage-transport.php" class="nav-menu <?php echo basename($_SERVER['PHP_SELF']) == 'manage-transport.php' ? 'active' : ''; ?>">
            <i class="fas fa-motorcycle w-5 text-center"></i>
            <span>Transportasi</span>
            <span class="nav-badge"><?php echo $transport_count; ?></span>
        </a>
        
        <a href="manage-stay.php" class="nav-menu <?php echo basename($_SERVER['PHP_SELF']) == 'manage-stay.php' ? 'active' : ''; ?>">
            <i class="fas fa-hotel w-5 text-center"></i>
            <span>Penginapan</span>
            <span class="nav-badge"><?php echo $stay_count; ?></span>
        </a>

        <!-- User Management -->
        <div class="nav-section">USERS</div>
        
        <a href="manage-bookings.php" class="nav-menu <?php echo basename($_SERVER['PHP_SELF']) == 'manage-bookings.php' ? 'active' : ''; ?>">
            <i class="fas fa-calendar-check w-5 text-center"></i>
            <span>Pesanan</span>
            <span class="nav-badge"><?php echo $bookings_count; ?></span>
        </a>
        
        <a href="manage-users.php" class="nav-menu <?php echo basename($_SERVER['PHP_SELF']) == 'manage-users.php' ? 'active' : ''; ?>">
            <i class="fas fa-users w-5 text-center"></i>
            <span>Users</span>
            <span class="nav-badge"><?php echo $users_count; ?></span>
        </a>

        <!-- Admin Management -->
        <div class="nav-section">ADMIN</div>
        
        <a href="add-admin.php" class="nav-menu <?php echo basename($_SERVER['PHP_SELF']) == 'add-admin.php' ? 'active' : ''; ?>">
            <i class="fas fa-user-plus w-5 text-center"></i>
            <span>Tambah Admin</span>
        </a>
    </nav>

    <!-- Logout -->
    <div class="p-4 border-t border-gray-200">
        <a href="../logout.php" class="nav-menu logout">
            <i class="fas fa-sign-out-alt w-5 text-center"></i>
            <span>Logout</span>
        </a>
    </div>
</div>

<style>
.nav-menu {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 16px;
    border-radius: 8px;
    color: #4B5563;
    text-decoration: none;
    transition: all 0.3s ease;
    font-weight: 500;
}

.nav-menu:hover {
    background-color: #EFF6FF;
    color: #1E40AF;
}

.nav-menu.active {
    background-color: #3B82F6;
    color: white;
}

.nav-section {
    padding: 8px 16px;
    margin-top: 16px;
    font-size: 11px;
    font-weight: 600;
    color: #6B7280;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.nav-badge {
    background: #EF4444;
    color: white;
    padding: 2px 8px;
    border-radius: 12px;
    font-size: 11px;
    font-weight: 600;
    margin-left: auto;
}

.nav-menu.logout:hover {
    background-color: #FEF2F2;
    color: #DC2626;
}
</style>