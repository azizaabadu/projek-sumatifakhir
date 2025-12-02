<?php
session_start();
require_once '../includes/config.php'; // Pastikan ini menyediakan objek $pdo

// Cek otorisasi Admin
if (!isset($_SESSION['admin_id'])) {
    header('Location: ../login.php');
    exit();
}

$error = '';
$success = '';
$item = null;
$item_id = $_GET['id'] ?? null;
$upload_dir = '../assets/images/'; // Sesuaikan dengan path upload di manage-discover.php

if (!$item_id) {
    header('Location: manage-discover.php');
    exit();
}

// 1. AMBIL DATA SAAT INI UNTUK DITAMPILKAN DI FORM
try {
    $stmt = $pdo->prepare("SELECT * FROM discover_items WHERE id = ?");
    $stmt->execute([$item_id]);
    $item = $stmt->fetch();

    if (!$item) {
        $_SESSION['error'] = "Data Discover tidak ditemukan!";
        header('Location: manage-discover.php');
        exit();
    }
} catch (PDOException $e) {
    $error = "Terjadi kesalahan database saat mengambil data.";
}

// 2. HANDLE SUBMISSION FORM UPDATE (POST)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $item) {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $category = $_POST['category'];
    $meta_tags = trim($_POST['meta_tags']);
    $status = $_POST['status'];
    $featured = isset($_POST['featured']) ? 1 : 0; // Kolom Featured
    $current_image = $item['image'];
    
    // Query dan parameter dasar (tanpa update gambar)
    $sql = "UPDATE discover_items SET title = ?, description = ?, category = ?, meta_tags = ?, featured = ?, status = ? WHERE id = ?";
    $params = [$title, $description, $category, $meta_tags, $featured, $status, $item_id];
    $image_updated = false;

    // Handle Image Upload (Jika ada gambar baru diupload)
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $image = $_FILES['image'];
        $image_name = uniqid('discover_', true) . '_' . basename($image['name']);
        $target_path = $upload_dir . $image_name;
        
        if (move_uploaded_file($image['tmp_name'], $target_path)) {
            // Hapus gambar lama
            if ($current_image && file_exists($upload_dir . $current_image)) {
                unlink($upload_dir . $current_image);
            }
            
            // Perbarui SQL dan parameter untuk menyertakan gambar baru
            $sql = "UPDATE discover_items SET title = ?, description = ?, category = ?, meta_tags = ?, featured = ?, status = ?, image = ? WHERE id = ?";
            $params = [$title, $description, $category, $meta_tags, $featured, $status, $image_name, $item_id];
            $image_updated = true;
            
        } else {
            $error = "Gagal upload gambar baru.";
        }
    }

    // Eksekusi Update
    if (empty($error)) {
        try {
            $stmt = $pdo->prepare($sql);
            if ($stmt->execute($params)) {
                $success = $image_updated ? "Discover item berhasil diperbarui, termasuk gambar!" : "Discover item berhasil diperbarui.";
                // Refresh data item setelah update berhasil
                $stmt = $pdo->prepare("SELECT * FROM discover_items WHERE id = ?");
                $stmt->execute([$item_id]);
                $item = $stmt->fetch(); // Update variabel $item untuk form
            } else {
                $error = "Gagal memperbarui data.";
            }
        } catch (PDOException $e) {
            $error = "Terjadi kesalahan database saat update: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Discover - Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 flex h-screen">
    <?php include 'sidebar.php'; ?>
    
    <div class="flex-1 flex flex-col overflow-hidden">
        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100 p-6">
            <h1 class="text-3xl font-semibold text-gray-800 mb-6">✏️ Edit Discover Item: <?php echo htmlspecialchars($item['title'] ?? 'N/A'); ?></h1>

            <?php if ($success): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert"><?php echo $success; ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <div class="bg-white rounded-2xl shadow-xl p-6">
                <form method="POST" enctype="multipart/form-data">
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-4">
                            <div>
                                <label for="title" class="block text-sm font-medium text-gray-700">Judul</label>
                                <input type="text" name="title" id="title" value="<?php echo htmlspecialchars($item['title'] ?? ''); ?>" required 
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-3 focus:border-indigo-500 focus:ring-indigo-500">
                            </div>

                            <div>
                                <label for="category" class="block text-sm font-medium text-gray-700">Kategori</label>
                                <input type="text" name="category" id="category" value="<?php echo htmlspecialchars($item['category'] ?? ''); ?>" required 
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-3 focus:border-indigo-500 focus:ring-indigo-500">
                            </div>

                            <div>
                                <label for="meta_tags" class="block text-sm font-medium text-gray-700">Meta Tags (Keywords)</label>
                                <input type="text" name="meta_tags" id="meta_tags" value="<?php echo htmlspecialchars($item['meta_tags'] ?? ''); ?>"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-3 focus:border-indigo-500 focus:ring-indigo-500">
                            </div>
                            
                            <div>
                                <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
                                <select name="status" id="status" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-3">
                                    <option value="active" <?php echo ($item['status'] ?? '') == 'active' ? 'selected' : ''; ?>>Aktif (Tampil)</option>
                                    <option value="inactive" <?php echo ($item['status'] ?? '') == 'inactive' ? 'selected' : ''; ?>>Non-Aktif</option>
                                </select>
                            </div>

                            <div class="flex items-center space-x-2">
                                <input type="checkbox" name="featured" id="featured" value="1" <?php echo ($item['featured'] ?? 0) == 1 ? 'checked' : ''; ?>
                                    class="h-4 w-4 text-indigo-600 border-gray-300 rounded">
                                <label for="featured" class="text-sm font-medium text-gray-700">Tampilkan di Bagian Featured</label>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <div>
                                <label for="description" class="block text-sm font-medium text-gray-700">Deskripsi</label>
                                <textarea name="description" id="description" rows="7" 
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-3 focus:border-indigo-500 focus:ring-indigo-500"><?php echo htmlspecialchars($item['description'] ?? ''); ?></textarea>
                            </div>

                            <div>
                                <label for="image" class="block text-sm font-medium text-gray-700">Ganti Gambar (Opsional)</label>
                                <p class="text-xs text-gray-500 mb-2">Gambar saat ini:</p>
                                <img src="<?php echo $upload_dir . htmlspecialchars($item['image'] ?? ''); ?>" alt="Gambar Saat Ini" class="w-32 h-24 object-cover rounded-lg mb-2 border border-gray-200">
                                <input type="file" name="image" id="image" accept=".jpg,.jpeg,.png,.webp"
                                    class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex justify-end mt-8">
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-6 rounded-lg transition duration-300 shadow-md">
                            <i class="fas fa-save mr-2"></i> Perbarui Discover
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>