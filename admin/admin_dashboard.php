<?php
// =================================================================================
// 1. KODE PHP: OTENTIKASI, PENGAMBILAN DATA & PENANGANAN PESAN
// =================================================================================

// ⚠️ PENTING: Memulai Session (agar $_SESSION dapat digunakan)
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// MENGGABUNGKAN FILE KONEKSI DATABASE - Sesuai Struktur: config/db_connect.php
require_once '../config/db_connect.php'; 
$pdo = get_pdo();
// --- OTENTIKASI ADMIN ---
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    // Jika bukan admin, redirect ke halaman utama di root
    header("Location: ../index.php");
    exit();
}

// --- TEXT LOKALISASI SEDERHANA UNTUK DASHBOARD ---
$text = [
    'title' => 'Admin Dashboard | ZOY PARFUM',
    'header' => 'MANAJEMEN PRODUK',
    'add_btn' => '+ Tambah Produk Baru',
    'logout_btn' => 'Logout',
    'table_id' => 'ID',
    'table_name' => 'Nama Produk',
    'table_price' => 'Harga',
    'table_category' => 'Kategori',
    'table_actions' => 'Aksi',
    'action_edit' => 'Edit',
    'action_delete' => 'Hapus',
    'empty_msg' => 'Belum ada produk dalam database.',
    'back_store' => '← Kembali ke Toko',
    'confirm_delete' => 'Anda yakin ingin menghapus produk ini?'
];

// --- LOGIKA PENGAMBILAN DATA DARI DB & PENANGANAN PESAN ---
$parfum_data = [];
$status_message = ''; 

try {
    $pdo = get_pdo();

    // Mengambil SEMUA produk
    $stmt = $pdo->prepare("SELECT id, name, price, category, image_url FROM products ORDER BY id DESC"); 
    $stmt->execute();
    $parfum_data = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    $status_message = "<div class=\"alert alert-error\">Error mengambil data produk: " . htmlspecialchars($e->getMessage()) . "</div>";
    $parfum_data = [];
}

