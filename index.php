<?php
session_start();

// 1. SISIPKAN KONEKSI DATABASE
require_once 'includes/config.php'; // Pastikan ini menyediakan objek $pdo

// 2. AMBIL DATA DISCOVER DARI DATABASE
try {
    $discover_items = $pdo->query("SELECT * FROM discover_items WHERE status = 'active' ORDER BY featured DESC, created_at DESC LIMIT 6")->fetchAll();
} catch (PDOException $e) {
    $discover_items = []; // Jika gagal, array kosong
}

// 3. AMBIL DATA GALLERY DARI DATABASE
try {
    $gallery_items = $pdo->query("SELECT * FROM gallery_items WHERE status = 'active' ORDER BY created_at DESC LIMIT 8")->fetchAll();
} catch (PDOException $e) {
    $gallery_items = []; // Jika gagal, array kosong
}

// Check untuk logout message (kode lama Anda)
if (isset($_GET['message']) && $_GET['message'] == 'logout_success') {
    $logout_message = "Anda telah berhasil logout!";
}
?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Alor Island - Discover the Beauty of Alor</title>

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Optional: small custom styles for nice text-clamp and transition -->
    <style>
      /* multiline clamp for description cards */
      .line-clamp-3 {
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
      }
      /* subtle glass/blur card (used sparingly) */
      .glass {
        background: rgba(255,255,255,0.04);
        backdrop-filter: blur(6px);
      }
    </style>
