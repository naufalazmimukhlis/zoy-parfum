<?php
// =================================================================================
// 1. KODE PHP: KONEKSI DATABASE & DEFINISI DATA STATIS
// =================================================================================

// MENGGABUNGKAN FILE KONEKSI DATABASE DAN MEMULAI SESSION
// 🛠️ PENYESUAIAN STRUKTUR: folder config/
require_once 'config/db_connect.php'; 
$pdo = get_pdo();
// --- FUNGSI DETEKSI LOKALISASI SEDERHANA ---
function detect_language() {
    return 'id'; 
}

$lang = detect_language();

// --- DATA KONTAK ---
// Ganti nilai '#' dengan URL profil Anda yang sebenarnya
$kontak_data = [
    "email" => "zoyparfum331@gmail.com.com",
    "telepon" => "+62 851-8522-4133",
    "alamat" => "Jl. Bougenville PIYUNGAN, KAB. BANTUL, DI YOGYAKARTA, ID 55792",
];

// --- TEXT LOKALISASI ---
$text = [
    'id' => [
        'title' => 'Kontak Kami | ZOY PARFUM',
        'logo' => 'ZOY PARFUM',
        'nav_col' => 'Koleksi',
        'nav_exc' => 'Eksklusif',
        'nav_cont' => 'Kontak',
        'h1' => 'Hubungi Kami',
        'p_intro' => 'Kami di sini untuk membantu Anda menemukan wewangian yang sempurna atau menjawab pertanyaan apa pun tentang koleksi kami.',
        'sec_info' => 'Informasi Kontak',
        'sec_address' => 'Butik Kami',
        'menu_toggle' => 'Toggle Menu',
        'close' => 'Tutup'
    ],
    'en' => [
        'title' => 'Contact Us | ZOY PARFUM',
        'logo' => 'ZOY PARFUM',
        'nav_col' => 'Collection',
        'nav_exc' => 'Exclusive',
        'nav_cont' => 'Contact',
        'h1' => 'Get in Touch',
        'p_intro' => 'We are here to help you find your perfect scent or answer any questions you may have about our collection.',
        'sec_info' => 'Contact Information',
        'sec_address' => 'Our Boutique',
        'menu_toggle' => 'Toggle Menu',
        'close' => 'Close'
    ]
];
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
            margin: 0;
            padding: 0;
            transition: background-color 0.5s, color 0.5s;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            overflow-x: hidden;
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

        /* Mobile Navigation */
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
        .nav-links a[href="kontak.php"] {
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
            
            .nav-links a[href="kontak.php"] {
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

        .icon-sun, .icon-moon { 
            font-size: 1.4em; 
        }
        
        .hidden { 
            display: none !important; 
        }
        
        .rotating { 
            animation: spin 0.5s linear; 
        }
        
        @keyframes spin { 
            0% { transform: rotate(0deg); } 
            100% { transform: rotate(360deg); } 
        }

        /* --- RESPONSIVE MAIN CONTENT --- */
        main {
            flex: 1;
            padding-top: 80px;
            max-width: 1000px;
            margin: 0 auto;
            width: 90%;
            box-sizing: border-box;
        }

        @media (min-width: 768px) {
            main {
                padding-top: 120px;
            }
        }

        .contact-header {
            text-align: center;
            margin-bottom: 40px;
            padding: 0 20px;
        }

        @media (min-width: 768px) {
            .contact-header {
                margin-bottom: 60px;
                padding: 0;
            }
        }

        .contact-header h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.5em;
            color: var(--color-accent);
            margin-bottom: 15px;
            line-height: 1.2;
        }

        @media (min-width: 768px) {
            .contact-header h1 {
                font-size: 3.5em;
                margin-bottom: 10px;
            }
        }

        .contact-header p {
            font-size: 1em;
            opacity: 0.8;
            max-width: 600px;
            margin: 0 auto;
            line-height: 1.6;
        }

        @media (min-width: 768px) {
            .contact-header p {
                font-size: 1.1em;
            }
        }

        .contact-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 30px;
            margin-bottom: 60px;
            padding: 0 20px;
        }

        @media (min-width: 768px) {
            .contact-grid {
                grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
                gap: 40px;
                margin-bottom: 80px;
                padding: 0;
            }
        }

        .contact-box {
            background-color: var(--color-card-bg);
            border: 1px solid var(--color-subtle-border);
            padding: 30px 25px;
            border-radius: 8px;
            text-align: center;
            transition: transform 0.3s, box-shadow 0.3s;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        @media (min-width: 768px) {
            .contact-box {
                padding: 40px;
            }
        }
        
        .contact-box:hover { 
            transform: translateY(-5px); 
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }

        .contact-box h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.8em;
            color: var(--color-accent);
            margin-top: 0;
            margin-bottom: 20px;
            line-height: 1.3;
        }

        @media (min-width: 768px) {
            .contact-box h2 {
                font-size: 2em;
                margin-bottom: 25px;
            }
        }

        .info-item { 
            margin-bottom: 20px; 
            font-size: 0.95em;
            line-height: 1.6;
        }

        @media (min-width: 768px) {
            .info-item { 
                font-size: 1em;
            }
        }

        .info-item strong { 
            display: block; 
            color: var(--color-accent); 
            margin-bottom: 8px; 
            text-transform: uppercase; 
            font-size: 0.8em;
            letter-spacing: 0.5px;
        }

        .info-item a {
            word-break: break-all;
            display: inline-block;
            padding: 2px 0;
        }

        .info-item p {
            margin: 0;
            line-height: 1.6;
        }

        .social-links {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 25px;
        }

        .social-links a {
            font-size: 1.3em;
            color: var(--color-text);
            transition: color 0.3s, transform 0.3s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: rgba(255,255,255,0.05);
        }

        @media (min-width: 768px) {
            .social-links a {
                font-size: 1.5em;
            }
        }

        .social-links a:hover { 
            color: var(--color-accent); 
            transform: scale(1.1);
            background-color: rgba(184, 134, 11, 0.1);
        }

        /* --- RESPONSIVE FOOTER --- */
        .footer {
            text-align: center;
            padding: 30px 20px;
            border-top: 1px solid var(--color-subtle-border);
            opacity: 0.7;
            font-size: 0.85em;
            margin-top: 20px;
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
        
        .modal-overlay.hidden { 
            display: none; 
        }
        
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
        
        .form-group { 
            margin-bottom: 15px; 
        }
        
        .form-group label { 
            display: block; 
            margin-bottom: 8px; 
            font-size: 0.9em; 
            opacity: 0.8; 
        }
        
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
                <a href="admin/admin_dashboard.php" title="Dashboard Admin"><span style="font-size: 1.2em; color: var(--color-accent);">👑</span></a>
                <a href="includes/logout.php" title="Logout"><span style="font-size: 1.2em;">🚪</span></a>
            <?php else: ?>
                <button id="show-login-modal" title="Login Admin"><span style="font-size: 1.2em;">👤</span></button>
            <?php endif; ?>
        </div>
    </header>

    <main>
        <div class="contact-header">
            <h1><?= $text[$lang]['h1'] ?></h1>
            <p><?= $text[$lang]['p_intro'] ?></p>
        </div>

        <div class="contact-grid">
            <div class="contact-box">
                <h2><?= $text[$lang]['sec_info'] ?></h2>
                <div class="info-item">
                    <strong>Email</strong>
                    <a href="mailto:<?= $kontak_data['email'] ?>"><?= $kontak_data['email'] ?></a>
                </div>
                <div class="info-item">
                    <strong>WhatsApp / Telepon</strong>
                    <a href="tel:<?= str_replace(' ', '', $kontak_data['telepon']) ?>"><?= $kontak_data['telepon'] ?></a>
                </div>
            </div>

            <div class="contact-box">
                <h2><?= $text[$lang]['sec_address'] ?></h2>
                <div class="info-item">
                    <strong>Alamat</strong>
                    <p><?= $kontak_data['alamat'] ?></p>
                </div>
            </div>

        </div>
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
            
            // Mobile Navigation Elements
            const menuToggle = document.querySelector('.menu-toggle');
            const navLinks = document.querySelector('.nav-links');
            const closeMenu = document.querySelector('.close-menu');
            const overlay = document.querySelector('.overlay');

            const loginModal = document.getElementById('login-modal');
            const showLoginBtn = document.getElementById('show-login-modal');
            const closeModalBtn = document.getElementById('close-modal');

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

            function updateIcons(isLight) {
                if (isLight) { 
                    iconMoon.classList.add('hidden'); 
                    iconSun.classList.remove('hidden'); 
                } else { 
                    iconMoon.classList.remove('hidden'); 
                    iconSun.classList.add('hidden'); 
                }
            }

            function toggleTheme() {
                themeToggle.classList.add('rotating');
                setTimeout(() => { themeToggle.classList.remove('rotating'); }, 500);
                body.classList.toggle('light-theme');
                const isLight = body.classList.contains('light-theme');
                updateIcons(isLight);
                localStorage.setItem('theme', isLight ? 'light' : 'dark');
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
            }

            const errorMessage = document.querySelector('.error-message');
            if (errorMessage) {
                loginModal.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            }
        });
    </script>
</body>
</html>