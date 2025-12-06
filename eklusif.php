<?php
// =================================================================================
// 1. KODE PHP: KONEKSI DATABASE & AMBIL DATA PRODUK EKSKLUSIF
// =================================================================================

// MENGGABUNGKAN FILE KONEKSI DATABASE DAN MEMULAI SESSION
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once 'db_connect.php'; 

// --- FUNGSI DETEKSI LOKALISASI SEDERHANA ---
function detect_language() {
    return 'id'; 
}

$lang = detect_language();

// --- TEXT LOKALISASI ---\
$text = [
    'id' => [
        'title' => 'Koleksi Eksklusif | ZOY PARFUM',
        'logo' => 'ZOY PARFUM', 
        'nav_col' => 'Koleksi',
        'nav_exc' => 'Eksklusif',
        'nav_con' => 'Kontak',
        'header_h1' => 'KOLEKSI EKSKLUSIF',
        'header_p' => 'Parfum edisi terbatas dan paling mewah dari ZOY.',
        'button_buy' => 'Pesan Sekarang',
        'button_bought' => 'Ditambahkan!',
        'empty_msg' => 'Maaf, belum ada produk eksklusif yang tersedia saat ini.'
    ],
    // ... Tambahkan 'en' jika diperlukan
];

// --- LOGIKA PENGAMBILAN DATA DARI DB ---
try {
    $pdo = get_pdo();

    // Mengambil semua produk dengan kategori 'Eksklusif'
    // PASTIKAN ada kolom 'category' di tabel products dengan nilai 'Eksklusif'
    $stmt = $pdo->prepare("SELECT id, name, description_{$lang} as description, price, image_url, notes, gender, category 
                           FROM products 
                           WHERE category = 'Eksklusif' 
                           ORDER BY id DESC"); // Urutkan berdasarkan ID terbaru
    $stmt->execute();
    $parfum_data = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Error mengambil data produk eksklusif: " . $e->getMessage());
}

?>

<!DOCTYPE html>
<html lang="<?= $lang ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $text[$lang]['title'] ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;600&family=Montserrat:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        /* --- VARIABLE COLORS --- */
        :root {
            --color-text: #EAEAEA;
            --color-background: #1A1A1A;
            --color-accent: #B8860B; 
            --color-cream: #FFDEAD;
            --color-subtle-border: #333333;
            --color-sidebar-bg: #222222;
            --color-card-bg: #222222;
            --color-contrast-text: #1A1A1A; 
        }
        
        .light-theme {
            --color-text: #1A1A1A;
            --color-background: #F4F4F4;
            --color-accent: #C5982B; 
            --color-cream: #AA8847;
            --color-subtle-border: #CCCCCC;
            --color-sidebar-bg: #FFFFFF;
            --color-card-bg: #FFFFFF;
            --color-contrast-text: #F4F4F4;
        }

        /* --- GLOBAL STYLES --- */
        body {
            font-family: 'Montserrat', sans-serif;
            background-color: var(--color-background);
            color: var(--color-text);
            margin: 0; padding: 0;
            transition: background-color 0.5s, color 0.5s;
        }
        
        a {
            color: var(--color-text);
            text-decoration: none;
            transition: color 0.3s;
        }
        
        a:hover {
            color: var(--color-accent);
        }
        
        .hidden { display: none; }
        .rotating { animation: spin 0.5s linear; }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }

        /* --- HEADER & NAVIGATION --- */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 40px;
            position: sticky; 
            top: 0;
            width: 100%;
            box-sizing: border-box;
            z-index: 1000;
            background-color: rgba(26, 26, 26, 0.95); 
            backdrop-filter: blur(5px);
            border-bottom: 1px solid var(--color-subtle-border);
        }

        .light-theme .header {
             background-color: rgba(255, 255, 255, 0.95);
        }

        .logo h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.2em;
            font-weight: 600;
            color: var(--color-accent);
            margin: 0;
        }

        .nav-links a {
            margin: 0 15px;
            font-weight: 400;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 0.9em;
        }
        
        /* Penanda Halaman Aktif */
        .nav-links a[href="eklusif.php"] {
            color: var(--color-accent);
            font-weight: 600;
            border-bottom: 2px solid var(--color-accent);
            padding-bottom: 2px;
        }

        .nav-icons {
            display: flex;
            align-items: center;
        }
        
        .nav-icons button, .nav-icons a {
            background: none; border: none; color: var(--color-text);
            font-size: 1.2em; cursor: pointer; margin-left: 15px;
            padding: 5px; transition: color 0.3s;
        }
        
        .nav-icons button:hover, .nav-icons a:hover {
            color: var(--color-accent);
        }

        /* --- MAIN LAYOUT & HEADER EKSKLUSIF --- */
        .page-header {
            padding: 100px 40px 50px;
            background-color: var(--color-sidebar-bg);
            text-align: center;
            border-bottom: 1px solid var(--color-subtle-border);
        }
        .page-header h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 3.5em;
            font-weight: 600;
            color: var(--color-accent);
            margin-bottom: 10px;
        }
        .page-header p {
            font-size: 1.1em;
            opacity: 0.8;
        }
        
        /* --- PRODUCT GRID (Sama dengan koleksi.php) --- */
        .main-content {
            max-width: 1400px;
            margin: 0 auto;
            padding: 40px;
        }
        .parfum-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            justify-content: center;
        }

        .parfum-card {
            background-color: var(--color-card-bg);
            border: 1px solid var(--color-subtle-border);
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s, background-color 0.5s;
            overflow: hidden;
        }
        
        .parfum-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }

        .img-wrapper {
            height: 250px;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            background-color: #333; 
        }
        .parfum-card img {
            max-width: 90%;
            max-height: 90%;
            object-fit: contain;
            transition: transform 0.5s ease-in-out;
        }
        .parfum-card:hover img {
            transform: scale(1.08);
        }
        
        .card-content {
            padding: 25px 20px 35px 20px;
        }

        .parfum-card h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.5em;
            font-weight: 600;
            margin-top: 0;
            margin-bottom: 5px;
            height: 3.0em; 
            overflow: hidden;
        }
        
        .parfum-card p.deskripsi {
            font-size: 0.9em;
            opacity: 0.7;
            height: 2.8em;
            overflow: hidden;
            margin-bottom: 10px;
        }
        
        .parfum-info {
            font-size: 0.8em;
            opacity: 0.9;
            margin-bottom: 10px;
        }

        .parfum-card p.harga {
            font-size: 1.3em;
            font-weight: 600;
            color: var(--color-accent);
            margin-bottom: 20px;
            display: block;
        }
        
        .add-to-cart {
            padding: 10px 20px;
            background-color: transparent;
            color: var(--color-cream);
            border: 1px solid var(--color-cream);
            border-radius: 4px;
            cursor: pointer;
            font-weight: 600;
            transition: background-color 0.3s, color 0.3s, border-color 0.3s;
        }

        .add-to-cart:hover {
            background-color: var(--color-accent);
            border-color: var(--color-accent);
            color: var(--color-contrast-text);
        }
        
        /* --- FOOTER --- */
        .footer {
            text-align: center;
            padding: 40px 20px;
            border-top: 1px solid var(--color-subtle-border);
            opacity: 0.7;
            font-size: 0.9em;
            margin-top: 40px;
        }
        
        /* --- MODAL LOGIN CSS --- */
        .modal-overlay {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background-color: rgba(0, 0, 0, 0.7);
            display: flex; justify-content: center; align-items: center;
            z-index: 2000;
        }
        .modal-overlay.hidden { display: none; }

        .modal-content {
            background-color: var(--color-sidebar-bg);
            color: var(--color-text);
            padding: 30px; border-radius: 8px;
            width: 350px; max-width: 90%;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
            position: relative;
        }

        .modal-content h3 {
            font-family: 'Cormorant Garamond', serif; font-size: 1.8em;
            margin-top: 0; margin-bottom: 20px; text-align: center;
            color: var(--color-accent);
        }

        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-size: 0.9em; opacity: 0.8; }
        .form-group input {
            width: 100%; padding: 10px; border: 1px solid var(--color-subtle-border);
            border-radius: 4px; background-color: var(--color-card-bg);
            color: var(--color-text); box-sizing: border-box;
        }

        .btn-login {
            width: 100%; padding: 12px; margin-top: 15px;
            background-color: var(--color-accent); color: var(--color-contrast-text);
            border: none; border-radius: 4px; cursor: pointer;
            font-weight: 600; text-transform: uppercase;
            transition: background-color 0.3s;
        }
        .btn-login:hover { background-color: var(--color-cream); color: var(--color-contrast-text); }

        .btn-close {
            margin-top: 10px; background: none; border: none;
            color: var(--color-text); opacity: 0.6; cursor: pointer;
            font-size: 0.9em; display: block; width: 100%; text-align: center;
        }
        .error-message {
            background-color: #581616; color: #ffcccc;
            padding: 10px; border-radius: 4px; margin-bottom: 15px;
            text-align: center; font-size: 0.9em;
        }
    </style>
