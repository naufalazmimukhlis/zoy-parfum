<?php
// =================================================================================
// 1. KODE PHP: KONEKSI DATABASE, SESSION, & DATA
// =================================================================================

// Memulai session (Penting untuk fitur login)
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Menggabungkan file koneksi database
// Pastikan file ini mendefinisikan fungsi get_pdo() yang mengembalikan objek PDO
// ASUMSI: File ini ada dan berfungsi
// 🛠️ PENYESUAIAN STRUKTUR: folder config/
require_once 'config/db_connect.php'; 

// --- FUNGSI DETEKSI LOKALISASI SEDERHANA ---
function detect_language() {
    // Dipaksa 'id' untuk demo lokal
    return 'id'; 
}

$lang = detect_language();

// --- TEXT LOKALISASI (Teks Filter BARU sudah ditambahkan) --
$text = [
    'id' => [
        'title' => 'ZOY PARFUM | Parfum Mewah Eksklusif',
        'logo' => 'ZOY PARFUM',
        'nav_col' => 'Koleksi',
        'nav_exc' => 'Eksklusif',
        'nav_cont' => 'Kontak',
        'h1_banner' => 'Perjalanan Aroma Tak Terlupakan',
        'p_banner' => 'Temukan wewangian klasik yang mencerminkan jati diri Anda.',
        'btn_banner' => 'Lihat Koleksi',
        'h2_populer' => 'Paling Populer',
        'h2_terbaru' => 'Terbaru',
        'btn_beli' => 'Pesan Sekarang', // <-- Kunci ini harus sama dengan JS
        'btn_dibeli' => 'Ditambahkan!', // <-- Kunci ini harus sama dengan JS
        'price_start' => 'Mulai Dari',
        'populer_desc' => 'Wewangian yang dicintai oleh banyak orang.',
        'terbaru_desc' => 'Temukan aroma terbaru dari maestro parfum kami.',
        'filter_title' => 'Filter Koleksi', 
        'filter_aroma' => 'Aroma:', 
        'filter_gender' => 'Gender:', 
        'filter_all' => 'Semua', 
        'filter_apply' => 'Terapkan Filter', 
        'filter_clear' => 'Hapus Filter' 
    ],
    'en' => [
        'title' => 'ZOY PARFUM | Luxury Exclusive Perfume',
        'logo' => 'ZOY PARFUM',
        'nav_col' => 'Collection',
        'nav_exc' => 'Exclusive',
        'nav_cont' => 'Contact',
        'h1_banner' => 'An Unforgettable Scent Journey',
        'p_banner' => 'Discover classic fragrances that reflect your true self.',
        'btn_banner' => 'View Collection',
        'h2_populer' => 'Most Popular',
        'h2_terbaru' => 'New Arrivals',
        'btn_beli' => 'Order Now',
        'btn_dibeli' => 'Added!',
        'price_start' => 'Starting From',
        'populer_desc' => 'Fragrances loved by many.',
        'terbaru_desc' => 'Discover the newest scents from our perfume masters.',
        'filter_title' => 'Collection Filters', 
        'filter_aroma' => 'Scent/Notes:', 
        'filter_gender' => 'Gender:', 
        'filter_all' => 'All', 
        'filter_apply' => 'Apply Filter', 
        'filter_clear' => 'Clear Filter' 
    ]
];

// --- FUNGSI AMBIL DATA DARI DB & FILTER (LOGIKA FILTER BARU) ---
$populer_data = [];
$terbaru_data = [];
$all_notes = [];
$all_genders = [];

