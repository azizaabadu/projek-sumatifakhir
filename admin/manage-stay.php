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

// Handle image upload
function uploadImage($file, $target_dir = "../assets/images/stay/") {
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $target_file = $target_dir . basename($file["name"]);
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    
    // Check if image file is actual image
    $check = getimagesize($file["tmp_name"]);
    if ($check === false) {
        return ["success" => false, "error" => "File bukan gambar."];
    }
    
    // Check file size (max 2MB)
    if ($file["size"] > 2000000) {
        return ["success" => false, "error" => "Ukuran file maksimal 2MB."];
    }
    
    // Allow certain file formats
    if (!in_array($imageFileType, ["jpg", "jpeg", "png", "gif"])) {
        return ["success" => false, "error" => "Hanya format JPG, JPEG, PNG & GIF yang diizinkan."];
    }
    
    // Generate unique filename
    $new_filename = uniqid() . '.' . $imageFileType;
    $target_file = $target_dir . $new_filename;
    
    if (move_uploaded_file($file["tmp_name"], $target_file)) {
        return ["success" => true, "filename" => $new_filename];
    } else {
        return ["success" => false, "error" => "Terjadi kesalahan saat upload."];
    }
}

// Add new stay
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_stay'])) {
    $name = trim($_POST['name']);
    $type = $_POST['type'];
    $price_per_night = $_POST['price_per_night'];
    $location = trim($_POST['location']);
    $description = trim($_POST['description']);
    
    $image_filename = null;
    
    // Handle image upload if provided
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $upload_result = uploadImage($_FILES['image']);
        if ($upload_result['success']) {
            $image_filename = $upload_result['filename'];
        } else {
            $error = $upload_result['error'];
        }
    }
    
    if (empty($error)) {
        if (empty($name) || empty($price_per_night)) {
            $error = "Nama dan harga harus diisi!";
        } else {
            $stmt = $pdo->prepare("INSERT INTO stay (name, type, price_per_night, location, description, image) VALUES (?, ?, ?, ?, ?, ?)");
            if ($stmt->execute([$name, $type, $price_per_night, $location, $description, $image_filename])) {
                $success = "Penginapan berhasil ditambahkan!";
            } else {
                $error = "Gagal menambah penginapan!";
            }
        }
    }
}

// Update stay
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_stay'])) {
    $id = $_POST['id'];
    $name = trim($_POST['name']);
    $type = $_POST['type'];
    $price_per_night = $_POST['price_per_night'];
    $location = trim($_POST['location']);
    $description = trim($_POST['description']);
    $available = isset($_POST['available']) ? 1 : 0;
    
    // Handle image upload if new image provided
    $image_update = "";
    $image_params = [];
    
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $upload_result = uploadImage($_FILES['image']);
        if ($upload_result['success']) {
            $image_update = ", image = ?";
            $image_params = [$upload_result['filename']];
        } else {
            $error = $upload_result['error'];
        }
    }
    
    if (empty($error)) {
        $stmt = $pdo->prepare("UPDATE stay SET name = ?, type = ?, price_per_night = ?, location = ?, description = ?, available = ? $image_update WHERE id = ?");
        $params = [$name, $type, $price_per_night, $location, $description, $available, ...$image_params, $id];
        
        if ($stmt->execute($params)) {
            $success = "Penginapan berhasil diupdate!";
        } else {
            $error = "Gagal mengupdate penginapan!";
        }
    }
}

// Delete stay
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM stay WHERE id = ?");
    if ($stmt->execute([$id])) {
        $success = "Penginapan berhasil dihapus!";
    } else {
        $error = "Gagal menghapus penginapan!";
    }
}

// Get all stay
$stay_list = $pdo->query("SELECT * FROM stay ORDER BY name")->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Penginapan - Alor Tourism</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .sidebar { transition: all 0.3s ease; }
        .sidebar-collapsed { width: 70px; }
        .sidebar-collapsed .sidebar-text { display: none; }
        .main-content { transition: all 0.3s ease; }
        .image-preview { max-height: 200px; object-fit: cover; }
    </style>