</head>
<body class="dark-theme"> 

    <header class="header">
        <div class="logo">
            <a href="index.php"><h1><?= $text[$lang]['logo'] ?></h1></a>
        </div>
        <nav class="nav-links">
            <a href="koleksi.php"><?= $text[$lang]['nav_col'] ?></a>
            <a href="eklusif.php"><?= $text[$lang]['nav_exc'] ?></a>
            <a href="kontak.php"><?= $text[$lang]['nav_con'] ?></a>
        </nav>
        <div class="nav-icons">
            <button id="theme-toggle" aria-label="Toggle Theme">
                <span class="icon-moon">🌙</span>
                <span class="icon-sun hidden">☀️</span>
            </button>
            
            <a href="cart.php" aria-label="Keranjang Belanja">
                <span style="font-size: 1.2em;">🛒</span>
            </a>

            <?php if (isset($_SESSION['is_admin']) && $_SESSION['is_admin']): ?>
                <a href="admin_dashboard.php" aria-label="Admin Dashboard" title="Dashboard Admin">
                    <span style="font-size: 1.2em; color: var(--color-accent);">👑</span>
                </a>
                <a href="logout.php" aria-label="Logout" title="Logout">
                    <span style="font-size: 1.2em;">🚪</span>
                </a>
            <?php else: ?>
                <button id="show-login-modal" aria-label="Login/Profil Admin" title="Login Admin">
                    <span style="font-size: 1.2em;">👤</span>
                </button>
            <?php endif; ?>
        </div>
    </header>

    <main>
        <section class="page-header">
            <h1><?= $text[$lang]['header_h1'] ?></h1>
            <p><?= $text[$lang]['header_p'] ?></p>
        </section>

        <section class="main-content">
            <div class="parfum-grid">
                <?php if (empty($parfum_data)): ?>
                    <p style="grid-column: 1 / -1; text-align: center; opacity: 0.7; padding: 50px 0;"><?= $text[$lang]['empty_msg'] ?></p>
                <?php endif; ?>
                
                <?php foreach ($parfum_data as $parfum): ?>
                <div class="parfum-card">
                    <div class="img-wrapper">
                        <img src="<?= htmlspecialchars($parfum['image_url']) ?>" alt="<?= htmlspecialchars($parfum['name']) ?>">
                    </div>
                    <div class="card-content">
                        <h2><?= htmlspecialchars($parfum['name']) ?></h2>
                        <p class="deskripsi"><?= htmlspecialchars($parfum['description']) ?></p>
                        <div class="parfum-info">
                            Aroma: **<?= htmlspecialchars($parfum['notes']) ?>** | Gender: **<?= htmlspecialchars($parfum['gender']) ?>**
                        </div>
                        <p class="harga">Rp<?= number_format($parfum['price'], 0, ',', '.') ?></p>
                        <button class="add-to-cart" data-product-id="<?= htmlspecialchars($parfum['name']) ?>">
                            <?= $text[$lang]['button_buy'] ?>
                        </button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>
    </main>

    <footer class="footer">
        &copy; 2024 ZOY PARFUM. All rights reserved. | <a href="kontak.php">Hubungi Kami</a>
    </footer>
    
    <div id="login-modal" class="modal-overlay hidden">
        <div class="modal-content">
            <h3>Login Admin</h3>
            
            <?php 
            if (isset($_SESSION['login_error'])) {
                echo '<p class="error-message">' . $_SESSION['login_error'] . '</p>';
                unset($_SESSION['login_error']);
            }
            ?>
            
            <form action="login_handler.php" method="POST">
                <div class="form-group">
                    <label for="username">Username:</label>
                    <input type="text" id="username" name="username" required>
                </div>
                <div class="form-group">
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <button type="submit" class="btn-login">Login</button>
            </form>
            <button id="close-modal" class="btn-close">Tutup</button>
        </div>
    </div>


    <script>
    document.addEventListener('DOMContentLoaded', () => {
        // ... (Kode FUNGSI TEMA yang ada sebelumnya) ...
        const body = document.body;
        const themeToggle = document.getElementById('theme-toggle');
        const iconMoon = document.querySelector('.icon-moon');
        const iconSun = document.querySelector('.icon-sun');
        
        // Ganti ID modal login (jika ada) ke 'login-modal'
        const loginModal = document.getElementById('login-modal'); 
        const showLoginBtn = document.getElementById('show-login-modal');
        const closeModalBtn = document.getElementById('close-modal');

        // PERBAIKAN PENTING: Menggunakan selector .add-to-cart (class tombol PHP)
        const cartButtons = document.querySelectorAll('.add-to-cart'); 

        // --- FUNGSI TEMA & IKON --- (Tidak Berubah)
        function updateIcons(isLight) {
            if (isLight) { iconMoon.classList.add('hidden'); iconSun.classList.remove('hidden'); } 
            else { iconMoon.classList.remove('hidden'); iconSun.classList.add('hidden'); }
        }
        function toggleTheme() {
            themeToggle.classList.add('rotating');
            setTimeout(() => { themeToggle.classList.remove('rotating'); }, 500);

            body.classList.toggle('light-theme');
            const isLight = body.classList.contains('light-theme');
            updateIcons(isLight);
            localStorage.setItem('theme', isLight ? 'light' : 'dark');
            // Tambahkan logika perubahan warna banner jika diperlukan
        }

        const savedTheme = localStorage.getItem('theme');
        if (savedTheme === 'light') { 
            body.classList.add('light-theme'); 
            updateIcons(true); 
        } else { 
            body.classList.remove('light-theme'); 
            updateIcons(false); 
        }

        themeToggle.addEventListener('click', toggleTheme);
        
        // --- FUNGSI MODAL LOGIN --- (Diperbaiki agar sesuai ID)
        if (showLoginBtn) {
            showLoginBtn.addEventListener('click', () => {
                loginModal.classList.remove('hidden');
            });
        }
        
        if (closeModalBtn) {
             closeModalBtn.addEventListener('click', () => {
                 loginModal.classList.add('hidden');
             });
        }
        
        if (loginModal) {
            loginModal.addEventListener('click', (e) => {
                if (e.target === loginModal) {
                    loginModal.classList.add('hidden');
                }
            });

            // Cek apakah ada pesan error dari PHP 
            const errorMessage = document.querySelector('.error-message');
            if (errorMessage) {
                loginModal.classList.remove('hidden');
            }
        }

        // --- FUNGSI KERANJANG (AJAX & UX Feedback) ---
        const textBuy = "<?= $text[$lang]['button_buy'] ?>"; 
        const textBought = "<?= $text[$lang]['button_bought'] ?>"; 

        cartButtons.forEach(button => {
            button.addEventListener('click', (e) => {
                e.preventDefault(); 

                const productId = button.getAttribute('data-product-id');

                // 1. Lakukan AJAX Request ke add_to_cart.php
                fetch('add_to_cart.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    // Kirim Nama Produk (string) sebagai ID ke PHP
                    body: `product_id=${encodeURIComponent(productId)}`
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Gagal menambahkan produk. Status: ' + response.status);
                    }
                    return response.json();
                })
                .then(data => {
                    // 2. Feedback visual instan (Hanya jika AJAX berhasil)
                    if (data.success) {
                        button.textContent = textBought;
                        button.style.backgroundColor = 'var(--color-accent)';
                        button.style.borderColor = 'var(--color-accent)';
                        button.style.color = 'var(--color-contrast-text)';

                        // Kembalikan tombol ke kondisi awal setelah 1 detik
                        setTimeout(() => {
                            button.textContent = textBuy;
                            button.style.backgroundColor = 'transparent';
                            button.style.borderColor = 'var(--color-cream)';
                            button.style.color = 'var(--color-cream)';
                        }, 1000);

                    } else {
                         console.error('AJAX Error:', data.message);
                         alert('Gagal menambahkan ke keranjang: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error saat fetch keranjang:', error);
                    alert('Terjadi kesalahan koneksi atau server saat mencoba menambah ke keranjang.');
                });
            });
        });
    });
</script>
</body>
</html>