</head>
<body class="bg-gradient-to-b from-sky-900 via-[#041b2d] to-[#021222] text-slate-100 antialiased">

    <!-- NAVBAR -->
    <header class="sticky top-0 z-40 bg-transparent">
        <div class="backdrop-blur-sm bg-black/30">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center gap-4">
                <a href="index.php" class="block">
                    <img src="assets/images/logo.png"
                        alt="Logo"
                        class="h-10 w-auto rounded-md object-cover shadow-md">
                </a>

                </div>

                <nav class="hidden md:flex items-center gap-6 text-sm">
                <a href="#home" class="hover:text-sky-300 transition">Home</a>
                <a href="#discover" class="hover:text-sky-300 transition">Discover</a>
                <a href="#gallery" class="hover:text-sky-300 transition">Gallery</a>
                <a href="#transport-stay" class="hover:text-sky-300 transition">Transport & Stay</a>
                <a href="#contact" class="hover:text-sky-300 transition">Contact</a>
                </nav>

                <div class="flex items-center gap-4">
                <!-- search -->
                <div class="relative hidden sm:flex">
                    <input id="searchInput" type="text" placeholder="Search..." class="w-44 sm:w-64 px-3 py-2 rounded-lg bg-slate-800 placeholder:text-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-sky-400 transition"/>
                    <button id="searchIcon" class="absolute right-1 top-1/2 -translate-y-1/2 px-2 py-1 text-slate-300">
                    <i class="fas fa-search"></i>
                    </button>
                </div>


            <div class="relative group">
            <!-- user icon -->
            <button class="text-white text-xl p-2 rounded-full hover:bg-white/10 transition">
                <i class="fa-solid fa-user"></i>
            </button>

            <!-- dropdown -->
                <div class="absolute right-0 mt-2 w-44 bg-slate-900 text-white rounded-lg shadow-lg border border-white/10 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200">

                    <?php if (isset($_SESSION['user_id'])): ?>

                        <a href="user/dashboard.php" class="flex items-center gap-2 px-4 py-2 hover:bg-white/10">
                            <i class="fas fa-user-circle"></i> My Account
                        </a>

                        <a href="logout.php" class="flex items-center gap-2 px-4 py-2 hover:bg-white/10">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>

                    <?php elseif (isset($_SESSION['admin_id'])): ?>
                    
                        <a href="admin/dashboard.php" class="flex items-center gap-2 px-4 py-2 hover:bg-white/10">
                            <i class="fas fa-tools"></i> Admin Panel
                        </a>

                        <a href="logout.php" class="flex items-center gap-2 px-4 py-2 hover:bg-white/10">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>

                    <?php else: ?>

                        <a href="login.php" class="flex items-center gap-2 px-4 py-2 hover:bg-white/10">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </a>

                        <a href="register.php" class="flex items-center gap-2 px-4 py-2 hover:bg-white/10">
                            <i class="fas fa-user-plus"></i> Register
                        </a>

                    <?php endif; ?>

                </div>
            </div>


                <!-- mobile menu button -->
                <div class="md:hidden">
                    <button id="mobileMenuBtn" class="p-2 rounded-md hover:bg-white/5">
                    <i class="fas fa-bars"></i>
                    </button>
                </div>
                </div>
            </div>
            </div>

            <!-- mobile menu (hidden) -->
            <div id="mobileMenu" class="md:hidden hidden px-4 pb-4">
            <nav class="flex flex-col gap-2">
                <a href="#home" class="block py-2 rounded-md hover:bg-white/5 px-3">Home</a>
                <a href="#discover" class="block py-2 rounded-md hover:bg-white/5 px-3">Discover</a>
                <a href="#gallery" class="block py-2 rounded-md hover:bg-white/5 px-3">Gallery</a>
                <a href="#transport-stay" class="block py-2 rounded-md hover:bg-white/5 px-3">Transport & Stay</a>
                <a href="#contact" class="block py-2 rounded-md hover:bg-white/5 px-3">Contact</a>
            </nav>
            </div>
        </div>
    </header>

    <!-- HERO -->
    <section id="home" class="relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center min-h-[70vh]">
        <div class="py-12">
            <h1 class="text-4xl sm:text-5xl font-extrabold leading-tight">
            Start Your Adventure in <span class="text-sky-300">Alor</span>
            </h1>
            <p class="mt-4 text-slate-200 max-w-xl">
            Explore hidden gems, meet warm-hearted locals, and dive into crystal-clear waters.
            Discover stunning divesites, traditional villages, and breathtaking viewpoints.
            </p>

            <div class="mt-6 flex gap-3">
            <a href="#discover" class="inline-flex items-center gap-2 px-5 py-3 bg-sky-400/95 text-slate-900 font-semibold rounded-lg shadow-lg hover:scale-[1.02] transition transform">
                Explore Discover
                <i class="fas fa-arrow-right text-sm"></i>
            </a>
            <a href="gallery.php" class="inline-flex items-center gap-2 px-5 py-3 border border-slate-600 rounded-lg hover:bg-white/5 transition">
                View Gallery
                <i class="fas fa-images text-sm"></i>
            </a>
            </div>

            <div class="mt-8 flex flex-wrap gap-3 text-xs text-slate-300">
            <span class="px-3 py-2 rounded-full bg-white/5">Diving Spots</span>
            <span class="px-3 py-2 rounded-full bg-white/5">Traditional Culture</span>
            <span class="px-3 py-2 rounded-full bg-white/5">Island Hopping</span>
            </div>
        </div>

        <!-- image collage -->
        <div class="relative grid grid-cols-2 grid-rows-3 gap-3">
            <?php
            // sample collage images (use existing assets if available)
            $collage = [
            'home1.avif', 'home2.avif',
            'home3.avif', 'home4.avif',
            'home5.avif', 'home6.jpg'
            ];
            $i = 0;
            foreach ($collage as $img): $i++; ?>
            <div class="overflow-hidden rounded-xl transform transition duration-700 <?php echo ($i%2==0)?'scale-[1.01]':''; ?> group">
                <div class="w-full h-40 sm:h-36 md:h-28 lg:h-24 xl:h-28 bg-cover bg-center rounded-xl shadow-md group-hover:scale-105 transition transform"
                    style="background-image: url('assets/images/<?= $img ?>');"></div>
            </div>
            <?php endforeach; ?>
        </div>
        </div>
    </div>
    </section>

    <!-- DISCOVER -->
    <section id="discover" class="py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-6">
        <h2 class="text-3xl font-bold">Discover Alor</h2>
        <a href="admin/manage-discover.php" class="text-sm text-slate-300/80 hover:text-sky-300 transition">Kelola Discover (admin)</a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php if (!empty($discover_items)): ?>
            <?php foreach ($discover_items as $d): ?>
            <article class="bg-gradient-to-b from-[#042939] to-[#021b24] rounded-2xl p-4 shadow-xl border border-slate-700 transform transition hover:-translate-y-1 hover:scale-[1.02]">
                <div class="relative rounded-lg overflow-hidden">
                <img src="assets/images/<?= htmlspecialchars($d['image']) ?>" alt="<?= htmlspecialchars($d['title']) ?>" class="w-full h-48 object-cover">
                <?php if (!empty($d['featured']) && $d['featured']): ?>
                    <span class="absolute left-3 top-3 bg-sky-400 text-slate-900 px-2 py-1 text-xs font-semibold rounded-md">Featured</span>
                <?php endif; ?>
                </div>

                <div class="mt-4">
                <h3 class="text-xl font-semibold"><?= htmlspecialchars($d['title']) ?></h3>
                <p class="mt-2 text-slate-300 text-sm line-clamp-3"><?= htmlspecialchars($d['description']) ?></p>

                <div class="mt-4 flex items-center justify-between">
                    <span class="text-xs px-2 py-1 bg-white/5 rounded-full text-sky-200"><?= htmlspecialchars($d['category']) ?></span>
                    <a href="discover-detail.php?id=<?= (int)$d['id'] ?>" class="text-sm inline-flex items-center gap-2 px-3 py-1 bg-white/5 rounded-lg hover:bg-sky-500/20 transition">
                    Read More <i class="fas fa-arrow-right text-xs"></i>
                    </a>
                </div>
                </div>
            </article>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-span-full text-center py-10 text-slate-400">Tidak ada data Discover aktif saat ini.</div>
        <?php endif; ?>
        </div>
    </div>
    </section>

    <!-- GALLERY -->
    <section id="gallery" class="py-14 bg-gradient-to-b from-transparent to-black/20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-3xl font-bold">Gallery</h2>
            <a href="gallery.php" class="inline-flex items-center gap-2 px-4 py-2 bg-white text-slate-900 rounded-lg shadow hover:scale-[1.02] transition">Lihat Gambar Lainnya →</a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-3 gap-4">
            <?php 
            $limited_gallery = array_slice($gallery_items, 0, 6); // ambil 6 foto saja
            if (!empty($limited_gallery)): 
                foreach ($limited_gallery as $g): ?>
                    <div class="relative overflow-hidden rounded-xl group shadow-lg">
                        <img src="assets/images/<?= htmlspecialchars($g['image']) ?>" alt="<?= htmlspecialchars($g['title']) ?>" class="w-full h-36 object-cover transition-transform duration-500 group-hover:scale-105">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition flex items-end p-3">
                            <div>
                                <h4 class="text-sm font-semibold"><?= htmlspecialchars($g['title']) ?></h4>
                                <p class="text-xs text-slate-300"><?= htmlspecialchars($g['category']) ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-span-full text-center py-8 text-slate-400">Gallery kosong.</div>
            <?php endif; ?>
        </div>
    </div>
    </section>


    <!-- TRANSPORT & STAY -->
    <section id="transport-stay" class="py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
        <div>
        <h2 class="text-3xl font-bold">Transport & Stay</h2>
        <p class="mt-3 text-slate-300 max-w-xl">Jelajahi Alor dengan nyaman: sewa motor, charter kapal, dan temukan penginapan lokal mulai dari homestay hingga resort.</p>

        <div class="mt-6 grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="p-4 rounded-xl glass border border-slate-700">
            <div class="text-3xl text-sky-300 mb-2"><i class="fas fa-motorcycle"></i></div>
            <h4 class="font-semibold">Motor Rental</h4>
            <p class="text-sm text-slate-300 mt-2">Sewa motor untuk menjelajah pulau dengan mudah.</p>
            </div>

            <div class="p-4 rounded-xl glass border border-slate-700">
            <div class="text-3xl text-sky-300 mb-2"><i class="fas fa-ship"></i></div>
            <h4 class="font-semibold">Boat Charter</h4>
            <p class="text-sm text-slate-300 mt-2">Charter kapal untuk island hopping dan diving.</p>
            </div>

            <div class="p-4 rounded-xl glass border border-slate-700">
            <div class="text-3xl text-sky-300 mb-2"><i class="fas fa-hotel"></i></div>
            <h4 class="font-semibold">Hotel & Homestay</h4>
            <p class="text-sm text-slate-300 mt-2">Pilihan penginapan nyaman sesuai budget.</p>
            </div>
        </div>

        <div class="mt-6">
            <a href="login.php" class="inline-flex items-center gap-2 px-5 py-3 bg-sky-400 rounded-lg font-semibold text-slate-900 shadow hover:scale-[1.02] transition">Join Now</a>
        </div>
        </div>

        <div class="rounded-xl overflow-hidden shadow-lg">
        <img src="assets/images/transport.jpeg" alt="Transport" class="w-full h-full object-cover">
        </div>
    </div>
    </section>

    <!-- CONTACT -->
    <section id="contact" class="py-14 bg-gradient-to-b from-transparent to-black/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-bold">Contact</h2>
        <p class="mt-2 text-slate-300 max-w-2xl">Hubungi kami untuk informasi lebih lanjut tentang Alor.</p>

        <div class="mt-6 grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div class="space-y-4">
            <div class="p-6 rounded-xl glass border border-slate-700">
            <h3 class="font-semibold">Alamat</h3>
            <p class="text-sm text-slate-300 mt-1">Kabupaten Alor, Nusa Tenggara Timur<br>Indonesia</p>
            </div>

            <div class="p-6 rounded-xl glass border border-slate-700">
            <h3 class="font-semibold">Telepon</h3>
            <p class="text-sm text-slate-300 mt-1">+62 812 3456 7890<br>+62 823 4567 8901</p>
            </div>

            <div class="p-6 rounded-xl glass border border-slate-700">
            <h3 class="font-semibold">Email</h3>
            <p class="text-sm text-slate-300 mt-1">info@alortourism.com<br>support@momisland.com</p>
            </div>
        </div>

        <div class="p-6 rounded-xl glass border border-slate-700">
            <form action="contact-submit.php" method="post" class="space-y-4">
            <div>
                <label class="block text-sm text-slate-200">Nama Lengkap</label>
                <input type="text" name="name" required class="w-full mt-2 px-3 py-2 rounded-md bg-slate-800 border border-slate-700 focus:outline-none focus:ring-2 focus:ring-sky-400"/>
            </div>

            <div>
                <label class="block text-sm text-slate-200">Email</label>
                <input type="email" name="email" required class="w-full mt-2 px-3 py-2 rounded-md bg-slate-800 border border-slate-700 focus:outline-none focus:ring-2 focus:ring-sky-400"/>
            </div>

            <div>
                <label class="block text-sm text-slate-200">Subjek</label>
                <input type="text" name="subject" required class="w-full mt-2 px-3 py-2 rounded-md bg-slate-800 border border-slate-700 focus:outline-none focus:ring-2 focus:ring-sky-400"/>
            </div>

            <div>
                <label class="block text-sm text-slate-200">Pesan Anda</label>
                <textarea name="message" rows="5" required class="w-full mt-2 px-3 py-2 rounded-md bg-slate-800 border border-slate-700 focus:outline-none focus:ring-2 focus:ring-sky-400"></textarea>
            </div>

            <div class="text-right">
                <button type="submit" class="px-5 py-2 bg-sky-400 text-slate-900 rounded-lg font-semibold hover:scale-[1.02] transition">Kirim Pesan</button>
            </div>
            </form>
        </div>
        </div>
    </div>
    </section>

    <!-- FOOTER -->
    <footer class="mt-16 border-t border-slate-700">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col md:flex-row items-center justify-between gap-4">
        <div class="flex items-center gap-3">
        <img src="assets/images/logo.png" alt="Logo" class="w-auto h-10 object-cover rounded-md">
        <div>
            <div class="font-semibold">Alor Island</div>
            <div class="text-xs text-slate-400">Discover the Beauty of Alor</div>
        </div>
        </div>

        <div class="text-sm text-slate-400">© <?= date('Y') ?> Alor Island. All rights reserved.</div>

        <div class="flex items-center gap-3">
        <a href="#" class="p-2 rounded-md hover:bg-white/5"><i class="fab fa-facebook-f"></i></a>
        <a href="#" class="p-2 rounded-md hover:bg-white/5"><i class="fab fa-instagram"></i></a>
        <a href="#" class="p-2 rounded-md hover:bg-white/5"><i class="fab fa-twitter"></i></a>
        <a href="#" class="p-2 rounded-md hover:bg-white/5"><i class="fab fa-youtube"></i></a>
        </div>
    </div>
    </footer>

<!-- small scripts -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script>
    // mobile menu toggle
    const mobileBtn = document.getElementById('mobileMenuBtn');
    const mobileMenu = document.getElementById('mobileMenu');
    mobileBtn?.addEventListener('click', () => {
        mobileMenu.classList.toggle('hidden');
    });

    // simple search (client-side filter for visible titles) - progressive enhancement
    const searchInput = document.getElementById('searchInput');
    searchInput?.addEventListener('input', (e) => {
        const q = e.target.value.toLowerCase().trim();
        // This example only filters discover cards by title (client-side)
        if (!q) {
        document.querySelectorAll('[data-discover-title]').forEach(el => el.closest('article').classList.remove('hidden'));
        return;
        }
        document.querySelectorAll('[data-discover-title]').forEach(el => {
        const title = el.dataset.discoverTitle.toLowerCase();
        if (title.includes(q)) el.closest('article').classList.remove('hidden');
        else el.closest('article').classList.add('hidden');
        });
    });

    // add data-discover-title attributes for search (degrade gracefully)
    document.querySelectorAll('article h3').forEach(h => {
        const title = h.innerText || h.textContent;
        h.setAttribute('data-discover-title', title);
    });
    </script>
</body>
</html>
