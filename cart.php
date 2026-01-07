<?php
// cart.php
// Tampilan dan logika untuk halaman keranjang belanja ZOY PARFUM.

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// ===========================================================================
// --- 1. KONEKSI DATABASE & FUNGSI UTILITY ---
// ===========================================================================

// 🛠️ PENYESUAIAN STRUKTUR: Mengarah ke folder config
require_once 'config/db_connect.php'; 
$pdo = get_pdo();
/**
 * Fungsi untuk memformat angka menjadi format Rupiah.
 */
function format_rupiah($price) {
    // Memastikan input adalah angka
    if (!is_numeric($price)) {
        return 'Rp 0';
    }
    return 'Rp ' . number_format($price, 0, ',', '.');
}

$product_data = [];
$product_ids_in_cart = []; // Berisi Nama Produk (string)

// 1. Ambil semua Nama Produk yang ada di Session Keranjang
if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    $product_ids_in_cart = array_keys($_SESSION['cart']);
}

// 2. Query Database untuk mendapatkan detail produk yang valid
if (!empty($product_ids_in_cart)) {
    try {
        $pdo = get_pdo();

        // Buat placeholder untuk query (contoh: ?, ?, ?)
        $placeholders = implode(',', array_fill(0, count($product_ids_in_cart), '?'));

        // Query untuk mengambil detail semua produk yang ada di keranjang
        // ASUMSI: Kolom deskripsi untuk bahasa Indonesia adalah description_id
        $stmt = $pdo->prepare("
            SELECT name, price, description_id as description, notes 
            FROM products 
            WHERE name IN ($placeholders)
        ");
        
        // Eksekusi query dengan array Nama Produk sebagai parameter
        $stmt->execute($product_ids_in_cart);
        $db_results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Ubah hasil DB menjadi array asosiatif dengan Kunci = Nama Produk
        foreach ($db_results as $product) {
            $product_data[$product['name']] = $product;
        }

    } catch (PDOException $e) {
        // Hentikan eksekusi dan berikan pesan error (untuk debugging)
        die("Gagal mengambil data produk dari database: " . $e->getMessage());
    }
}

// ===========================================================================
// --- 2. INISIALISASI DAN PERHITUNGAN ---
// ===========================================================================
$grand_total = 0;
$cart_is_empty = !isset($_SESSION['cart']) || empty($_SESSION['cart']);
// Hitung ulang total di bagian TAMPILAN
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja | ZOY PARFUM</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600&family=Montserrat:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        /* ====================================================== */
        /* --- CSS VARIABLES & GLOBAL STYLES --- */
        /* ====================================================== */
        :root {
            /* Menggunakan variabel warna yang sama dengan halaman lain */
            --color-text: #EAEAEA;
            --color-background: #1A1A1A;
            --color-accent: #B8860B; /* Warna Emas */
            --color-cream: #FFDEAD;
            --color-subtle-border: #333333;
            --color-sidebar-bg: #222222;
            --color-card-bg: #222222;
            --color-contrast-text: #1A1A1A;
            --color-danger: #ff6666;
            --color-success: #4CAF50;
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
            --color-danger: #dc3545;
        }

        body { 
            font-family: 'Montserrat', sans-serif; 
            margin: 0; 
            background-color: var(--color-background); 
            color: var(--color-text);
            transition: background-color 0.5s, color 0.5s;
        }

        /* ====================================================== */
        /* --- RESPONSIVE HEADER (Konsisten dengan halaman lain) --- */
        /* ====================================================== */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 20px;
            position: sticky;
            top: 0;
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
        .nav-links a[href="cart.php"] {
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
            
            .nav-links a[href="cart.php"] {
                border-bottom: 2px solid var(--color-accent);
                padding-bottom: 2px;
            }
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

        /* ====================================================== */
        /* --- CART CONTAINER & MAIN CONTENT --- */
        /* ====================================================== */
        .cart-container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 0 15px;
        }

        @media (min-width: 768px) {
            .cart-container {
                margin: 40px auto;
                padding: 0 20px;
            }
        }

        @media (min-width: 1024px) {
            .cart-container {
                padding: 0 40px;
            }
        }

        .cart-header {
            text-align: center;
            margin-bottom: 30px;
            padding-top: 20px;
        }

        .cart-header h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2em;
            color: var(--color-accent);
            margin-bottom: 10px;
        }

        @media (min-width: 768px) {
            .cart-header h1 {
                font-size: 2.5em;
            }
        }

        .cart-content {
            background-color: var(--color-card-bg);
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        @media (min-width: 768px) {
            .cart-content {
                padding: 30px;
            }
        }

        /* ====================================================== */
        /* --- RESPONSIVE CART TABLE --- */
        /* ====================================================== */
        .cart-table {
            width: 100%;
            border-collapse: collapse;
            margin: 0;
        }

        .cart-table th {
            text-align: left;
            padding: 15px 10px;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85em;
            color: var(--color-accent);
            border-bottom: 2px solid var(--color-subtle-border);
            background-color: var(--color-sidebar-bg);
            display: none; /* Hidden by default for mobile */
        }

        @media (min-width: 768px) {
            .cart-table th {
                display: table-cell;
                padding: 15px;
                font-size: 0.9em;
            }
        }

        .cart-table td {
            padding: 15px 10px;
            border-bottom: 1px solid var(--color-subtle-border);
            display: block;
            text-align: right;
            position: relative;
        }

        @media (min-width: 768px) {
            .cart-table td {
                display: table-cell;
                text-align: left;
                padding: 15px;
            }
        }

        /* Mobile: Add labels before cells */
        .cart-table td::before {
            content: attr(data-label);
            position: absolute;
            left: 10px;
            font-weight: 600;
            color: var(--color-accent);
            font-size: 0.85em;
            text-transform: uppercase;
        }

        @media (min-width: 768px) {
            .cart-table td::before {
                display: none;
            }
        }

        .cart-table tr {
            display: block;
            margin-bottom: 20px;
            border: 1px solid var(--color-subtle-border);
            border-radius: 8px;
            background-color: var(--color-sidebar-bg);
        }

        @media (min-width: 768px) {
            .cart-table tr {
                display: table-row;
                margin-bottom: 0;
                border: none;
                border-radius: 0;
                background-color: transparent;
            }
            
            .cart-table tr:hover {
                background-color: rgba(255, 255, 255, 0.03);
            }
        }

        /* ====================================================== */
        /* --- CART ITEM STYLING --- */
        /* ====================================================== */
        .product-name {
            font-weight: 600;
            font-size: 1.1em;
            margin-bottom: 5px;
            color: var(--color-accent);
            font-family: 'Cormorant Garamond', serif;
        }

        .product-description {
            font-size: 0.9em;
            opacity: 0.8;
            margin-bottom: 5px;
            line-height: 1.4;
        }

        .product-notes {
            font-size: 0.8em;
            color: var(--color-accent);
            font-style: italic;
            margin-top: 5px;
        }

        .product-price {
            font-weight: 600;
            color: var(--color-accent);
            font-size: 1em;
        }

        @media (min-width: 768px) {
            .product-price {
                font-size: 1.1em;
            }
        }

        /* ====================================================== */
        /* --- QUANTITY CONTROLS --- */
        /* ====================================================== */
        .quantity-controls {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            max-width: 150px;
            margin: 0 auto;
        }

        @media (min-width: 768px) {
            .quantity-controls {
                margin: 0;
                justify-content: flex-start;
            }
        }

        .qty-btn {
            background: var(--color-subtle-border);
            border: none;
            width: 36px;
            height: 36px;
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-weight: bold;
            font-size: 1.2em;
            color: var(--color-text);
            transition: all 0.2s;
            min-width: 44px; /* Touch-friendly */
            min-height: 44px;
        }

        .qty-btn:hover {
            background-color: var(--color-accent);
            color: var(--color-contrast-text);
        }

        .product-qty {
            font-weight: 600;
            font-size: 1.1em;
            min-width: 30px;
            text-align: center;
        }

        /* ====================================================== */
        /* --- REMOVE BUTTON --- */
        /* ====================================================== */
        .remove-btn {
            background: none;
            border: none;
            color: var(--color-danger);
            cursor: pointer;
            font-size: 1.3em;
            padding: 8px;
            border-radius: 4px;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 44px;
            min-height: 44px;
        }

        .remove-btn:hover {
            background-color: rgba(255, 102, 102, 0.1);
        }

        /* ====================================================== */
        /* --- CART SUMMARY --- */
        /* ====================================================== */
        .cart-summary {
            margin-top: 30px;
            padding: 25px;
            background-color: var(--color-sidebar-bg);
            border-radius: 8px;
            border: 1px solid var(--color-subtle-border);
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 1.2em;
            font-weight: 600;
            padding: 15px 0;
            border-bottom: 1px solid var(--color-subtle-border);
        }

        .total-row:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .grand-total {
            font-size: 1.5em;
            color: var(--color-accent);
        }

        /* ====================================================== */
        /* --- ACTION BUTTONS --- */
        /* ====================================================== */
        .action-buttons {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-top: 25px;
        }

        @media (min-width: 768px) {
            .action-buttons {
                flex-direction: row;
                justify-content: space-between;
            }
        }

        .btn {
            padding: 15px 25px;
            border-radius: 4px;
            font-weight: 600;
            text-transform: uppercase;
            text-decoration: none;
            text-align: center;
            transition: all 0.3s;
            font-size: 0.95em;
            border: none;
            cursor: pointer;
            font-family: 'Montserrat', sans-serif;
            display: inline-block;
            min-height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .btn-checkout {
            background-color: var(--color-accent);
            color: var(--color-contrast-text);
            flex: 1;
        }

        .btn-checkout:hover {
            background-color: var(--color-cream);
            color: var(--color-contrast-text);
            transform: translateY(-2px);
        }

        .btn-continue {
            background-color: transparent;
            color: var(--color-text);
            border: 1px solid var(--color-subtle-border);
            flex: 1;
        }

        .btn-continue:hover {
            background-color: var(--color-subtle-border);
            color: var(--color-text);
        }

        @media (min-width: 768px) {
            .btn-checkout {
                order: 2;
                flex: none;
                min-width: 250px;
            }
            
            .btn-continue {
                order: 1;
                flex: none;
                min-width: 200px;
            }
        }

        /* ====================================================== */
        /* --- EMPTY CART STATE --- */
        /* ====================================================== */
        .empty-cart {
            text-align: center;
            padding: 50px 20px;
            background-color: var(--color-card-bg);
            border-radius: 8px;
            margin: 30px 0;
        }

        .empty-cart-icon {
            font-size: 4em;
            color: var(--color-subtle-border);
            margin-bottom: 20px;
        }

        .empty-cart h2 {
            font-family: 'Cormorant Garamond', serif;
            color: var(--color-accent);
            font-size: 1.8em;
            margin-bottom: 15px;
        }

        .empty-cart p {
            font-size: 1em;
            opacity: 0.8;
            margin-bottom: 25px;
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
        }

        @media (min-width: 768px) {
            .empty-cart {
                padding: 80px 40px;
            }
            
            .empty-cart h2 {
                font-size: 2.2em;
            }
        }

        /* ====================================================== */
        /* --- MOBILE-SPECIFIC ADJUSTMENTS --- */
        /* ====================================================== */
        @media (max-width: 767px) {
            /* Center align some table cells on mobile */
            td[data-label="Kuantitas"], 
            td[data-label="Subtotal"],
            td[data-label="Aksi"] {
                text-align: center !important;
            }
            
            td[data-label="Aksi"]::before {
                display: none;
            }
            
            /* Remove border from last row in mobile cards */
            .cart-table tr:last-child td {
                border-bottom: none;
            }
            
            /* Adjust quantity controls on mobile */
            .quantity-controls {
                margin: 0 auto;
            }
            
            /* Make buttons full width on mobile */
            .action-buttons .btn {
                width: 100%;
            }
        }

        /* ====================================================== */
        /* --- VERY SMALL SCREENS --- */
        /* ====================================================== */
        @media (max-width: 480px) {
            .cart-container {
                padding: 0 10px;
            }
            
            .cart-content {
                padding: 15px;
            }
            
            .cart-table td {
                padding: 12px 8px;
            }
            
            .product-name {
                font-size: 1em;
            }
            
            .product-description {
                font-size: 0.85em;
            }
            
            .qty-btn {
                width: 44px;
                height: 44px;
            }
            
            .total-row {
                font-size: 1.1em;
            }
        }
    </style>
</head>
<body class="dark-theme">
    
    <!-- HEADER (Konsisten dengan halaman lain) -->
    <header class="header">
        <div class="nav-icons">
            <a href="cart.php" aria-label="Keranjang Belanja" style="position: relative;">
                <span style="font-size: 1.2em;">🛒</span>
                <?php if (!$cart_is_empty): ?>
                    <span style="
                        position: absolute;
                        top: -5px;
                        right: -5px;
                        background-color: var(--color-accent);
                        color: var(--color-contrast-text);
                        border-radius: 50%;
                        width: 18px;
                        height: 18px;
                        font-size: 0.7em;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        font-weight: bold;
                    ">
                        <?= array_sum(array_column($_SESSION['cart'], 'qty')) ?>
                    </span>
                <?php endif; ?>
            </a>
        </div>
    </header>

    <main class="cart-container">
        <div class="cart-header">
            <h1>Keranjang Belanja</h1>
            <p>Tinjau dan kelola produk dalam keranjang Anda</p>
        </div>
        
        <?php if ($cart_is_empty): ?>
            <div class="empty-cart">
                <div class="empty-cart-icon">🛒</div>
                <h2>Keranjang Anda Kosong</h2>
                <p>Belum ada produk dalam keranjang belanja Anda. Mulai jelajahi koleksi kami untuk menemukan wewangian yang sempurna.</p>
                <a href="koleksi.php" class="btn btn-continue" style="max-width: 250px; margin-left: auto; margin-right: 0;">Mulai Belanja</a>
            </div>
        <?php else: ?>
            <div class="cart-content">
                <table class="cart-table" id="cart-table">
                    <thead>
                        <tr>
                            <th style="width: 25%;">Produk</th>
                            <th style="width: 25%;">Deskripsi</th>
                            <th style="width: 15%;">Harga</th>
                            <th style="width: 15%; text-align: center;">Kuantitas</th>
                            <th style="width: 10%;">Subtotal</th>
                            <th style="width: 10%; text-align: center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="cart-items-body">
                        <?php 
                        $grand_total = 0;
                        foreach ($_SESSION['cart'] as $product_id_in_cart => $cart_item): 
                            if (isset($product_data[$product_id_in_cart])):
                                $product = $product_data[$product_id_in_cart];
                                $quantity = $cart_item['qty'];
                                $subtotal = $product['price'] * $quantity;
                                $grand_total += $subtotal;
                        ?>
                            <tr data-product-id="<?= htmlspecialchars($product_id_in_cart) ?>">
                                <td data-label="Produk">
                                    <div class="product-name"><?= htmlspecialchars($product['name']); ?></div>
                                </td>
                                <td data-label="Deskripsi">
                                    <div class="product-description"><?= htmlspecialchars($product['description']); ?></div>
                                    <div class="product-notes">Aroma: <?= htmlspecialchars($product['notes']); ?></div>
                                </td>
                                <td data-label="Harga" class="product-price" data-price="<?= $product['price'] ?>">
                                    <?= format_rupiah($product['price']); ?>
                                </td>
                                <td data-label="Kuantitas">
                                    <div class="quantity-controls">
                                        <button class="qty-btn" data-action="decrement" aria-label="Kurangi kuantitas">-</button>
                                        <span class="product-qty"><?= $quantity; ?></span>
                                        <button class="qty-btn" data-action="increment" aria-label="Tambah kuantitas">+</button>
                                    </div>
                                </td>
                                <td data-label="Subtotal" class="product-subtotal">
                                    <?= format_rupiah($subtotal); ?>
                                </td>
                                <td data-label="Aksi">
                                    <button class="remove-btn" aria-label="Hapus produk" title="Hapus dari keranjang">🗑️</button>
                                </td>
                            </tr>
                        <?php endif; endforeach; ?>
                    </tbody>
                </table>
                
                <div class="cart-summary">
                    <div class="total-row">
                        <span>Subtotal:</span>
                        <span><?= format_rupiah($grand_total); ?></span>
                    </div>
                    <div class="total-row">
                        <span>Pengiriman:</span>
                        <span>Belum Di Hitung</span>
                    </div>
                    <div class="total-row grand-total">
                        <span>Total:</span>
                        <span id="grand-total-display"><?= format_rupiah($grand_total); ?></span>
                    </div>
                </div>

                <div class="action-buttons">
                    <a href="koleksi.php" class="btn btn-continue">← Lanjutkan Belanja</a>
                    <a href="checkout.php" class="btn btn-checkout" id="checkout-button">
                        Lanjut ke Checkout (<?= format_rupiah($grand_total); ?>)
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </main>
    
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        // Mobile Navigation Elements
        const menuToggle = document.querySelector('.menu-toggle');
        const navLinks = document.querySelector('.nav-links');
        const closeMenu = document.querySelector('.close-menu');
        const overlay = document.querySelector('.overlay');

        // Mobile Navigation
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

        const cartBody = document.getElementById('cart-items-body');
        const checkoutButton = document.getElementById('checkout-button');
        const cartTable = document.getElementById('cart-table');

        // Fungsi untuk mengirim permintaan AJAX ke update_cart.php
        function sendUpdate(productId, action, change = null) {
            const formData = new FormData();
            formData.append('product_id', productId);
            formData.append('action', action);
            if (change) {
                formData.append('change', change);
            }

            fetch('includes/update_cart.php', {
                method: 'POST',
                body: new URLSearchParams(formData)
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Gagal memperbarui keranjang. Status: ' + response.status);
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    window.location.reload();
                } else {
                    alert('Operasi gagal: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error saat fetch update keranjang:', error);
                alert('Terjadi kesalahan koneksi atau server saat mencoba memperbarui keranjang.');
            });
        }
        
        // Event Listener untuk tombol Kuantitas (+ dan -)
        if (cartBody) {
            cartBody.addEventListener('click', (e) => {
                const btn = e.target.closest('.qty-btn');
                if (btn) {
                    const row = btn.closest('tr');
                    const productId = row.dataset.productId;
                    const actionType = btn.dataset.action;

                    sendUpdate(productId, 'update', actionType);
                }
            });

            // Event Listener untuk tombol Hapus
            cartBody.addEventListener('click', (e) => {
                const btn = e.target.closest('.remove-btn');
                if (btn) {
                    const row = btn.closest('tr');
                    const productId = row.dataset.productId;
                    
                    if (confirm(`Apakah Anda yakin ingin menghapus "${productId}" dari keranjang?`)) {
                        sendUpdate(productId, 'delete');
                    }
                }
            });
        }

        // Touch-friendly optimizations
        if (window.innerWidth <= 768) {
            const buttons = document.querySelectorAll('.qty-btn, .remove-btn, .btn');
            buttons.forEach(button => {
                button.style.minHeight = '44px';
                button.style.minWidth = '44px';
                button.style.display = 'flex';
                button.style.alignItems = 'center';
                button.style.justifyContent = 'center';
            });
        }
    });
    </script>
</body>
</html>