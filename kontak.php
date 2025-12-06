<?php
// =================================================================================
// 1. KODE PHP: KONEKSI DATABASE & DEFINISI DATA STATIS
// =================================================================================

// MENGGABUNGKAN FILE KONEKSI DATABASE DAN MEMULAI SESSION
require_once 'db_connect.php'; 

// --- FUNGSI DETEKSI LOKALISASI SEDERHANA ---
function detect_language() {
    return 'id'; 
}

$lang = detect_language();

// --- DATA KONTAK ---
// Ganti nilai '#' dengan URL profil Anda yang sebenarnya
$kontak_data = [
    "email" => "halo@parfummewah.com",
    "telepon" => "+62 812-3456-7890",
    "x" => "https://x.com/parfummewah",
    "instagram" => "https://instagram.com/parfummewah_official",
    "shopee" => "https://shopee.co.id/parfummewahstore",
    "alamat" => "Jl. Wewangian No. 10, Jakarta Pusat, 10110",
];

// --- TEXT LOKALISASI ---
$text = [
    'id' => [
        'title' => 'Kontak Kami | ZOY PARFUM',
        'logo' => 'ZOY PARFUM',
        'nav_col' => 'Koleksi',
        'nav_exc' => 'Eksklusif',
        'nav_con' => 'Kontak',
        'header_h1' => 'HUBUNGI KAMI',
        'header_p' => 'Kami siap melayani Anda. Kirimkan pertanyaan atau saran Anda kepada kami.',
        'form_name' => 'Nama Lengkap',
        'form_email' => 'Alamat Email',
        'form_message' => 'Pesan Anda',
        'form_submit' => 'Kirim Pesan',
        'section_social' => 'Media Sosial & Marketplace',
        'section_contact' => 'Informasi Kontak',
    ],
    // ... Tambahkan 'en' jika diperlukan
];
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

        /* --- GLOBAL & ANIMASI --- */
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
            display: flex; justify-content: space-between; align-items: center;
            padding: 20px 40px; position: sticky; top: 0; width: 100%;
            box-sizing: border-box; z-index: 1000;
            background-color: rgba(26, 26, 26, 0.95); 
            backdrop-filter: blur(5px);
            border-bottom: 1px solid var(--color-subtle-border);
        }

        .light-theme .header {
             background-color: rgba(255, 255, 255, 0.95);
        }

        .logo h1 {
            font-family: 'Cormorant Garamond', serif; font-size: 2.2em;
            font-weight: 600; color: var(--color-accent); margin: 0;
        }

        .nav-links a {
            margin: 0 15px; font-weight: 400; text-transform: uppercase;
            letter-spacing: 1px; font-size: 0.9em;
        }
        
        .nav-links a[href="kontak.php"] {
            color: var(--color-accent); font-weight: 600;
            border-bottom: 2px solid var(--color-accent); padding-bottom: 2px;
        }

        .nav-icons { display: flex; align-items: center; }
        .nav-icons button, .nav-icons a {
            background: none; border: none; color: var(--color-text);
            font-size: 1.2em; cursor: pointer; margin-left: 15px;
            padding: 5px; transition: color 0.3s;
        }
        
        .nav-icons button:hover, .nav-icons a:hover { color: var(--color-accent); }

        /* --- MAIN CONTENT KHUSUS KONTAK --- */
        .page-header {
            padding: 100px 40px 50px;
            background-color: var(--color-sidebar-bg);
            text-align: center;
            border-bottom: 1px solid var(--color-subtle-border);
        }
        .page-header h1 {
            font-family: 'Cormorant Garamond', serif; font-size: 3.5em;
            font-weight: 600; color: var(--color-accent); margin-bottom: 10px;
        }
        .page-header p { font-size: 1.1em; opacity: 0.8; }

        .contact-container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 0 40px;
            display: flex;
            gap: 40px;
            justify-content: space-between;
        }

        .contact-form, .contact-info {
            width: 50%;
        }

        .contact-form h2, .contact-info h2 {
            font-family: 'Cormorant Garamond', serif; font-size: 2em;
            color: var(--color-accent); margin-top: 0; margin-bottom: 25px;
        }
        
        /* Form Styling */
        .form-group { margin-bottom: 20px; }
        .form-group label {
            display: block; font-size: 0.9em; margin-bottom: 8px; opacity: 0.8;
        }
        .form-group input[type="text"],
        .form-group input[type="email"],
        .form-group textarea {
            width: 100%; padding: 12px; border: 1px solid var(--color-subtle-border);
            border-radius: 4px; background-color: var(--color-card-bg);
            color: var(--color-text); box-sizing: border-box;
            font-family: 'Montserrat', sans-serif; font-size: 1em;
        }
        .form-group textarea { resize: vertical; min-height: 150px; }

        .btn-submit {
            padding: 12px 30px; background-color: var(--color-accent);
            color: var(--color-contrast-text); border: none;
            font-size: 1em; cursor: pointer; text-transform: uppercase;
            font-weight: 600; transition: background-color 0.3s;
        }
        .btn-submit:hover { background-color: var(--color-cream); }

        /* Info Styling */
        .info-item {
            display: flex; align-items: center; margin-bottom: 15px;
        }
        .info-item span {
            font-size: 1.2em; margin-right: 15px; color: var(--color-accent);
        }
        .info-item p { margin: 0; font-size: 1em; opacity: 0.9; }

        .social-links a {
            display: inline-block; font-size: 1.5em; margin-right: 20px;
            color: var(--color-text);
        }
        .social-links a:hover { color: var(--color-accent); }

        /* --- FOOTER --- */
        .footer {
            text-align: center; padding: 40px 20px;
            border-top: 1px solid var(--color-subtle-border);
            opacity: 0.7; font-size: 0.9em; margin-top: 40px;
        }
        
        /* --- MODAL LOGIN CSS (Sama dengan sebelumnya) --- */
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

        .login-form-group { margin-bottom: 15px; }
        .login-form-group label { display: block; margin-bottom: 5px; font-size: 0.9em; opacity: 0.8; }
        .login-form-group input {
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
        
        <div class="contact-container">
            <div class="contact-form">
                <h2>Kirimkan Pesan</h2>
                <form action="#" method="POST" onsubmit="alert('Pesan Anda telah dikirim! (Simulasi)'); return false;">
                    <div class="form-group">
                        <label for="name"><?= $text[$lang]['form_name'] ?>:</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    <div class="form-group">
                        <label for="email"><?= $text[$lang]['form_email'] ?>:</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label for="message"><?= $text[$lang]['form_message'] ?>:</label>
                        <textarea id="message" name="message" rows="6" required></textarea>
                    </div>
                    <button type="submit" class="btn-submit"><?= $text[$lang]['form_submit'] ?></button>
                </form>
            </div>

            <div class="contact-info">
                <h2><?= $text[$lang]['section_contact'] ?></h2>
                <div class="info-item">
                    <span>📧</span>
                    <p><?= htmlspecialchars($kontak_data['email']) ?></p>
                </div>
                <div class="info-item">
                    <span>📞</span>
                    <p><?= htmlspecialchars($kontak_data['telepon']) ?></p>
                </div>
                <div class="info-item">
                    <span>📍</span>
                    <p><?= htmlspecialchars($kontak_data['alamat']) ?></p>
                </div>
                
                <h2 style="margin-top: 40px;"><?= $text[$lang]['section_social'] ?></h2>
                <div class="social-links">
                    <a href="<?= htmlspecialchars($kontak_data['instagram']) ?>" target="_blank" aria-label="Instagram">📸</a>
                    <a href="<?= htmlspecialchars($kontak_data['x']) ?>" target="_blank" aria-label="Twitter/X">🐦</a>
                    <a href="<?= htmlspecialchars($kontak_data['shopee']) ?>" target="_blank" aria-label="Shopee">🛍️</a>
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
            
            <form action="login_handler.php" method="POST">
                <div class="login-form-group">
                    <label for="username">Username:</label>
                    <input type="text" id="username" name="username" required>
                </div>
                <div class="login-form-group">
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

            function toggleTheme() {
                themeToggle.classList.add('rotating');
                setTimeout(() => { themeToggle.classList.remove('rotating'); }, 500);

                body.classList.toggle('light-theme');
                const isLight = body.classList.contains('light-theme');
                
                updateIcons(isLight);
                localStorage.setItem('theme', isLight ? 'light' : 'dark');
            }

            // Terapkan tema yang tersimpan saat memuat halaman
            const savedTheme = localStorage.getItem('theme');
            const isLightInitial = (savedTheme === 'light');
            
            if (isLightInitial) { 
                body.classList.add('light-theme'); 
                updateIcons(true); 
            } else { 
                body.classList.remove('light-theme'); 
                updateIcons(false); 
            }
            
            themeToggle.addEventListener('click', toggleTheme);

            // --- FUNGSI MODAL LOGIN ---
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

            // Cek apakah ada pesan error dan tampilkan modal jika ada
            const errorMessage = document.querySelector('.error-message');
            if (errorMessage) {
                loginModal.classList.remove('hidden');
            }
        });
    </script>
</body>
</html>