// --- PENANGANAN PESAN STATUS DARI SESI ---
if (isset($_SESSION['message'])) {
    $type = $_SESSION['message']['type'];
    $text_msg = $_SESSION['message']['text'];
    $status_message = "<div class=\"alert alert-{$type}\">{$text_msg}</div>"; 
    unset($_SESSION['message']); 
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $text['title'] ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600&family=Montserrat:wght@400;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --color-text: #EAEAEA;
            --color-background: #1A1A1A;
            --color-accent: #B8860B; 
            --color-cream: #FFDEAD;
            --color-subtle-border: #333333;
            --color-card-bg: #222222;
            --color-contrast-text: #1A1A1A; 
            --color-danger: #ff6666;
            --color-success: #ccffcc;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background-color: var(--color-background);
            color: var(--color-text);
            margin: 0; 
            padding: 0;
            line-height: 1.6;
            overflow-x: hidden;
        }

        a { 
            color: var(--color-accent); 
            text-decoration: none; 
            transition: color 0.3s;
        }
        
        a:hover { 
            color: var(--color-cream); 
            text-decoration: underline; 
        }

        /* --- RESPONSIVE HEADER --- */
        .dashboard-header {
            background-color: var(--color-card-bg);
            padding: 15px 20px;
            border-bottom: 1px solid var(--color-subtle-border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        @media (min-width: 768px) {
            .dashboard-header {
                padding: 20px 40px;
            }
        }
        
        .dashboard-header h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.8em;
            color: var(--color-accent);
            margin: 0;
            flex: 1;
            min-width: 200px;
        }

        @media (min-width: 768px) {
            .dashboard-header h1 {
                font-size: 2.5em;
            }
        }

        /* --- RESPONSIVE ACTION BAR --- */
        .action-bar {
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            border-bottom: 1px solid var(--color-subtle-border);
            background-color: rgba(34, 34, 34, 0.5);
        }

        @media (min-width: 768px) {
            .action-bar {
                padding: 20px 40px;
            }
        }

        .back-link {
            color: var(--color-cream);
            font-weight: 600;
            font-size: 0.9em;
        }

        .btn {
            padding: 10px 20px;
            border-radius: 4px;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85em;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-block;
            text-align: center;
            white-space: nowrap;
            border: none;
            font-family: 'Montserrat', sans-serif;
        }

        @media (min-width: 768px) {
            .btn {
                font-size: 0.9em;
                padding: 10px 25px;
            }
        }
        
        .btn-primary {
            background-color: var(--color-accent);
            color: var(--color-contrast-text);
        }
        
        .btn-primary:hover { 
            opacity: 0.9; 
            text-decoration: none; 
            transform: translateY(-2px);
        }

        .btn-logout {
            background-color: #581616;
            color: var(--color-text);
            border: 1px solid #7c2020;
            font-size: 0.85em;
            padding: 8px 15px;
        }

        @media (min-width: 768px) {
            .btn-logout {
                font-size: 0.9em;
                padding: 10px 20px;
            }
        }
        
        .btn-logout:hover { 
            background-color: #7c2020; 
            text-decoration: none; 
        }

        /* --- RESPONSIVE TABLE CONTAINER --- */
        .product-table-container {
            padding: 15px 10px;
            width: 100%;
            margin: 0 auto;
            overflow-x: auto;
        }

        @media (min-width: 768px) {
            .product-table-container {
                padding: 20px 20px;
                max-width: 1400px;
            }
        }

        @media (min-width: 1200px) {
            .product-table-container {
                padding: 20px 40px;
            }
        }

        /* --- RESPONSIVE TABLE --- */
        .product-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            background-color: var(--color-card-bg);
            border-radius: 8px;
            overflow: hidden;
            min-width: 700px; /* Minimum width untuk mobile scroll */
        }

        @media (min-width: 768px) {
            .product-table {
                min-width: 0;
                margin-top: 20px;
            }
        }

        .product-table th, .product-table td {
            padding: 10px 8px;
            text-align: left;
            border-bottom: 1px solid var(--color-subtle-border);
        }

        @media (min-width: 768px) {
            .product-table th, .product-table td {
                padding: 12px 15px;
            }
        }

        .product-table th {
            background-color: var(--color-accent);
            color: var(--color-contrast-text);
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.8em;
            white-space: nowrap;
        }

        @media (min-width: 768px) {
            .product-table th {
                font-size: 0.9em;
            }
        }
        
        .product-table tr:hover {
            background-color: rgba(255, 255, 255, 0.05);
        }

        .product-table td.actions {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        @media (min-width: 768px) {
            .product-table td.actions {
                flex-direction: row;
                align-items: center;
                gap: 10px;
            }
        }

        .product-table td.actions a {
            text-transform: uppercase;
            font-weight: 600;
            font-size: 0.8em;
            padding: 5px 10px;
            background-color: rgba(184, 134, 11, 0.1);
            border-radius: 4px;
            display: inline-block;
            text-align: center;
        }

        @media (min-width: 768px) {
            .product-table td.actions a {
                font-size: 0.85em;
                padding: 5px 15px;
            }
        }

        .product-table td.actions a:hover {
            background-color: rgba(184, 134, 11, 0.2);
            text-decoration: none;
        }

        .product-image {
            width: 40px;
            height: 40px;
            object-fit: cover;
            border-radius: 4px;
            border: 1px solid var(--color-subtle-border);
        }

        @media (min-width: 768px) {
            .product-image {
                width: 50px;
                height: 50px;
            }
        }

        .price-cell {
            font-weight: 600;
            color: var(--color-accent);
            white-space: nowrap;
        }

        .category-cell {
            text-transform: uppercase;
            font-size: 0.8em;
            letter-spacing: 0.5px;
            background-color: rgba(184, 134, 11, 0.1);
            padding: 3px 8px;
            border-radius: 12px;
            display: inline-block;
        }

        /* Delete Button Styling */
        .delete-form {
            display: inline;
        }

        .btn-delete {
            background: none;
            color: var(--color-danger);
            border: 1px solid var(--color-danger);
            padding: 5px 10px;
            font-size: 0.8em;
            font-weight: 600;
            text-transform: uppercase;
            cursor: pointer;
            border-radius: 4px;
            transition: all 0.3s;
            font-family: 'Montserrat', sans-serif;
            display: inline-block;
            text-align: center;
            width: 100%;
        }

        @media (min-width: 768px) {
            .btn-delete {
                width: auto;
                padding: 5px 15px;
                font-size: 0.85em;
            }
        }

        .btn-delete:hover {
            background-color: rgba(255, 102, 102, 0.1);
            text-decoration: none;
        }

        /* --- EMPTY STATE --- */
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            opacity: 0.7;
            font-size: 1em;
            background-color: var(--color-card-bg);
            border-radius: 8px;
            margin: 20px auto;
            max-width: 500px;
        }

        @media (min-width: 768px) {
            .empty-state {
                padding: 50px;
                font-size: 1.1em;
            }
        }

        /* --- ALERT MESSAGES --- */
        .alert {
            padding: 12px 15px;
            margin: 15px 10px;
            border-radius: 4px;
            font-weight: 600;
            line-height: 1.4;
            font-size: 0.9em;
        }

        @media (min-width: 768px) {
            .alert {
                padding: 15px;
                margin: 15px 20px;
                font-size: 1em;
            }
        }

        @media (min-width: 1200px) {
            .alert {
                margin: 15px 40px;
            }
        }

        .alert-success {
            background-color: #1a4d1a;
            color: var(--color-success);
            border: 1px solid #285e28;
        }
        
        .alert-error {
            background-color: #4d1a1a;
            color: #ffcccc;
            border: 1px solid #5e2828;
        }

        /* --- MOBILE OPTIMIZATIONS --- */
        .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch; /* Smooth scrolling di iOS */
        }

        /* Untuk layar sangat kecil */
        @media (max-width: 480px) {
            .dashboard-header h1 {
                font-size: 1.5em;
                text-align: center;
                flex-basis: 100%;
                order: 1;
            }
            
            .dashboard-header .btn-logout {
                order: 2;
                margin: 0 auto;
            }
            
            .action-bar {
                flex-direction: column;
                align-items: stretch;
                gap: 10px;
            }
            
            .action-bar .back-link {
                text-align: center;
            }
            
            .action-bar .btn-primary {
                width: 100%;
            }
            
            .product-table th, 
            .product-table td {
                padding: 8px 5px;
                font-size: 0.85em;
            }
            
            .product-table td.actions a,
            .btn-delete {
                font-size: 0.75em;
                padding: 4px 8px;
            }
        }

        /* Tablet optimization */
        @media (min-width: 481px) and (max-width: 767px) {
            .product-table-container {
                padding: 15px;
            }
            
            .product-table th, 
            .product-table td {
                padding: 10px 8px;
                font-size: 0.9em;
            }
            
            .product-image {
                width: 45px;
                height: 45px;
            }
        }
    </style>
