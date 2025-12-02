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

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_discover'])) {
        $title = trim($_POST['title']);
        $description = trim($_POST['description']);
        $category = $_POST['category'];
        $meta_tags = trim($_POST['meta_tags']);
        $featured = isset($_POST['featured']) ? 1 : 0;
        
        // Handle image upload
        $image_name = '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $image = $_FILES['image'];
            $image_name = time() . '_' . basename($image['name']);
            $target_path = '../assets/images/' . $image_name;
            
            if (move_uploaded_file($image['tmp_name'], $target_path)) {
                // Image uploaded successfully
            } else {
                $error = "Gagal upload gambar.";
            }
        }
        
        if (empty($error)) {
            $stmt = $pdo->prepare("INSERT INTO discover_items (title, description, image, category, meta_tags, featured) VALUES (?, ?, ?, ?, ?, ?)");
            if ($stmt->execute([$title, $description, $image_name, $category, $meta_tags, $featured])) {
                $success = "Discover item berhasil ditambahkan!";
            } else {
                $error = "Gagal menambahkan discover item.";
            }
        }
    }
}

// Get all discover items
$discover_items = $pdo->query("SELECT * FROM discover_items ORDER BY created_at DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Discover - Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 flex h-screen">
    <!-- Include Sidebar -->
    <?php include 'sidebar.php'; ?>

    <!-- Main Content -->
    <div class="main-content flex-1 flex flex-col overflow-hidden">
        <!-- Top Header -->
        <header class="bg-white shadow-sm border-b border-gray-200 px-6 py-4">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Manage Discover Content</h1>
                    <p class="text-gray-600">Kelola konten discover untuk website Alor Island</p>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-sm text-gray-500"><?php echo date('l, d F Y'); ?></span>
                </div>
            </div>
        </header>

        <!-- Main Content Area -->
        <main class="flex-1 overflow-y-auto p-6 bg-gray-50">
            <!-- Messages -->
            <?php if ($error): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6 flex items-center">
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    <span><?php echo $error; ?></span>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6 flex items-center">
                    <i class="fas fa-check-circle mr-2"></i>
                    <span><?php echo $success; ?></span>
                </div>
            <?php endif; ?>

            <!-- Add Discover Form -->
            <div class="bg-white rounded-2xl shadow-sm p-6 mb-8">
                <h2 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
                    <i class="fas fa-plus-circle text-blue-600 mr-2"></i>
                    Tambah Discover Baru
                </h2>
                
                <form method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <input type="hidden" name="add_discover" value="1">
                    
                    <div class="md:col-span-2">
                        <label class="block text-gray-700 text-sm font-semibold mb-2">Judul Discover</label>
                        <input type="text" name="title" required 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all duration-300"
                               placeholder="Masukkan judul discover item">
                    </div>
                    
                    <div class="md:col-span-2">
                        <label class="block text-gray-700 text-sm font-semibold mb-2">Deskripsi</label>
                        <textarea name="description" rows="4" required 
                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all duration-300"
                                  placeholder="Tulis deskripsi tentang tempat atau aktivitas"></textarea>
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 text-sm font-semibold mb-2">Kategori</label>
                        <select name="category" required 
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all duration-300">
                            <option value="">Pilih Kategori</option>
                            <option value="Nature">Nature</option>
                            <option value="Marine">Marine</option>
                            <option value="Culture">Culture</option>
                            <option value="Adventure">Adventure</option>
                            <option value="Beach">Beach</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 text-sm font-semibold mb-2">Meta Tags</label>
                        <input type="text" name="meta_tags" 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all duration-300"
                               placeholder="hiking,photography,adventure">
                        <p class="text-xs text-gray-500 mt-1">Pisahkan dengan koma</p>
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 text-sm font-semibold mb-2">Gambar</label>
                        <input type="file" name="image" accept="image/*" required 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all duration-300">
                    </div>
                    
                    <div class="flex items-center">
                        <input type="checkbox" name="featured" id="featured" class="mr-2 w-5 h-5 text-blue-600 rounded focus:ring-blue-500">
                        <label for="featured" class="text-gray-700 text-sm font-semibold">Featured Item</label>
                    </div>
                    
                    <div class="md:col-span-2">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-lg transition-all duration-300 transform hover:scale-105 focus:ring-4 focus:ring-blue-200 flex items-center">
                            <i class="fas fa-plus mr-2"></i>Tambah Discover
                        </button>
                    </div>
                </form>
            </div>

            <!-- Discover Items List -->
            <div class="bg-white rounded-2xl shadow-sm p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
                    <i class="fas fa-list text-blue-600 mr-2"></i>
                    Daftar Discover Items (<?php echo count($discover_items); ?>)
                </h2>
                
                <?php if (empty($discover_items)): ?>
                    <div class="text-center py-12">
                        <i class="fas fa-inbox text-gray-300 text-6xl mb-4"></i>
                        <p class="text-gray-500 text-lg">Belum ada discover items</p>
                        <p class="text-gray-400">Tambahkan discover item pertama Anda menggunakan form di atas</p>
                    </div>
                <?php else: ?>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Gambar</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Judul</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Kategori</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Featured</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <?php foreach ($discover_items as $item): ?>
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4">
                                        <img src="../assets/images/<?php echo $item['image']; ?>" 
                                             alt="<?php echo htmlspecialchars($item['title']); ?>" 
                                             class="h-12 w-12 object-cover rounded-lg shadow-sm">
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm font-semibold text-gray-800"><?php echo htmlspecialchars($item['title']); ?></div>
                                        <div class="text-sm text-gray-600 truncate max-w-xs"><?php echo htmlspecialchars(substr($item['description'], 0, 100)); ?>...</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-3 py-1 text-xs font-semibold bg-blue-100 text-blue-800 rounded-full"><?php echo $item['category']; ?></span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <?php if ($item['featured']): ?>
                                            <span class="px-3 py-1 text-xs font-semibold bg-green-100 text-green-800 rounded-full flex items-center w-fit">
                                                <i class="fas fa-star mr-1"></i> Featured
                                            </span>
                                        <?php else: ?>
                                            <span class="px-3 py-1 text-xs font-semibold bg-gray-100 text-gray-800 rounded-full">Normal</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-3 py-1 text-xs font-semibold <?php echo $item['status'] == 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?> rounded-full">
                                            <?php echo ucfirst($item['status']); ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex space-x-2">
                                            <a href="edit-discover.php?id=<?php echo $item['id']; ?>" 
                                                class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded-lg text-sm transition duration-300 flex items-center">
                                                <i class="fas fa-edit mr-1"></i> Edit
                                            </a>
                                            <a href="?delete_discover=<?php echo $item['id']; ?>" 
                                               onclick="return confirm('Apakah Anda yakin ingin menghapus discover item ini?')" 
                                               class="bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded-lg text-sm transition duration-300 flex items-center">
                                                <i class="fas fa-trash mr-1"></i> Hapus
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>

</body>
</html>