try {
    $pdo = get_pdo();

    // 1. Ambil opsi filter unik untuk Notes dan Gender
    $stmt_notes = $pdo->query("SELECT DISTINCT notes FROM products ORDER BY notes");
    $all_notes = $stmt_notes->fetchAll(PDO::FETCH_COLUMN);

    $stmt_gender = $pdo->query("SELECT DISTINCT gender FROM products ORDER BY gender");
    $all_genders = $stmt_gender->fetchAll(PDO::FETCH_COLUMN);
    
    // 2. Tangani parameter filter dari URL (GET)
    $filter_aroma = isset($_GET['aroma']) ? trim($_GET['aroma']) : '';
    $filter_gender = isset($_GET['gender']) ? trim($_GET['gender']) : '';
    
    $where_clauses = [];
    $bind_params = [];
    
    // Validasi dan tambahkan filter Aroma
    if (!empty($filter_aroma) && in_array($filter_aroma, $all_notes)) {
        $where_clauses[] = "notes = :aroma";
        $bind_params[':aroma'] = $filter_aroma;
    }
    
    // Validasi dan tambahkan filter Gender
    if (!empty($filter_gender) && in_array($filter_gender, $all_genders)) {
        $where_clauses[] = "gender = :gender";
        $bind_params[':gender'] = $filter_gender;
    }

    $where_sql = count($where_clauses) > 0 ? " WHERE " . implode(" AND ", $where_clauses) : "";
    
    // 3. Mengambil 4 produk teratas (atau yang paling populer) dengan filter
    $sql_populer = "SELECT id, name, description_{$lang} as description, price, image_url, notes, gender FROM products {$where_sql} LIMIT 4";
    $stmt_populer = $pdo->prepare($sql_populer);
    $stmt_populer->execute($bind_params);
    $populer_data = $stmt_populer->fetchAll(PDO::FETCH_ASSOC);

    // 4. Mengambil 4 produk terbaru (berdasarkan ID tertinggi) dengan filter
    $sql_terbaru = "SELECT id, name, description_{$lang} as description, price, image_url, notes, gender FROM products {$where_sql} ORDER BY id DESC LIMIT 4";
    $stmt_terbaru = $pdo->prepare($sql_terbaru);
    $stmt_terbaru->execute($bind_params);
    $terbaru_data = $stmt_terbaru->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    // Tampilkan error database jika terjadi
    // Dalam produksi, log error ini, jangan tampilkan ke user
    die("Error mengambil data produk: " . $e->getMessage());
}

// Fungsi helper untuk menentukan apakah sebuah filter aktif
function is_filter_active($key, $value) {
    return isset($_GET[$key]) && $_GET[$key] === $value;
}

?>

