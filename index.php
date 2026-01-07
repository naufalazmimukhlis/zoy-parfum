<?php
// =================================================================================
// 1. KODE PHP: KONEKSI DATABASE, SESSION, & DATA
// =================================================================================

// Memulai session (Penting untuk fitur login)
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Menggabungkan file koneksi database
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
        'title' => 'Koleksi Parfum | ZOY PARFUM',
        'logo' => 'ZOY PARFUM',
        'nav_col' => 'Koleksi',
        'nav_exc' => 'Eksklusif',
        'nav_cont' => 'Kontak',
        'h1_banner' => 'Jelajahi Koleksi Lengkap',
        'p_banner' => 'Temukan wewangian yang sempurna untuk setiap momen dan kepribadian.',
        'btn_banner' => 'Filter Koleksi',
        'btn_beli' => 'Pesan Sekarang',
        'btn_dibeli' => 'Ditambahkan!',
        'empty_msg' => 'Tidak ada produk yang ditemukan dengan filter yang dipilih.',
        'filter_title' => 'Filter Koleksi', 
        'filter_aroma' => 'Aroma:', 
        'filter_gender' => 'Gender:', 
        'filter_all' => 'Semua', 
        'filter_apply' => 'Terapkan Filter', 
        'filter_clear' => 'Hapus Filter',
        'menu_toggle' => 'Toggle Menu',
        'close' => 'Tutup'
    ],
    'en' => [
        'title' => 'Perfume Collection | ZOY PARFUM',
        'logo' => 'ZOY PARFUM',
        'nav_col' => 'Collection',
        'nav_exc' => 'Exclusive',
        'nav_cont' => 'Contact',
        'h1_banner' => 'Explore Our Complete Collection',
        'p_banner' => 'Discover the perfect fragrance for every moment and personality.',
        'btn_banner' => 'Filter Collection',
        'btn_beli' => 'Order Now',
        'btn_dibeli' => 'Added!',
        'empty_msg' => 'No products found with the selected filters.',
        'filter_title' => 'Collection Filters', 
        'filter_aroma' => 'Scent/Notes:', 
        'filter_gender' => 'Gender:', 
        'filter_all' => 'All', 
        'filter_apply' => 'Apply Filter', 
        'filter_clear' => 'Clear Filter',
        'menu_toggle' => 'Toggle Menu',
        'close' => 'Close'
    ]
];