</head>
<body class="bg-gray-50 flex h-screen">
    <!-- Sidebar -->
    <?php include 'sidebar.php'; ?>

    <!-- Main Content -->
    <div class="main-content flex-1 flex flex-col overflow-hidden">
        <!-- Top Header -->
        <header class="bg-white shadow-sm border-b border-gray-200 px-6 py-4">
            <h1 class="text-2xl font-bold text-gray-800">Kelola Penginapan</h1>
            <p class="text-gray-600">Tambah dan kelola data penginapan</p>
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
                <!-- Add Stay Form -->
                <div class="bg-white rounded-2xl shadow-sm p-6">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6">Tambah Penginapan Baru</h2>
                    
                    <form method="POST" enctype="multipart/form-data" class="space-y-4">
                        <input type="hidden" name="add_stay" value="1">
                        
                        <div>
                            <label class="block text-gray-700 text-sm font-semibold mb-2" for="name">
                                Nama Penginapan
                            </label>
                            <input type="text" name="name" id="name" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all duration-300">
                        </div>

                        <div>
                            <label class="block text-gray-700 text-sm font-semibold mb-2" for="type">
                                Tipe
                            </label>
                            <select name="type" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all duration-300" required>
                                <option value="hotel">Hotel</option>
                                <option value="resort">Resort</option>
                                <option value="homestay">Homestay</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-gray-700 text-sm font-semibold mb-2" for="price_per_night">
                                Harga per Malam (Rp)
                            </label>
                            <input type="number" name="price_per_night" id="price_per_night" min="0" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all duration-300">
                        </div>

                        <div>
                            <label class="block text-gray-700 text-sm font-semibold mb-2" for="location">
                                Lokasi
                            </label>
                            <input type="text" name="location" id="location" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all duration-300">
                        </div>

                        <div>
                            <label class="block text-gray-700 text-sm font-semibold mb-2" for="image">
                                Gambar (Optional)
                            </label>
                            <input type="file" name="image" id="image" accept="image/*"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all duration-300">
                            <div id="imagePreview" class="mt-2 hidden">
                                <img id="preview" class="image-preview rounded-lg border">
                            </div>
                        </div>

                        <div>
                            <label class="block text-gray-700 text-sm font-semibold mb-2" for="description">
                                Deskripsi
                            </label>
                            <textarea name="description" id="description" rows="3"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all duration-300"></textarea>
                        </div>

                        <button type="submit"
                            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-4 rounded-lg transition-all duration-300 transform hover:scale-105 focus:ring-4 focus:ring-blue-200">
                            <i class="fas fa-plus mr-2"></i>Tambah Penginapan
                        </button>
                    </form>
                </div>

                <!-- Stay List -->
                <div class="bg-white rounded-2xl shadow-sm p-6">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6">Daftar Penginapan</h2>
                    
                    <?php if ($stay_list): ?>
                        <div class="space-y-4">
                            <?php foreach ($stay_list as $stay): ?>
                                <div class="border border-gray-200 rounded-lg p-4">
                                    <form method="POST" enctype="multipart/form-data" class="space-y-3">
                                        <input type="hidden" name="update_stay" value="1">
                                        <input type="hidden" name="id" value="<?php echo $stay['id']; ?>">
                                        
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                            <div>
                                                <label class="block text-gray-700 text-sm font-semibold mb-1">Nama</label>
                                                <input type="text" name="name" value="<?php echo htmlspecialchars($stay['name']); ?>"
                                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                                            </div>
                                            <div>
                                                <label class="block text-gray-700 text-sm font-semibold mb-1">Tipe</label>
                                                <select name="type" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                                                    <option value="hotel" <?php echo $stay['type'] == 'hotel' ? 'selected' : ''; ?>>Hotel</option>
                                                    <option value="resort" <?php echo $stay['type'] == 'resort' ? 'selected' : ''; ?>>Resort</option>
                                                    <option value="homestay" <?php echo $stay['type'] == 'homestay' ? 'selected' : ''; ?>>Homestay</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                            <div>
                                                <label class="block text-gray-700 text-sm font-semibold mb-1">Harga/Malam</label>
                                                <input type="number" name="price_per_night" value="<?php echo $stay['price_per_night']; ?>"
                                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                                            </div>
                                            <div class="flex items-center">
                                                <input type="checkbox" name="available" id="available_<?php echo $stay['id']; ?>"
                                                    <?php echo $stay['available'] ? 'checked' : ''; ?>
                                                    class="mr-2">
                                                <label for="available_<?php echo $stay['id']; ?>" class="text-sm text-gray-700">Tersedia</label>
                                            </div>
                                        </div>

                                        <div>
                                            <label class="block text-gray-700 text-sm font-semibold mb-1">Lokasi</label>
                                            <input type="text" name="location" value="<?php echo htmlspecialchars($stay['location']); ?>"
                                                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                                        </div>

                                        <!-- Current Image -->
                                        <?php if ($stay['image']): ?>
                                            <div>
                                                <label class="block text-gray-700 text-sm font-semibold mb-1">Gambar Saat Ini</label>
                                                <img src="../assets/images/stay/<?php echo $stay['image']; ?>" 
                                                     alt="<?php echo htmlspecialchars($stay['name']); ?>"
                                                     class="h-20 object-cover rounded-lg border">
                                            </div>
                                        <?php endif; ?>

                                        <div>
                                            <label class="block text-gray-700 text-sm font-semibold mb-1">Ganti Gambar (Optional)</label>
                                            <input type="file" name="image" accept="image/*"
                                                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                                        </div>

                                        <div>
                                            <label class="block text-gray-700 text-sm font-semibold mb-1">Deskripsi</label>
                                            <textarea name="description" rows="2"
                                                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm"><?php echo htmlspecialchars($stay['description']); ?></textarea>
                                        </div>

                                        <div class="flex justify-between pt-2">
                                            <button type="submit"
                                                class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm transition duration-300">
                                                <i class="fas fa-save mr-1"></i>Update
                                            </button>
                                            <a href="?delete=<?php echo $stay['id']; ?>"
                                                onclick="return confirm('Hapus penginapan ini?')"
                                                class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm transition duration-300">
                                                <i class="fas fa-trash mr-1"></i>Hapus
                                            </a>
                                        </div>
                                    </form>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-8">
                            <i class="fas fa-hotel text-gray-400 text-4xl mb-3"></i>
                            <p class="text-gray-500">Belum ada penginapan</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>

    <script>
        // Image preview functionality
        document.getElementById('image').addEventListener('change', function(e) {
            const file = e.target.files[0];
            const preview = document.getElementById('preview');
            const previewContainer = document.getElementById('imagePreview');
            
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    previewContainer.classList.remove('hidden');
                }
                reader.readAsDataURL(file);
            } else {
                previewContainer.classList.add('hidden');
            }
        });
    </script>
</body>
</html>