<!DOCTYPE html>
<html lang="<?= $lang ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $text[$lang]['title'] ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600&family=Montserrat:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        /* --- VARIABLE COLORS --- */
        :root {
            /* Warna Tema Gelap Default */
            --color-text: #EAEAEA;
            --color-background: #1A1A1A;
            --color-accent: #B8860B; /* Warna Emas */
            --color-cream: #FFDEAD;
            --color-subtle-border: #333333;
            --color-sidebar-bg: #222222;
            --color-card-bg: #222222;
            --color-contrast-text: #1A1A1A; /* Untuk teks di atas aksen */
        }
        
        .light-theme {
            /* Warna Tema Terang */
            --color-text: #1A1A1A;
            --color-background: #F4F4F4;
            --color-accent: #C5982B; /* Warna Emas yang lebih cerah */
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
            margin: 0;
            padding: 0;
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

        /* --- HEADER & NAVIGATION (Tidak Berubah) --- */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 40px;
            position: fixed;
            width: 100%;
            box-sizing: border-box;
            z-index: 1000;
            background-color: rgba(26, 26, 26, 0.8);
            backdrop-filter: blur(5px);
            border-bottom: 1px solid var(--color-subtle-border);
        }

        .light-theme .header {
            background-color: rgba(255, 255, 255, 0.8);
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

        .nav-icons {
            display: flex;
            align-items: center;
        }
        
        .nav-icons button, .nav-icons a {
            background: none;
            border: none;
            color: var(--color-text);
            font-size: 1.2em;
            cursor: pointer;
            margin-left: 15px;
            padding: 5px;
            transition: color 0.3s;
        }
        
        .nav-icons button:hover, .nav-icons a:hover {
            color: var(--color-accent);
        }

        .icon-sun, .icon-moon {
            font-size: 1.4em;
        }
        .hidden { display: none; }
        .rotating { animation: spin 0.5s linear; }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }

        /* --- BANNER (Tidak Berubah) --- */
        .banner-main {
            height: 80vh;
            /* 🛠️ PENYESUAIAN STRUKTUR: assets/gambar/ */
            background-image: linear-gradient(to right, rgba(0,0,0,0.8) 40%, rgba(0,0,0,0.5)), url('assets/gambar/banner_bg_pink.png'); 
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            padding: 0 80px;
            text-shadow: 0 0 5px rgba(0,0,0,0.5);
            transition: background-image 0.5s, color 0.5s;
        }

        .banner-content {
            max-width: 500px;
        }

        .banner-content h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 4em;
            font-weight: 600;
            margin-bottom: 20px;
            line-height: 1.1;
        }

        .banner-content p {
            font-size: 1.2em;
            margin-bottom: 30px;
            opacity: 0.8;
        }

        .banner-content button {
            padding: 12px 30px;
            background-color: var(--color-accent);
            color: var(--color-contrast-text);
            border: none;
            font-size: 1em;
            cursor: pointer;
            text-transform: uppercase;
            font-weight: 600;
            transition: background-color 0.3s;
        }

        .banner-content button:hover {
            background-color: var(--color-cream);
        }

        /* --- FILTER BAR STYLES (Modifikasi untuk inline/bersebelahan) --- */
        .filter-bar {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 20px;
            padding: 20px 40px;
            border-bottom: 1px solid var(--color-subtle-border);
            background-color: var(--color-sidebar-bg);
        }
        
        /* CSS Tambahan untuk membuat filter menjadi horizontal */
        .filter-bar form {
            display: flex; 
            align-items: center;
            gap: 20px; 
        }

        .filter-group {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .filter-bar h3 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.5em;
            color: var(--color-accent);
            margin: 0;
            margin-right: 15px;
        }

        .filter-group label {
            font-size: 0.9em;
            font-weight: 400;
            opacity: 0.9;
        }

        .filter-group select, .filter-group button {
            padding: 8px 15px;
            border: 1px solid var(--color-subtle-border);
            border-radius: 4px;
            background-color: var(--color-card-bg);
            color: var(--color-text);
            cursor: pointer;
            font-family: 'Montserrat', sans-serif;
            font-size: 0.9em;
            transition: background-color 0.3s, border-color 0.3s, color 0.3s;
        }

        .filter-group select:focus {
            border-color: var(--color-accent);
        }

        .filter-group button[type="submit"] {
            background-color: var(--color-accent);
            color: var(--color-contrast-text);
            border: 1px solid var(--color-accent);
            font-weight: 600;
        }

        .filter-group button[type="submit"]:hover {
            opacity: 0.9;
        }

        .filter-group a.clear-btn {
            padding: 8px 15px;
            border: 1px solid var(--color-text);
            border-radius: 4px;
            background-color: transparent;
            color: var(--color-text);
            font-size: 0.9em;
            font-weight: 400;
            text-transform: uppercase;
            opacity: 0.7;
        }
        .filter-group a.clear-btn:hover {
            opacity: 1;
        }

        /* --- PRODUCT SECTION (Tidak Berubah) --- */
        .section-title {
            text-align: center;
            padding: 60px 20px 20px;
        }
        
        .section-title h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 3em;
            font-weight: 600;
            color: var(--color-accent);
            margin-bottom: 10px;
        }

        .section-title p {
            font-size: 1em;
            opacity: 0.7;
            margin-bottom: 30px;
        }

        .product-grid {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            padding: 0 40px 60px;
            gap: 30px;
        }

        .product-card {
            background-color: var(--color-card-bg);
            border: 1px solid var(--color-subtle-border);
            border-radius: 8px;
            width: 280px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s, background-color 0.5s;
        }
        
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }

        .product-card img {
            max-width: 80%;
            height: auto;
            margin-bottom: 15px;
            border-radius: 4px;
        }

        .product-card h3 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.5em;
            font-weight: 600;
            margin-top: 0;
            margin-bottom: 5px;
            height: 3.0em; 
            overflow: hidden;
        }

        .product-card p.description {
            font-size: 0.9em;
            opacity: 0.7;
            height: 2.8em;
            overflow: hidden;
            margin-bottom: 10px;
        }
        
        .product-info {
            font-size: 0.8em;
            opacity: 0.9;
            margin-bottom: 10px;
        }
        /* Style untuk badge Gender/Notes */
        .product-info span {
            display: inline-block;
            margin: 0 5px;
            padding: 3px 8px;
            border-radius: 12px;
            background-color: var(--color-accent);
            color: var(--color-contrast-text);
            font-weight: 600;
            font-size: 0.75em;
        }


        .product-card .price {
            font-size: 1.3em;
            font-weight: 600;
            color: var(--color-accent);
            margin-bottom: 20px;
            display: block;
        }

        .product-card button {
            padding: 10px 20px;
            background-color: transparent;
            color: var(--color-cream);
            border: 1px solid var(--color-cream);
            border-radius: 4px;
            cursor: pointer;
            font-weight: 600;
            text-transform: uppercase;
            transition: background-color 0.3s, color 0.3s, border-color 0.3s;
        }

        .product-card button:hover {
            background-color: var(--color-accent);
            border-color: var(--color-accent);
            color: var(--color-contrast-text);
        }
        
        /* --- FOOTER & MODAL (Tidak Berubah) --- */
        .footer {
            text-align: center;
            padding: 40px 20px;
            border-top: 1px solid var(--color-subtle-border);
            opacity: 0.7;
            font-size: 0.9em;
            margin-top: 40px;
        }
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
            <a href="kontak.php"><?= $text[$lang]['nav_cont'] ?></a>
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
                <a href="admin/admin_dashboard.php" aria-label="Admin Dashboard" title="Dashboard Admin">
                    <span style="font-size: 1.2em; color: var(--color-accent);">👑</span>
                </a>
                <a href="includes/logout.php" aria-label="Logout" title="Logout">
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
        <section class="banner-main">
            <div class="banner-content">
                <h1><?= $text[$lang]['h1_banner'] ?></h1>
                <p><?= $text[$lang]['p_banner'] ?></p>
                <button onclick="document.getElementById('filter-section').scrollIntoView()"><?= $text[$lang]['btn_banner'] ?></button>
            </div>
        </section>

        <section id="filter-section" class="filter-bar">
            <h3><?= $text[$lang]['filter_title'] ?></h3>
            <form method="GET" action="koleksi.php"> 
                
                <div class="filter-group">
                    <label for="aroma-select"><?= $text[$lang]['filter_aroma'] ?></label>
                    <select name="aroma" id="aroma-select">
                        <option value=""><?= $text[$lang]['filter_all'] ?></option>
                        <?php foreach ($all_notes as $note): ?>
                            <option value="<?= htmlspecialchars($note) ?>" <?= is_filter_active('aroma', $note) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($note) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="filter-group">
                    <label for="gender-select"><?= $text[$lang]['filter_gender'] ?></label>
                    <select name="gender" id="gender-select">
                        <option value=""><?= $text[$lang]['filter_all'] ?></option>
                        <?php foreach ($all_genders as $gender): ?>
                            <option value="<?= htmlspecialchars($gender) ?>" <?= is_filter_active('gender', $gender) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($gender) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="filter-group">
                    <button type="submit"><?= $text[$lang]['filter_apply'] ?></button>
                    <a href="koleksi.php" class="clear-btn"><?= $text[$lang]['filter_clear'] ?></a>
                </div>
            </form>
        </section>
        
        <section class="section-populer">
            <div class="section-title">
                <h2><?= $text[$lang]['h2_populer'] ?></h2>
                <p><?= $text[$lang]['populer_desc'] ?> 
                <?php if (!empty($filter_aroma) || !empty($filter_gender)): ?>
                    <br> (Menampilkan hasil yang terfilter)
                <?php endif; ?>
                </p>
            </div>
            
            <div class="product-grid">
                <?php foreach ($populer_data as $parfum): ?>
                <div class="product-card">
                    <img src="<?= htmlspecialchars($parfum['image_url']) ?>" alt="<?= htmlspecialchars($parfum['name']) ?>">
                    <h3><?= htmlspecialchars($parfum['name']) ?></h3>
                    <p class="description"><?= htmlspecialchars($parfum['description']) ?></p>
                    <div class="product-info">
                        <span>Aroma: <?= htmlspecialchars($parfum['notes']) ?></span>
                        <span>Gender: <?= htmlspecialchars($parfum['gender']) ?></span>
                    </div>
                    <span class="price">Rp<?= number_format($parfum['price'], 0, ',', '.') ?></span>
                    <button class="cart-btn" data-product-id="<?= htmlspecialchars($parfum['name']) ?>"><?= $text[$lang]['btn_beli'] ?></button>
                </div>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="section-terbaru">
            <div class="section-title">
                <h2><?= $text[$lang]['h2_terbaru'] ?></h2>
                <p><?= $text[$lang]['terbaru_desc'] ?>
                <?php if (!empty($filter_aroma) || !empty($filter_gender)): ?>
                    <br> (Menampilkan hasil yang terfilter)
                <?php endif; ?>
                </p>
            </div>
            
            <div class="product-grid">
                <?php foreach ($terbaru_data as $parfum): ?>
                <div class="product-card">
                    <img src="<?= htmlspecialchars($parfum['image_url']) ?>" alt="<?= htmlspecialchars($parfum['name']) ?>">
                    <h3><?= htmlspecialchars($parfum['name']) ?></h3>
                    <p class="description"><?= htmlspecialchars($parfum['description']) ?></p>
                    <div class="product-info">
                        <span>Aroma: <?= htmlspecialchars($parfum['notes']) ?></span>
                        <span>Gender: <?= htmlspecialchars($parfum['gender']) ?></span>
                    </div>
                    <span class="price">Rp<?= number_format($parfum['price'], 0, ',', '.') ?></span>
                    <button class="cart-btn" data-product-id="<?= htmlspecialchars($parfum['name']) ?>"><?= $text[$lang]['btn_beli'] ?></button>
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
            // Tampilkan pesan error jika ada
            if (isset($_SESSION['login_error'])) {
                echo '<p class="error-message">' . $_SESSION['login_error'] . '</p>';
                unset($_SESSION['login_error']); // Hapus pesan setelah ditampilkan
            }
            ?>
            
            <form action="includes/login_handler.php" method="POST">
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
        const body = document.body;
        const themeToggle = document.getElementById('theme-toggle');
        const iconMoon = document.querySelector('.icon-moon');
        const iconSun = document.querySelector('.icon-sun');
        
        // Perbaikan: ID modal & tombol harus sesuai dengan HTML
        const loginModal = document.getElementById('login-modal');
        const showLoginBtn = document.getElementById('show-login-modal');
        const closeModalBtn = document.getElementById('close-modal');

        // Perbaikan: Selector tombol keranjang disesuaikan ke .cart-btn
        const cartButtons = document.querySelectorAll('.cart-btn'); 
        
        // Perbaikan: Variabel teks harus sesuai dengan key PHP
        const textBuy = "<?= $text[$lang]['btn_beli'] ?>"; 
        const textBought = "<?= $text[$lang]['btn_dibeli'] ?>"; 


        // --- FUNGSI TEMA & IKON ---
        function updateIcons(isLight) {
            if (isLight) { 
                iconMoon.classList.add('hidden'); 
                iconSun.classList.remove('hidden'); 
            } else { 
                iconMoon.classList.remove('hidden'); 
                iconSun.classList.add('hidden'); 
            }
        }
        
        function updateBannerStyles(isLight) {
            const bannerMain = document.querySelector('.banner-main');
            const bannerBtn = document.querySelector('.banner-main button');
            if (isLight) {
                /* 🛠️ PENYESUAIAN STRUKTUR: assets/gambar/ */
                bannerMain.style.backgroundImage = "linear-gradient(to right, rgba(255,255,255,0.8) 40%, rgba(255,255,255,0.5)), url('assets/gambar/banner_bg_pink.png')";
                bannerMain.style.color = '#1a1a1a';
                bannerBtn.style.color = '#1a1a1a';
            } else {
                /* 🛠️ PENYESUAIAN STRUKTUR: assets/gambar/ */
                bannerMain.style.backgroundImage = "linear-gradient(to right, rgba(0,0,0,0.8) 40%, rgba(0,0,0,0.5)), url('assets/gambar/banner_bg_pink.png')";
                bannerMain.style.color = '#EAEAEA';
                bannerBtn.style.color = '#1A1A1A'; 
            }
        }

        function toggleTheme() {
            themeToggle.classList.add('rotating');
            setTimeout(() => { themeToggle.classList.remove('rotating'); }, 500);

            body.classList.toggle('light-theme');
            const isLight = body.classList.contains('light-theme');
            
            updateIcons(isLight);
            updateBannerStyles(isLight);
            localStorage.setItem('theme', isLight ? 'light' : 'dark');
        }

        const savedTheme = localStorage.getItem('theme');
        const isLightInitial = (savedTheme === 'light');
        
        if (isLightInitial) { 
            body.classList.add('light-theme'); 
            updateIcons(true); 
        } else { 
            body.classList.remove('light-theme'); 
            updateIcons(false); 
        }
        updateBannerStyles(isLightInitial);

        themeToggle.addEventListener('click', toggleTheme);


        // --- FUNGSI MODAL LOGIN ---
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
        
        // --- FUNGSI KERANJANG (UX Feedback) ---
        // Logika pengiriman data keranjang harusnya menggunakan product ID dari data-product-id
        cartButtons.forEach(button => {
            button.addEventListener('click', (e) => {
                e.preventDefault(); 
                
                const productId = button.getAttribute('data-product-id');

                // 1. Lakukan AJAX Request ke add_to_cart.php
                // 🛠️ PENYESUAIAN STRUKTUR: folder includes/
                fetch('includes/add_to_cart.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    // Kirim ID Produk (yang benar-benar ID) ke PHP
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