// --- FUNGSI AMBIL DATA DARI DB & FILTER (LOGIKA FILTER BARU) ---
$all_notes = [];
$all_genders = [];
$all_products = [];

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
    
    // 3. Mengambil SEMUA produk dengan filter
    $sql_products = "SELECT id, name, description_{$lang} as description, price, image_url, notes, gender FROM products {$where_sql} ORDER BY id DESC";
    $stmt_products = $pdo->prepare($sql_products);
    $stmt_products->execute($bind_params);
    $all_products = $stmt_products->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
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
            --color-contrast-text: #1A1A1A;
        }
        
        .light-theme {
            /* Warna Tema Terang */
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
            margin: 0;
            padding: 0;
            padding-top: 60px; /* FIX: Padding untuk header fixed */
            transition: background-color 0.5s, color 0.5s;
        }

        @media (min-width: 768px) {
            body {
                padding-top: 80px; /* FIX: Padding untuk desktop */
            }
        }
        
        a {
            color: var(--color-text);
            text-decoration: none;
            transition: color 0.3s;
        }
        
        a:hover {
            color: var(--color-accent);
        }

        /* --- RESPONSIVE HEADER & NAVIGATION --- */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 20px;
            position: fixed;
            top: 0; /* FIX: Pastikan di atas */
            left: 0;
            width: 100%;
            box-sizing: border-box;
            z-index: 1000;
            background-color: rgba(26, 26, 26, 0.95);
            backdrop-filter: blur(5px);
            border-bottom: 1px solid var(--color-subtle-border);
        }

        @media (min-width: 768px) {
            .header {
                padding: 20px 40px;
            }
        }

        .light-theme .header {
            background-color: rgba(255, 255, 255, 0.95);
        }

        .logo h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.8em;
            font-weight: 600;
            color: var(--color-accent);
            margin: 0;
        }

        @media (min-width: 768px) {
            .logo h1 {
                font-size: 2.2em;
            }
        }

        /* Navigation Styles - Mobile First */
        .nav-links {
            position: fixed;
            top: 0;
            right: -100%;
            width: 80%;
            max-width: 300px;
            height: 100vh;
            background-color: var(--color-sidebar-bg);
            display: flex;
            flex-direction: column;
            padding: 80px 30px 30px;
            transition: right 0.3s ease-in-out;
            z-index: 999;
            border-left: 1px solid var(--color-subtle-border);
        }

        .nav-links.active {
            right: 0;
        }

        .nav-links a {
            margin: 15px 0;
            font-weight: 400;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 1.1em;
            padding: 10px 0;
            border-bottom: 1px solid var(--color-subtle-border);
        }

        /* Penanda Halaman Aktif */
        .nav-links a[href="koleksi.php"] {
            color: var(--color-accent);
            font-weight: 600;
            border-bottom: 2px solid var(--color-accent);
            padding-bottom: 2px;
        }

        @media (min-width: 768px) {
            .nav-links {
                position: static;
                width: auto;
                height: auto;
                flex-direction: row;
                padding: 0;
                background: transparent;
                border: none;
                display: flex;
            }
            
            .nav-links a {
                margin: 0 15px;
                padding: 0;
                border: none;
                font-size: 0.9em;
            }
            
            .nav-links a[href="koleksi.php"] {
                border-bottom: 2px solid var(--color-accent);
                padding-bottom: 2px;
            }
        }

        .nav-icons {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        @media (min-width: 768px) {
            .nav-icons {
                gap: 15px;
            }
        }
        
        .nav-icons button, .nav-icons a {
            background: none;
            border: none;
            color: var(--color-text);
            font-size: 1.2em;
            cursor: pointer;
            padding: 5px;
            transition: color 0.3s;
        }
        
        .nav-icons button:hover, .nav-icons a:hover {
            color: var(--color-accent);
        }

        .menu-toggle {
            display: block;
            background: none;
            border: none;
            color: var(--color-text);
            font-size: 1.5em;
            cursor: pointer;
            z-index: 1001;
        }

        @media (min-width: 768px) {
            .menu-toggle {
                display: none;
            }
        }

        .close-menu {
            position: absolute;
            top: 20px;
            right: 20px;
            background: none;
            border: none;
            color: var(--color-text);
            font-size: 1.5em;
            cursor: pointer;
            display: block;
        }

        @media (min-width: 768px) {
            .close-menu {
                display: none;
            }
        }

        .overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 998;
        }

        .overlay.active {
            display: block;
        }

        .icon-sun, .icon-moon {
            font-size: 1.4em;
        }
        .hidden { display: none !important; }
        .rotating { animation: spin 0.5s linear; }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }

        /* --- RESPONSIVE BANNER --- */
        .banner-main {
            height: 70vh;
            min-height: 500px;
            background-image: linear-gradient(to right, rgba(0,0,0,0.8) 40%, rgba(0,0,0,0.5)), url('assets/gambar/banner_bg_pink.png'); 
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            padding: 0 20px;
            text-shadow: 0 0 5px rgba(0,0,0,0.5);
            transition: background-image 0.5s, color 0.5s;
            /* FIX: Hapus margin-top karena sudah ada padding di body */
        }

        @media (min-width: 768px) {
            .banner-main {
                height: 80vh;
                padding: 0 80px;
                /* FIX: Hapus margin-top karena sudah ada padding di body */
            }
        }

        .banner-content {
            max-width: 100%;
        }

        @media (min-width: 768px) {
            .banner-content {
                max-width: 600px;
            }
        }

        .banner-content h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.5em;
            font-weight: 600;
            margin-bottom: 15px;
            line-height: 1.1;
        }

        @media (min-width: 768px) {
            .banner-content h1 {
                font-size: 4em;
                margin-bottom: 20px;
            }
        }

        .banner-content p {
            font-size: 1em;
            margin-bottom: 20px;
            opacity: 0.8;
        }

        @media (min-width: 768px) {
            .banner-content p {
                font-size: 1.2em;
                margin-bottom: 30px;
            }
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
            width: 100%;
        }

        @media (min-width: 768px) {
            .banner-content button {
                width: auto;
            }
        }

        .banner-content button:hover {
            background-color: var(--color-cream);
        }

        /* --- RESPONSIVE FILTER BAR --- */
        .filter-bar {
            display: flex;
            flex-direction: column;
            gap: 15px;
            padding: 20px;
            border-bottom: 1px solid var(--color-subtle-border);
            background-color: var(--color-sidebar-bg);
        }

        @media (min-width: 768px) {
            .filter-bar {
                flex-direction: row;
                align-items: center;
                gap: 20px;
                padding: 20px 40px;
            }
        }
        
        .filter-bar form {
            display: flex;
            flex-direction: column;
            gap: 15px;
            width: 100%;
        }

        @media (min-width: 768px) {
            .filter-bar form {
                flex-direction: row;
                align-items: center;
                gap: 20px;
                width: auto;
            }
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        @media (min-width: 768px) {
            .filter-group {
                flex-direction: row;
                align-items: center;
                gap: 10px;
            }
        }
        
        .filter-bar h3 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.5em;
            color: var(--color-accent);
            margin: 0;
            text-align: center;
        }

        @media (min-width: 768px) {
            .filter-bar h3 {
                text-align: left;
                margin-right: 15px;
            }
        }

        .filter-group label {
            font-size: 0.9em;
            font-weight: 400;
            opacity: 0.9;
        }

        .filter-group select, .filter-group button {
            padding: 10px 15px;
            border: 1px solid var(--color-subtle-border);
            border-radius: 4px;
            background-color: var(--color-card-bg);
            color: var(--color-text);
            cursor: pointer;
            font-family: 'Montserrat', sans-serif;
            font-size: 0.9em;
            transition: background-color 0.3s, border-color 0.3s, color 0.3s;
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
            padding: 10px 15px;
            border: 1px solid var(--color-text);
            border-radius: 4px;
            background-color: transparent;
            color: var(--color-text);
            font-size: 0.9em;
            font-weight: 400;
            text-transform: uppercase;
            opacity: 0.7;
            text-align: center;
            display: inline-block;
        }
        .filter-group a.clear-btn:hover {
            opacity: 1;
        }

        /* --- RESPONSIVE PRODUCT GRID --- */
        .main-content {
            max-width: 1400px;
            margin: 0 auto;
            padding: 30px 20px;
        }

        @media (min-width: 768px) {
            .main-content {
                padding: 40px;
            }
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            justify-content: center;
        }

        @media (min-width: 768px) {
            .product-grid {
                gap: 30px;
            }
        }

        .product-card {
            background-color: var(--color-card-bg);
            border: 1px solid var(--color-subtle-border);
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s, background-color 0.5s;
            overflow: hidden;
            width: 100%;
            box-sizing: border-box;
        }
        
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }

        .img-wrapper {
            height: 200px;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            background-color: #333; 
        }

        @media (min-width: 768px) {
            .img-wrapper {
                height: 250px;
            }
        }

        .product-card img {
            max-width: 90%;
            max-height: 90%;
            object-fit: contain;
            transition: transform 0.5s ease-in-out;
        }
        
        .product-card:hover img {
            transform: scale(1.08);
        }
        
        .card-content {
            padding: 20px 15px 25px 15px;
        }

        @media (min-width: 768px) {
            .card-content {
                padding: 25px 20px 35px 20px;
            }
        }

        .product-card h3 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.3em;
            font-weight: 600;
            margin-top: 0;
            margin-bottom: 5px;
            min-height: 3.2em;
            overflow: hidden;
            line-height: 1.4;
        }

        @media (min-width: 768px) {
            .product-card h3 {
                font-size: 1.5em;
                min-height: 3.0em;
            }
        }
        
        .product-card p.description {
            font-size: 0.85em;
            opacity: 0.7;
            min-height: 3.6em;
            overflow: hidden;
            margin-bottom: 10px;
            line-height: 1.5;
        }

        @media (min-width: 768px) {
            .product-card p.description {
                font-size: 0.9em;
                min-height: 2.8em;
            }
        }
        
        .product-info {
            font-size: 0.75em;
            opacity: 0.9;
            margin-bottom: 10px;
            line-height: 1.4;
        }

        @media (min-width: 768px) {
            .product-info {
                font-size: 0.8em;
            }
        }

        .product-card .price {
            font-size: 1.1em;
            font-weight: 600;
            color: var(--color-accent);
            margin-bottom: 15px;
            display: block;
        }

        @media (min-width: 768px) {
            .product-card .price {
                font-size: 1.3em;
                margin-bottom: 20px;
            }
        }
        
        .add-to-cart {
            padding: 10px 20px;
            background-color: transparent;
            color: var(--color-cream);
            border: 1px solid var(--color-cream);
            border-radius: 4px;
            cursor: pointer;
            font-weight: 600;
            text-transform: uppercase;
            transition: background-color 0.3s, color 0.3s, border-color 0.3s;
            width: 100%;
            font-size: 0.9em;
        }

        @media (min-width: 768px) {
            .add-to-cart {
                width: auto;
                font-size: 1em;
            }
        }

        .add-to-cart:hover {
            background-color: var(--color-accent);
            border-color: var(--color-accent);
            color: var(--color-contrast-text);
        }

        /* Empty Message Styling */
        .empty-message {
            grid-column: 1 / -1; 
            text-align: center; 
            opacity: 0.7; 
            padding: 50px 20px;
            font-size: 1em;
        }

        @media (min-width: 768px) {
            .empty-message {
                font-size: 1.1em;
                padding: 50px 0;
            }
        }
        
        /* --- RESPONSIVE FOOTER --- */
        .footer {
            text-align: center;
            padding: 30px 20px;
            border-top: 1px solid var(--color-subtle-border);
            opacity: 0.7;
            font-size: 0.85em;
            margin-top: 30px;
        }

        @media (min-width: 768px) {
            .footer {
                padding: 40px 20px;
                font-size: 0.9em;
                margin-top: 40px;
            }
        }
        
        /* --- RESPONSIVE MODAL LOGIN CSS --- */
        .modal-overlay {
            position: fixed; 
            top: 0; 
            left: 0; 
            width: 100%; 
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7);
            display: flex; 
            justify-content: center; 
            align-items: center;
            z-index: 2000;
            padding: 20px;
            box-sizing: border-box;
        }
        
        .modal-overlay.hidden { display: none; }

        .modal-content {
            background-color: var(--color-sidebar-bg);
            color: var(--color-text);
            padding: 25px; 
            border-radius: 8px;
            width: 100%;
            max-width: 350px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
            position: relative;
        }

        @media (min-width: 768px) {
            .modal-content {
                padding: 30px;
            }
        }

        .modal-content h3 {
            font-family: 'Cormorant Garamond', serif; 
            font-size: 1.6em;
            margin-top: 0; 
            margin-bottom: 20px; 
            text-align: center;
            color: var(--color-accent);
        }

        @media (min-width: 768px) {
            .modal-content h3 {
                font-size: 1.8em;
            }
        }

        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 8px; font-size: 0.9em; opacity: 0.8; }
        .form-group input {
            width: 100%; 
            padding: 12px; 
            border: 1px solid var(--color-subtle-border);
            border-radius: 4px; 
            background-color: var(--color-card-bg);
            color: var(--color-text); 
            box-sizing: border-box;
            font-size: 1em;
        }

        .btn-login {
            width: 100%; 
            padding: 12px; 
            margin-top: 15px;
            background-color: var(--color-accent); 
            color: var(--color-contrast-text);
            border: none; 
            border-radius: 4px; 
            cursor: pointer;
            font-weight: 600; 
            text-transform: uppercase;
            font-size: 1em;
            transition: background-color 0.3s;
        }
        .btn-login:hover { background-color: var(--color-cream); color: var(--color-contrast-text); }

        .btn-close {
            margin-top: 10px; 
            background: none; 
            border: none;
            color: var(--color-text); 
            opacity: 0.6; 
            cursor: pointer;
            font-size: 0.9em; 
            display: block; 
            width: 100%; 
            text-align: center;
        }
        .error-message {
            background-color: #581616; 
            color: #ffcccc;
            padding: 10px; 
            border-radius: 4px; 
            margin-bottom: 15px;
            text-align: center; 
            font-size: 0.9em;
        }
    </style>
