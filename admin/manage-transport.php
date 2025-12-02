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
function uploadImage($file, $target_dir = "../assets/images/transport/") {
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

// Add new transport
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_transport'])) {
    $name = trim($_POST['name']);
    $type = $_POST['type'];
    $price_per_day = $_POST['price_per_day'];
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
        if (empty($name) || empty($price_per_day)) {
            $error = "Nama dan harga harus diisi!";
        } else {
            $stmt = $pdo->prepare("INSERT INTO transport (name, type, price_per_day, description, image) VALUES (?, ?, ?, ?, ?)");
            if ($stmt->execute([$name, $type, $price_per_day, $description, $image_filename])) {
                $success = "Transportasi berhasil ditambahkan!";
            } else {
                $error = "Gagal menambah transportasi!";
            }
        }
    }
}

// Update transport
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_transport'])) {
    $id = $_POST['id'];
    $name = trim($_POST['name']);
    $type = $_POST['type'];
    $price_per_day = $_POST['price_per_day'];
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
        $stmt = $pdo->prepare("UPDATE transport SET name = ?, type = ?, price_per_day = ?, description = ?, available = ? $image_update WHERE id = ?");
        $params = [$name, $type, $price_per_day, $description, $available, ...$image_params, $id];
        
        if ($stmt->execute($params)) {
            $success = "Transportasi berhasil diupdate!";
        } else {
            $error = "Gagal mengupdate transportasi!";
        }
    }
}

// Delete transport
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM transport WHERE id = ?");
    if ($stmt->execute([$id])) {
        $success = "Transportasi berhasil dihapus!";
    } else {
        $error = "Gagal menghapus transportasi!";
    }
}

// Get all transport
$transport_list = $pdo->query("SELECT * FROM transport ORDER BY name")->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Transportasi - Alor Tourism</title>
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
            <h1 class="text-2xl font-bold text-gray-800">Kelola Transportasi</h1>
            <p class="text-gray-600">Tambah dan kelola data transportasi</p>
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
                <!-- Add Transport Form -->
                <div class="bg-white rounded-2xl shadow-sm p-6">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6">Tambah Transportasi Baru</h2>
                    
                    <form method="POST" enctype="multipart/form-data" class="space-y-4">
                        <input type="hidden" name="add_transport" value="1">
                        
                        <div>
                            <label class="block text-gray-700 text-sm font-semibold mb-2" for="name">
                                Nama Transportasi
                            </label>
                            <input type="text" name="name" id="name" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all duration-300">
                        </div>

                        <div>
                            <label class="block text-gray-700 text-sm font-semibold mb-2" for="type">
                                Tipe
                            </label>
                            <select name="type" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all duration-300" required>
                                <option value="motor">Motor</option>
                                <option value="boat">Perahu</option>
                                <option value="car">Mobil</option>
                                <option value="kapal">Kapal</option>
                                <option value="Pesawat">Pesawat</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-gray-700 text-sm font-semibold mb-2" for="price_per_day">
                                Harga per Hari (Rp)
                            </label>
                            <input type="number" name="price_per_day" id="price_per_day" min="0" required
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
                            <i class="fas fa-plus mr-2"></i>Tambah Transportasi
                        </button>
                    </form>
                </div>

                <!-- Transport List -->
                <div class="bg-white rounded-2xl shadow-sm p-6">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6">Daftar Transportasi</h2>
                    
                    <?php if ($transport_list): ?>
                        <div class="space-y-4">
                            <?php foreach ($transport_list as $transport): ?>
                                <div class="border border-gray-200 rounded-lg p-4">
                                    <form method="POST" enctype="multipart/form-data" class="space-y-3">
                                        <input type="hidden" name="update_transport" value="1">
                                        <input type="hidden" name="id" value="<?php echo $transport['id']; ?>">
                                        
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                            <div>
                                                <label class="block text-gray-700 text-sm font-semibold mb-1">Nama</label>
                                                <input type="text" name="name" value="<?php echo htmlspecialchars($transport['name']); ?>"
                                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                                            </div>
                                            <div>
                                                <label class="block text-gray-700 text-sm font-semibold mb-1">Tipe</label>
                                                <select name="type" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                                                    <option value="motor" <?php echo $transport['type'] == 'motor' ? 'selected' : ''; ?>>Motor</option>
                                                    <option value="boat" <?php echo $transport['type'] == 'boat' ? 'selected' : ''; ?>>Boat</option>
                                                    <option value="car" <?php echo $transport['type'] == 'car' ? 'selected' : ''; ?>>Mobil</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                            <div>
                                                <label class="block text-gray-700 text-sm font-semibold mb-1">Harga/Hari</label>
                                                <input type="number" name="price_per_day" value="<?php echo $transport['price_per_day']; ?>"
                                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                                            </div>
                                            <div class="flex items-center">
                                                <input type="checkbox" name="available" id="available_<?php echo $transport['id']; ?>"
                                                    <?php echo $transport['available'] ? 'checked' : ''; ?>
                                                    class="mr-2">
                                                <label for="available_<?php echo $transport['id']; ?>" class="text-sm text-gray-700">Tersedia</label>
                                            </div>
                                        </div>

                                        <!-- Current Image -->
                                        <?php if ($transport['image']): ?>
                                            <div>
                                                <label class="block text-gray-700 text-sm font-semibold mb-1">Gambar Saat Ini</label>
                                                <img src="../assets/images/transport/<?php echo $transport['image']; ?>" 
                                                     alt="<?php echo htmlspecialchars($transport['name']); ?>"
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
                                                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm"><?php echo htmlspecialchars($transport['description']); ?></textarea>
                                        </div>

                                        <div class="flex justify-between pt-2">
                                            <button type="submit"
                                                class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm transition duration-300">
                                                <i class="fas fa-save mr-1"></i>Update
                                            </button>
                                            <a href="?delete=<?php echo $transport['id']; ?>"
                                                onclick="return confirm('Hapus transportasi ini?')"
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
                            <i class="fas fa-motorcycle text-gray-400 text-4xl mb-3"></i>
                            <p class="text-gray-500">Belum ada transportasi</p>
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