</head>
<body> 

    <header class="dashboard-header">
        <h1><?= $text['header'] ?></h1>
        <a href="../includes/logout.php" class="btn btn-logout"><?= $text['logout_btn'] ?></a>
    </header>

    <?= $status_message ?> 

    <div class="action-bar">
        <a href="../index.php" class="back-link"><?= $text['back_store'] ?></a>
        <a href="add_product.php" class="btn btn-primary"><?= $text['add_btn'] ?></a>
    </div>

    <section class="product-table-container">
        <div class="table-responsive">
            <?php if (empty($parfum_data)): ?>
                <p class="empty-state"><?= $text['empty_msg'] ?></p>
            <?php else: ?>
            <table class="product-table">
                <thead>
                    <tr>
                        <th><?= $text['table_id'] ?></th>
                        <th>Gambar</th>
                        <th><?= $text['table_name'] ?></th>
                        <th><?= $text['table_price'] ?></th>
                        <th><?= $text['table_category'] ?></th>
                        <th><?= $text['table_actions'] ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($parfum_data as $product): ?>
                    <tr>
                        <td><?= htmlspecialchars($product['id']) ?></td>
                        <td>
                            <img src="../<?= htmlspecialchars($product['image_url']) ?>" alt="Gambar Produk" class="product-image" loading="lazy">
                        </td>
                        <td><?= htmlspecialchars($product['name']) ?></td>
                        <td class="price-cell">Rp<?= number_format($product['price'], 0, ',', '.') ?></td>
                        <td><span class="category-cell"><?= htmlspecialchars($product['category']) ?></span></td>
                        <td class="actions">
                            <a href="edit_product.php?id=<?= $product['id'] ?>"><?= $text['action_edit'] ?></a>
                            
                            <form method="POST" action="delete_product.php" class="delete-form" onsubmit="return confirm('<?= $text['confirm_delete'] ?>');">
                                <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                                <button type="submit" class="btn-delete">
                                    <?= $text['action_delete'] ?>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>
        </div>
    </section>

    <script>
    // Untuk touch-friendly di mobile
    document.addEventListener('DOMContentLoaded', function() {
        // Meningkatkan ukuran touch target untuk tombol di mobile
        if (window.innerWidth <= 768) {
            const buttons = document.querySelectorAll('.btn, .btn-delete, .product-table td.actions a');
            buttons.forEach(button => {
                button.style.minHeight = '44px';
                button.style.display = 'flex';
                button.style.alignItems = 'center';
                button.style.justifyContent = 'center';
            });
        }

        // Smooth scrolling untuk table di mobile
        const tableContainer = document.querySelector('.table-responsive');
        if (tableContainer && window.innerWidth <= 768) {
            tableContainer.style.overflowX = 'auto';
            tableContainer.style.WebkitOverflowScrolling = 'touch';
        }
    });
    </script>
</body>
</html>