</head>
<body class="dark-theme"> 

    <header class="header">
        <div class="logo">
            <a href="index.php"><h1><?= $text[$lang]['logo'] ?></h1></a>
        </div>
        
        <button class="menu-toggle" aria-label="<?= $text[$lang]['menu_toggle'] ?>">
            ☰
        </button>
        
        <div class="overlay"></div>
        
        <nav class="nav-links">
            <button class="close-menu" aria-label="<?= $text[$lang]['close'] ?>">✕</button>
            <a href="index.php">Beranda</a>
            <a href="koleksi.php"><?= $text[$lang]['nav_col'] ?></a>
            <a href="eklusif.php"><?= $text[$lang]['nav_exc'] ?></a>
            <a href="kontak.php"><?= $text[$lang]['nav_cont'] ?></a>
            <a href="cart.php">Keranjang</a>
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
        <!-- BANNER DIPERTAHANKAN -->
        <section class="banner-main">
            <div class="banner-content">
                <h1><?= $text[$lang]['h1_banner'] ?></h1>
                <p><?= $text[$lang]['p_banner'] ?></p>
                <button onclick="document.getElementById('filter-section').scrollIntoView({behavior: 'smooth'})">
                    <?= $text[$lang]['btn_banner'] ?>
                </button>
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

        <section class="main-content">
            <div class="product-grid">
                <?php if (empty($all_products)): ?>
                    <p class="empty-message"><?= $text[$lang]['empty_msg'] ?></p>
                <?php endif; ?>
                
                <?php foreach ($all_products as $parfum): ?>
                <div class="product-card">
                    <div class="img-wrapper">
                        <img src="<?= htmlspecialchars($parfum['image_url']) ?>" alt="<?= htmlspecialchars($parfum['name']) ?>">
                    </div>
                    <div class="card-content">
                        <h3><?= htmlspecialchars($parfum['name']) ?></h3>
                        <p class="description"><?= htmlspecialchars($parfum['description']) ?></p>
                        <div class="product-info">
                            Aroma: **<?= htmlspecialchars($parfum['notes']) ?>** | Gender: **<?= htmlspecialchars($parfum['gender']) ?>**
                        </div>
                        <span class="price">Rp<?= number_format($parfum['price'], 0, ',', '.') ?></span>
                        <button class="add-to-cart" data-product-id="<?= htmlspecialchars($parfum['name']) ?>">
                            <?= $text[$lang]['btn_beli'] ?>
                        </button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>

    </main>

    <footer class="footer">
        &copy; 2025 ZOY PARFUM. All rights reserved. | <a href="kontak.php">Hubungi Kami</a>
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
        
        const loginModal = document.getElementById('login-modal');
        const showLoginBtn = document.getElementById('show-login-modal');
        const closeModalBtn = document.getElementById('close-modal');
        
        const cartButtons = document.querySelectorAll('.add-to-cart'); 
        const textBuy = "<?= $text[$lang]['btn_beli'] ?>"; 
        const textBought = "<?= $text[$lang]['btn_dibeli'] ?>"; 
        
        // Mobile Navigation Elements
        const menuToggle = document.querySelector('.menu-toggle');
        const navLinks = document.querySelector('.nav-links');
        const closeMenu = document.querySelector('.close-menu');
        const overlay = document.querySelector('.overlay');

        // --- MOBILE NAVIGATION ---
        if (menuToggle) {
            menuToggle.addEventListener('click', () => {
                navLinks.classList.add('active');
                overlay.classList.add('active');
                document.body.style.overflow = 'hidden';
            });
        }

        if (closeMenu) {
            closeMenu.addEventListener('click', () => {
                navLinks.classList.remove('active');
                overlay.classList.remove('active');
                document.body.style.overflow = '';
            });
        }

        if (overlay) {
            overlay.addEventListener('click', () => {
                navLinks.classList.remove('active');
                overlay.classList.remove('active');
                document.body.style.overflow = '';
            });
        }

        // Close menu when clicking on nav links (for mobile)
        document.querySelectorAll('.nav-links a').forEach(link => {
            link.addEventListener('click', () => {
                navLinks.classList.remove('active');
                overlay.classList.remove('active');
                document.body.style.overflow = '';
            });
        });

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
                bannerMain.style.backgroundImage = "linear-gradient(to right, rgba(255,255,255,0.8) 40%, rgba(255,255,255,0.5)), url('assets/gambar/banner_bg_pink.png')";
                bannerMain.style.color = '#1a1a1a';
                bannerBtn.style.color = '#1a1a1a';
            } else {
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
                document.body.style.overflow = 'hidden';
            });
        }
        
        if (closeModalBtn) {
             closeModalBtn.addEventListener('click', () => {
                 loginModal.classList.add('hidden');
                 document.body.style.overflow = '';
             });
        }
        
        if (loginModal) {
            loginModal.addEventListener('click', (e) => {
                if (e.target === loginModal) {
                    loginModal.classList.add('hidden');
                    document.body.style.overflow = '';
                }
            });

            const errorMessage = document.querySelector('.error-message');
            if (errorMessage) {
                loginModal.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            }
        }
        
        // --- FUNGSI KERANJANG (UX Feedback) ---
        cartButtons.forEach(button => {
            button.addEventListener('click', (e) => {
                e.preventDefault(); 
                
                const productId = button.getAttribute('data-product-id');

                fetch('includes/add_to_cart.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `product_id=${encodeURIComponent(productId)}`
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Gagal menambahkan produk. Status: ' + response.status);
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        button.textContent = textBought;
                        button.style.backgroundColor = 'var(--color-accent)';
                        button.style.borderColor = 'var(--color-accent)';
                        button.style.color = 'var(--color-contrast-text)';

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