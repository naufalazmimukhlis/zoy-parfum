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
        }
        
        a { color: var(--color-text); text-decoration: none; transition: color 0.3s; }
        a:hover { color: var(--color-accent); }

        /* --- HEADER & NAVIGATION --- */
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

        .light-theme .header { background-color: rgba(255, 255, 255, 0.8); }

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

        .nav-icons { display: flex; align-items: center; }
        .nav-icons button, .nav-icons a {
            background: none; border: none; color: var(--color-text);
            font-size: 1.2em; cursor: pointer; margin-left: 15px;
            padding: 5px; transition: color 0.3s;
        }
        .nav-icons button:hover, .nav-icons a:hover { color: var(--color-accent); }

        .icon-sun, .icon-moon { font-size: 1.4em; }
        .hidden { display: none; }
        .rotating { animation: spin 0.5s linear; }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }

        /* --- MAIN CONTENT --- */
        main {
            flex: 1;
            padding-top: 120px; 
            max-width: 1000px;
            margin: 0 auto;
            width: 90%;
        }

        .contact-header {
            text-align: center;
            margin-bottom: 60px;
        }

        .contact-header h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 3.5em;
            color: var(--color-accent);
            margin-bottom: 10px;
        }

        .contact-header p {
            font-size: 1.1em;
            opacity: 0.8;
            max-width: 600px;
            margin: 0 auto;
        }

        .contact-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 40px;
            margin-bottom: 80px;
        }

        .contact-box {
            background-color: var(--color-card-bg);
            border: 1px solid var(--color-subtle-border);
            padding: 40px;
            border-radius: 8px;
            text-align: center;
            transition: transform 0.3s;
        }
        .contact-box:hover { transform: translateY(-5px); }

        .contact-box h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2em;
            color: var(--color-accent);
            margin-top: 0;
            margin-bottom: 25px;
        }

        .info-item { margin-bottom: 15px; font-size: 1em; }
        .info-item strong { display: block; color: var(--color-accent); margin-bottom: 5px; text-transform: uppercase; font-size: 0.8em; }

        .social-links {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 20px;
        }
        .social-links a {
            font-size: 1.5em;
            color: var(--color-text);
            transition: color 0.3s;
        }
        .social-links a:hover { color: var(--color-accent); }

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

            const loginModal = document.getElementById('login-modal');
            const showLoginBtn = document.getElementById('show-login-modal');
            const closeModalBtn = document.getElementById('close-modal');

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
            }

            const errorMessage = document.querySelector('.error-message');
            if (errorMessage) {
                loginModal.classList.remove('hidden');
            }
        });
    </script>
</body>
</html>