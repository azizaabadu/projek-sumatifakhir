<?php
    session_start();
    require_once '../includes/config.php';

    // Cek apakah admin sudah login
    if (!isset($_SESSION['admin_id'])) {
        header('Location: ../login.php');
        exit();
    }

    // Pesan error/success
    $error = '';
    $success = $_SESSION['success'] ?? '';
    unset($_SESSION['success']);

    // ==========================
    // HAPUS GALLERY ITEM
    // ==========================
    if (isset($_GET['delete_gallery'])) {
        $id = $_GET['delete_gallery'];

        try {
            // Ambil data gallery dari database
            $stmt = $pdo->prepare("SELECT image FROM gallery_items WHERE id = ?");
            $stmt->execute([$id]);
            $gallery_item = $stmt->fetch();

            if (!$gallery_item) {
                $_SESSION['success'] = "Gallery item dengan ID $id tidak ditemukan.";
            } else {
                $image_path = '../assets/images/' . $gallery_item['image'];

                // Hapus file gambar jika ada
                if (file_exists($image_path)) {
                    if (!unlink($image_path)) {
                        $_SESSION['success'] = "Record dihapus, tapi file gambar tidak bisa dihapus. Periksa permission folder.";
                    }
                }

                // Hapus record dari database
                $stmt = $pdo->prepare("DELETE FROM gallery_items WHERE id = ?");
                $stmt->execute([$id]);

                if (!isset($_SESSION['success'])) {
                    $_SESSION['success'] = "Gallery item berhasil dihapus!";
                }
            }
        } catch (PDOException $e) {
            $_SESSION['success'] = "Terjadi kesalahan database: " . $e->getMessage();
        }

        // Redirect supaya list gallery ter-update
        header("Location: manage-gallery.php");
        exit();
    }

    // ==========================
    // TAMBAH GALLERY ITEM
    // ==========================
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        // Tambah gallery
        if (isset($_POST['add_gallery'])) {
            $title = trim($_POST['title']);
            $description = trim($_POST['description']);
            $category = $_POST['category'];
            
            $image_name = '';
            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $image = $_FILES['image'];
                $image_name = time() . '_' . basename($image['name']);
                $target_path = '../assets/images/' . $image_name;

                $allowed_types = ['jpg','jpeg','png','webp','gif'];
                $ext = strtolower(pathinfo($image_name, PATHINFO_EXTENSION));

                if (!in_array($ext, $allowed_types)) {
                    $error = "Format file tidak didukung.";
                } elseif ($image['size'] > 5*1024*1024) {
                    $error = "Ukuran file terlalu besar.";
                } elseif (!move_uploaded_file($image['tmp_name'], $target_path)) {
                    $error = "Gagal upload gambar.";
                }
            } else {
                $error = "Silakan pilih gambar untuk diupload.";
            }

            if (!$error) {
                $stmt = $pdo->prepare("INSERT INTO gallery_items (title, description, image, category, status, created_at) VALUES (?, ?, ?, ?, 'active', NOW())");
                if ($stmt->execute([$title,$description,$image_name,$category])) {
                    $success = "Gallery item berhasil ditambahkan!";
                } else {
                    $error = "Gagal menambahkan gallery item.";
                }
            }
        }

        // Update status gallery
        if (isset($_POST['update_status'])) {
            $id = $_POST['id'];
            $status = $_POST['status'];
            $stmt = $pdo->prepare("UPDATE gallery_items SET status=? WHERE id=?");
            if ($stmt->execute([$status,$id])) {
                $success = "Status gallery item berhasil diupdate!";
            } else {
                $error = "Gagal mengupdate status.";
            }
        }
    }

    // ==========================
    // Ambil semua gallery items
    // ==========================
    $gallery_items = $pdo->query("SELECT * FROM gallery_items ORDER BY created_at DESC")->fetchAll();

    // ==========================
    // Statistik
    // ==========================
    $total_gallery = $pdo->query("SELECT COUNT(*) FROM gallery_items")->fetchColumn();
    $active_gallery = $pdo->query("SELECT COUNT(*) FROM gallery_items WHERE status='active'")->fetchColumn();
    $inactive_gallery = $pdo->query("SELECT COUNT(*) FROM gallery_items WHERE status='inactive'")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Gallery - Admin</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
    <body class="bg-gray-50 flex h-screen">
    <?php include 'sidebar.php'; ?>

        <div class="flex-1 flex flex-col overflow-hidden">
            <header class="bg-white shadow-sm border-b border-gray-200 px-6 py-4">
                <div class="flex justify-between items-center">
                    <div>
                    <h1 class="text-2xl font-bold text-gray-800">Manage Gallery</h1>
                    <p class="text-gray-600">Kelola foto dan gambar</p>
                    </div>
                    <div><span class="text-sm text-gray-500"><?php echo date('l, d F Y'); ?></span></div>
                </div>
            </header>

            <main class="flex-1 overflow-y-auto p-6 bg-gray-50">
                <?php if ($error): ?>
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6"><?php echo $error;?></div>
                <?php endif; ?>
                <?php if ($success): ?>
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6"><?php echo $success;?></div>
                <?php endif; ?>

                <!-- Statistik -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                    <div class="bg-white rounded-2xl shadow-sm p-6"><div class="flex items-center"><div class="p-3 bg-blue-100 rounded-lg mr-4"><i class="fas fa-images text-blue-600 text-xl"></i></div><div><h3 class="text-sm font-semibold text-gray-600">Total Gallery</h3><p class="text-2xl font-bold text-gray-800"><?php echo $total_gallery;?></p></div></div></div>
                    <div class="bg-white rounded-2xl shadow-sm p-6"><div class="flex items-center"><div class="p-3 bg-green-100 rounded-lg mr-4"><i class="fas fa-check-circle text-green-600 text-xl"></i></div><div><h3 class="text-sm font-semibold text-gray-600">Active</h3><p class="text-2xl font-bold text-gray-800"><?php echo $active_gallery;?></p></div></div></div>
                    <div class="bg-white rounded-2xl shadow-sm p-6"><div class="flex items-center"><div class="p-3 bg-red-100 rounded-lg mr-4"><i class="fas fa-pause-circle text-red-600 text-xl"></i></div><div><h3 class="text-sm font-semibold text-gray-600">Inactive</h3><p class="text-2xl font-bold text-gray-800"><?php echo $inactive_gallery;?></p></div></div></div>
                </div>

                <!-- Form Upload Gallery -->
                <div class="bg-white rounded-2xl shadow-sm p-6 mb-8">
                    <h2 class="text-xl font-bold text-gray-800 mb-6 flex items-center"><i class="fas fa-plus-circle text-blue-600 mr-2"></i>Upload Gallery Baru</h2>
                        <form method="POST" enctype="multipart/form-data" class="space-y-4">
                            <input type="hidden" name="add_gallery" value="1">
                            <div><label class="block text-gray-700 text-sm font-semibold mb-2">Judul Foto</label><input type="text" name="title" required class="w-full px-4 py-3 border rounded-lg" placeholder="Judul"></div>
                            <div><label class="block text-gray-700 text-sm font-semibold mb-2">Deskripsi</label><textarea name="description" rows="3" class="w-full px-4 py-3 border rounded-lg" placeholder="Deskripsi"></textarea></div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div><label class="block text-gray-700 text-sm font-semibold mb-2">Kategori</label>
                                    <select name="category" required class="w-full px-4 py-3 border rounded-lg">
                                        <option value="">Pilih Kategori</option>
                                        <option value="Landscape">Landscape</option>
                                        <option value="Beach">Beach</option>
                                        <option value="Culture">Culture</option>
                                        <option value="Adventure">Adventure</option>
                                        <option value="Wildlife">Wildlife</option>
                                        <option value="Food">Food</option>
                                        <option value="People">People</option>
                                    </select>
                                </div>
                            <div><label class="block text-gray-700 text-sm font-semibold mb-2">Upload Foto</label>
                            <input type="file" name="image" accept="image/*" required class="w-full px-4 py-3 border rounded-lg"></div>
                            </div>
                            <div><button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white py-3 px-6 rounded-lg"><i class="fas fa-upload mr-2"></i>Upload</button></div>
                        </form>
                </div>

                <!-- List Gallery -->
                <div class="bg-white rounded-2xl shadow-sm p-6">
                    <div class="flex justify-between items-center mb-6"><h2 class="text-xl font-bold text-gray-800 flex items-center"><i class="fas fa-list text-blue-600 mr-2"></i>Daftar Gallery (<?php echo $total_gallery;?>)</h2></div>
                    <?php if(empty($gallery_items)): ?>
                    <div class="text-center py-12"><i class="fas fa-images text-gray-300 text-6xl mb-4"></i><p class="text-gray-500">Belum ada foto di gallery</p></div>
                    <?php else: ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <?php foreach($gallery_items as $item): ?>
                        <div class="bg-gray-50 rounded-xl border border-gray-200 overflow-hidden hover:shadow-lg">
                            <div class="aspect-w-16 aspect-h-12 bg-gray-200"><img src="../assets/images/<?php echo $item['image'];?>" alt="<?php echo htmlspecialchars($item['title']);?>" class="w-full h-48 object-cover"></div>
                            <div class="p-4">
                                <h3 class="font-semibold text-gray-800 mb-2 truncate"><?php echo htmlspecialchars($item['title']);?></h3>
                                <?php if($item['description']): ?><p class="text-sm text-gray-600 mb-3 line-clamp-2"><?php echo htmlspecialchars($item['description']);?></p><?php endif;?>
                                <div class="flex justify-between items-center mb-3"><span class="px-2 py-1 text-xs font-semibold bg-blue-100 text-blue-800 rounded-full"><?php echo $item['category'];?></span>
                                <span class="px-2 py-1 text-xs font-semibold <?php echo $item['status']=='active'?'bg-green-100 text-green-800':'bg-red-100 text-red-800';?> rounded-full"><?php echo ucfirst($item['status']);?></span></div>
                                <div class="text-xs text-gray-500 mb-3"><i class="fas fa-calendar mr-1"></i><?php echo date('d M Y', strtotime($item['created_at']));?></div>
                                <div class="flex space-x-2">
                                    <form method="POST" class="flex-1"><input type="hidden" name="id" value="<?php echo $item['id'];?>"><input type="hidden" name="update_status" value="1">
                                        <select name="status" onchange="this.form.submit()" class="w-full text-xs px-2 py-1 border rounded"><?php echo $item['status']=='active'?'<option value="active" selected>Active</option><option value="inactive">Inactive</option>':'<option value="active">Active</option><option value="inactive" selected>Inactive</option>';?></select>
                                    </form>
                                    <a href="edit-gallery.php?id=<?php echo $item['id'];?>" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm"><i class="fas fa-edit"></i></a>
                                    <a href="?delete_gallery=<?php echo $item['id'];?>" onclick="return confirm('Apakah yakin ingin menghapus?');" class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-sm"><i class="fas fa-trash"></i></a>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>

            </main>
        </div>

    <style>
    .line-clamp-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;}
    .aspect-w-16 { position: relative;}
    .aspect-w-16::before { content: ''; display: block; padding-top: 75%;}
    .aspect-w-16 > * { position: absolute; top:0; left:0; width:100%; height:100%;}
    </style>
    </body>
</html>
