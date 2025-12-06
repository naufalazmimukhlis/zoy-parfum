<?php
// =================================================================================
// 1. KODE PHP: OTENTIKASI, PENGAMBILAN DATA & PENANGANAN PESAN
// =================================================================================

// MENGGABUNGKAN FILE KONEKSI DATABASE DAN MEMULAI SESSION
require_once 'db_connect.php'; 

// --- OTENTIKASI ADMIN ---
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    // Jika bukan admin, redirect ke halaman utama
    header("Location: index.php");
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
    'empty_msg' => 'Belum ada produk dalam database.'
];

// --- LOGIKA PENGAMBILAN DATA DARI DB & PENANGANAN PESAN ---
$parfum_data = [];
$status_message = ''; // Inisialisasi variabel status message

try {
    $pdo = get_pdo();

    // Mengambil SEMUA produk
    $stmt = $pdo->prepare("SELECT id, name, price, category, image_url FROM products ORDER BY id DESC"); 
    $stmt->execute();
    $parfum_data = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    // Jika ada error saat koneksi/fetching data
    $status_message = "<div class=\"alert alert-error\">Error mengambil data produk: " . htmlspecialchars($e->getMessage()) . "</div>";
    $parfum_data = [];
}

// --- PENANGANAN PESAN STATUS DARI SESI (UNTUK CRUD: TAMBAH/EDIT/HAPUS) ---
if (isset($_SESSION['message'])) {
    $type = $_SESSION['message']['type'];
    $text_msg = $_SESSION['message']['text'];
    // Tambahkan class 'alert'
    $status_message = "<div class=\"alert alert-{$type}\">{$text_msg}</div>"; 
    unset($_SESSION['message']); // Hapus pesan setelah ditampilkan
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
        /* --- VARIABLE COLORS (Sama dengan halaman depan) --- */
        :root {
            --color-text: #EAEAEA;
            --color-background: #1A1A1A;
            --color-accent: #B8860B; 
            --color-cream: #FFDEAD;
            --color-subtle-border: #333333;
            --color-card-bg: #222222;
            --color-contrast-text: #1A1A1A; 
        }

        /* --- GLOBAL STYLES --- */
        body {
            font-family: 'Montserrat', sans-serif;
            background-color: var(--color-background);
            color: var(--color-text);
            margin: 0; padding: 0;
            line-height: 1.6;
        }

        a { color: var(--color-accent); text-decoration: none; }
        a:hover { text-decoration: underline; }

        /* --- DASHBOARD LAYOUT --- */
        .dashboard-header {
            background-color: var(--color-card-bg);
            padding: 20px 40px;
            border-bottom: 1px solid var(--color-subtle-border);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .dashboard-header h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.5em;
            color: var(--color-accent);
            margin: 0;
        }

        .action-bar {
            padding: 20px 40px;
            display: flex;
            justify-content: flex-end;
            gap: 15px;
        }

        .btn {
            padding: 10px 15px;
            border-radius: 4px;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.9em;
            cursor: pointer;
            transition: opacity 0.3s;
        }
        
        .btn-primary {
            background-color: var(--color-accent);
            color: var(--color-contrast-text);
            border: none;
        }
        .btn-primary:hover { opacity: 0.9; }

        .btn-logout {
            background-color: #581616; /* Merah gelap */
            color: var(--color-text);
            border: 1px solid #7c2020;
        }
        .btn-logout:hover { background-color: #7c2020; }

        /* --- TABEL PRODUK --- */
        .product-table-container {
            padding: 20px 40px;
            max-width: 1400px;
            margin: 0 auto;
        }

        .product-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background-color: var(--color-card-bg);
            border-radius: 8px;
            overflow: hidden;
        }

        .product-table th, .product-table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid var(--color-subtle-border);
        }

        .product-table th {
            background-color: var(--color-accent);
            color: var(--color-contrast-text);
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.9em;
        }
        
        .product-table tr:hover {
            background-color: rgba(255, 255, 255, 0.05);
        }

        .product-table td.actions a {
            margin-right: 10px;
            text-transform: uppercase;
            font-weight: 600;
            font-size: 0.85em;
        }

        .product-image {
            width: 50px;
            height: 50px;
            object-fit: contain;
            border-radius: 4px;
            border: 1px solid var(--color-subtle-border);
        }

        .empty-state {
            text-align: center;
            padding: 50px;
            opacity: 0.7;
        }

        /* --- PESAN STATUS (ALERTS) --- */
        .alert {
            padding: 15px;
            margin: 15px 40px; /* Memberi jarak di bagian kiri dan kanan */
            border-radius: 4px;
            font-weight: 600;
            line-height: 1.4;
        }
        .alert-success {
            background-color: #1a4d1a; /* Hijau gelap */
            color: #ccffcc;
            border: 1px solid #285e28;
        }
        .alert-error {
            background-color: #4d1a1a; /* Merah gelap */
            color: #ffcccc;
            border: 1px solid #5e2828;
        }
    </style>
</head>
<body> 

    <header class="dashboard-header">
        <h1><?= $text['header'] ?></h1>
        <a href="logout.php" class="btn btn-logout"><?= $text['logout_btn'] ?></a>
    </header>

    <?= $status_message ?> 

    <div class="action-bar">
        <a href="add_product.php" class="btn btn-primary"><?= $text['add_btn'] ?></a>
    </div>

    <section class="product-table-container">
        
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
                    <td><img src="<?= htmlspecialchars($product['image_url']) ?>" alt="Gambar Produk" class="product-image"></td>
                    <td><?= htmlspecialchars($product['name']) ?></td>
                    <td>Rp<?= number_format($product['price'], 0, ',', '.') ?></td>
                    <td><?= htmlspecialchars($product['category']) ?></td>
                    <td class="actions">
                        <a href="edit_product.php?id=<?= $product['id'] ?>"><?= $text['action_edit'] ?></a>
                        
                        <form method="POST" action="delete_product.php" style="display:inline;" onsubmit="return confirm('Anda yakin ingin menghapus produk <?= htmlspecialchars($product['name']) ?>?');">
                            <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                            <button type="submit" class="btn" style="background: none; color: #ff6666; border: none; padding: 0; font-size: 0.85em; font-weight: 600; text-transform: uppercase;">
                                <?= $text['action_delete'] ?>
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </section>
</body>
</html>