<?php
session_start();
require_once 'includes/config.php';

// Ambil semua foto gallery
try {
    $all_gallery = $pdo->query("SELECT * FROM gallery_items WHERE status = 'active' ORDER BY created_at DESC")->fetchAll();
} catch (PDOException $e) {
    $all_gallery = [];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gallery - Alor Island</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white">

<div class="max-w-7xl mx-auto px-4 py-10">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-3xl font-bold">Gallery Lengkap</h1>
        <a href="index.php" class="px-4 py-2 bg-sky-400 text-slate-900 rounded-lg hover:scale-[1.02] transition">← Kembali ke Home</a>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
        <?php if(!empty($all_gallery)):
            foreach($all_gallery as $g): ?>
            <div class="relative overflow-hidden rounded-xl group shadow-lg">
                <img src="assets/images/<?= htmlspecialchars($g['image']) ?>" alt="<?= htmlspecialchars($g['title']) ?>" class="w-full h-40 object-cover transition-transform duration-500 group-hover:scale-105">
                <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition flex items-end p-3">
                    <div>
                        <h4 class="text-sm font-semibold"><?= htmlspecialchars($g['title']) ?></h4>
                        <p class="text-xs text-slate-300"><?= htmlspecialchars($g['category']) ?></p>
                    </div>
                </div>
            </div>
        <?php endforeach; else: ?>
            <div class="col-span-full text-center py-10 text-slate-400">Gallery kosong.</div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
