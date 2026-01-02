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
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600&display=swap" rel="stylesheet">
    
    <style>
        /* ====================================================== */
        /* --- CSS UTAMA & HEADER (Dari Koleksi/Eksklusif) --- */
        /* ====================================================== */
        :root {
            --color-primary: #333;
            --color-accent: #8B4513; 
            --color-cream: #F5DEB3; 
            --color-background: #f4f4f9;
            --color-light: #fff;
        }
        body { font-family: 'Montserrat', sans-serif; margin: 0; background-color: var(--color-background); color: var(--color-primary); }
        header {
            background-color: var(--color-primary);
            color: var(--color-light);
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .logo {
            font-size: 1.8em;
            font-weight: bold;
            color: var(--color-cream);
        }
        nav a {
            color: var(--color-light);
            text-decoration: none;
            margin-left: 20px;
            font-weight: 500;
            transition: color 0.3s;
        }
        nav a:hover {
            color: var(--color-cream);
        }
        .nav-icons a {
            color: white; 
            font-size: 1.2em; 
            margin-left: 15px;
            text-decoration: none;
        }
        /* ====================================================== */
        /* --- CSS Keranjang --- */
        /* ====================================================== */

        .container { max-width: 950px; margin: 40px auto; background: white; padding: 25px; border-radius: 8px; box-shadow: 0 0 15px rgba(0,0,0,0.1); }
        h1 { text-align: center; color: var(--color-accent); margin-bottom: 30px; }
        .cart-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; vertical-align: middle; }
        th { background-color: #f8f8f8; font-weight: 600; }
        .product-notes { font-size: 0.8em; color: #666; margin-top: 5px; }

        .cart-summary {
            margin-top: 20px;
            padding: 15px;
            border-top: 2px solid var(--color-accent);
            background-color: #f9f9f9;
            border-radius: 0 0 8px 8px;
        }
        .total-row {
            display: flex;
            justify-content: space-between;
            font-size: 1.2em;
            font-weight: bold;
            color: var(--color-primary);
        }
        
        .checkout-btn { 
            display: block; 
            width: 100%; 
            padding: 15px; 
            margin-top: 10px; 
            text-align: center; 
            background-color: var(--color-accent); 
            color: white; 
            text-decoration: none; 
            border-radius: 5px; 
            font-weight: bold; 
            transition: background-color 0.3s; 
        }
        .checkout-btn:hover { background-color: #7B3E12; }
        
        /* CSS untuk Tombol Kuantitas */
        .quantity-controls {
            display: flex;
            align-items: center;
            gap: 5px;
            max-width: 120px;
            margin: 0 auto;
        }
        .quantity-controls button {
            background: #f0f0f0;
            border: 1px solid #ccc;
            padding: 5px 10px;
            cursor: pointer;
            font-weight: bold;
            font-size: 1em;
            width: 30px;
            height: 30px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 4px;
            transition: background-color 0.2s;
        }
        .quantity-controls button:hover {
            background-color: #ddd;
        }
        .quantity-controls span {
            font-weight: 600;
            width: 30px;
            text-align: center;
        }

        /* CSS untuk Tombol Hapus */
        .remove-btn {
            background: none;
            border: none;
            color: red;
            cursor: pointer;
            font-size: 1.2em;
            margin-left: 0; /* Ubah dari 10px ke 0 karena sudah di kolom sendiri */
            transition: opacity 0.2s;
        }
        .remove-btn:hover {
            opacity: 0.7;
        }
        
/* ====================================================== */
/* --- MEDIA QUERY UNTUK LAYAR MOBILE (Max 768px) --- */
/* ====================================================== */
@media (max-width: 768px) {
    /* Header Mobile */
    header {
        padding: 10px 15px;
    }
    nav {
        display: none; /* Sembunyikan nav utama di mobile */
    }
    .logo {
        font-size: 1.5em;
    }
    .nav-icons a {
        margin-left: 10px;
    }

    /* Cart Content Mobile */
    .container {
        margin: 10px;
        padding: 15px;
    }
    .cart-table {
        /* Sembunyikan header tabel di mobile */
        display: block; 
    }
    .cart-table thead {
        display: none; 
    }
    /* Ubah setiap baris menjadi block/kartu */
    .cart-table tbody, .cart-table tr {
        display: block;
        border: 1px solid #ddd;
        margin-bottom: 15px;
        border-radius: 4px;
    }
    .cart-table td {
        display: block;
        text-align: right !important; /* Rata kanan nilai */
        border: none;
        padding: 8px 10px;
        position: relative;
    }
    /* Tambahkan label virtual untuk sel tabel */
    .cart-table td::before {
        content: attr(data-label);
        position: absolute;
        left: 10px;
        font-weight: bold;
        color: #555;
    }
    /* Kuantitas di tengah */
    td[data-label="Kuantitas"] {
        text-align: center !important;
    }
    /* Aksi di tengah */
    td[data-label="Aksi"] {
        text-align: center !important;
        padding-top: 15px;
        border-top: 1px solid #eee;
    }
    .quantity-controls {
        /* Pindahkan kontrol kuantitas ke tengah mobile */
        margin: 0 auto; 
    }

}
    </style>
</head>
<body>
    
    <header>
        <div class="logo">ZOY PARFUM</div>
        <nav>
            <a href="index.php">Beranda</a>
            <a href="koleksi.php">Koleksi</a>
            <?php if (isset($_SESSION['is_admin']) && $_SESSION['is_admin']): ?>
                <a href="admin/admin_dashboard.php" style="color: #ffcc00;">Admin</a>
            <?php endif; ?>
        </nav>
        <div class="nav-icons">
            <a href="cart.php" class="cart-icon">🛒</a> 
            <?php if (isset($_SESSION['user_id'])): ?>
                 <a href="includes/logout.php" style="font-size: 0.9em; margin-left: 10px; color: white;">Logout</a>
            <?php endif; ?>
        </div>
    </header>

    <div class="container">
        <h1>Keranjang Belanja Anda</h1>
        
        <?php if ($cart_is_empty): ?>
            <p id="empty-cart-message" style="text-align: center; margin-top: 30px;">Keranjang Anda kosong. Yuk, <a href="koleksi.php" style="color:#8B4513;">mulai belanja</a>!</p>
        <?php else: ?>
            <table class="cart-table" id="cart-table">
                <thead>
                    <tr>
                        <th style="width: 25%;">Nama Produk</th>
                        <th style="width: 35%;">Deskripsi</th>
                        <th style="width: 15%;">Harga Satuan</th>
                        <th style="width: 10%; text-align: center;">Kuantitas</th>
                        <th style="width: 10%;">Subtotal</th>
                        <th style="width: 5%;">Aksi</th>
                    </tr>
                </thead>
                <tbody id="cart-items-body">
                    <?php 
                    // Loop menggunakan item di session keranjang
                    foreach ($_SESSION['cart'] as $product_id_in_cart => $cart_item): 
                        // **Pastikan Nama Produk (key) ada di data yang diambil dari DB**
                        if (isset($product_data[$product_id_in_cart])):
                            $product = $product_data[$product_id_in_cart];
                            $quantity = $cart_item['qty'];
                            
                            // Hitung subtotal dengan harga dari DB
                            $subtotal = $product['price'] * $quantity;
                            $grand_total += $subtotal;
                    ?>
                        <tr data-product-id="<?= htmlspecialchars($product_id_in_cart) ?>">
                            <td data-label="Produk:"><?= htmlspecialchars($product['name']); ?></td>
                            <td data-label="Deskripsi:">
                                <?= htmlspecialchars($product['description']); ?>
                                <div class="product-notes">Aroma: <?= htmlspecialchars($product['notes']); ?></div>
                            </td>
                            <td class="product-price" data-price="<?= $product['price'] ?>" data-label="Harga Satuan:">
                                <?= format_rupiah($product['price']); ?>
                            </td>
                            <td data-label="Kuantitas:" style="text-align: center;">
                                <div class="quantity-controls">
                                    <button class="qty-btn" data-action="decrement" aria-label="Kurangi kuantitas">-</button>
                                    <span class="product-qty"><?= $quantity; ?></span>
                                    <button class="qty-btn" data-action="increment" aria-label="Tambah kuantitas">+</button>
                                </div>
                            </td>
                            <td class="product-subtotal" data-label="Subtotal:">
                                <?= format_rupiah($subtotal); ?>
                            </td>
                            <td data-label="Aksi:" style="text-align: center;">
                                <button class="remove-btn" aria-label="Hapus produk">🗑️</button>
                            </td>
                        </tr>
                    <?php 
                        // Jika Nama Produk ada di session tapi tidak ada di DB, abaikan
                        endif; 
                    endforeach; 
                    ?>
                </tbody>
            </table>
            
            <div class="cart-summary">
                <div class="total-row">
                    <span>Total Keseluruhan:</span>
                    <span id="grand-total-display"><?= format_rupiah($grand_total); ?></span>
                </div>
            </div>

            <a href="checkout.php" class="checkout-btn" id="checkout-button">Lanjutkan ke Checkout (<?= format_rupiah($grand_total); ?>)</a>
            
            <p style="text-align: center; margin-top: 15px;"><a href="koleksi.php" style="color:#8B4513;">Lanjut Belanja</a></p>

        <?php endif; ?>
    </div>
    
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const cartBody = document.getElementById('cart-items-body');
        const checkoutButton = document.getElementById('checkout-button');
        const cartTable = document.getElementById('cart-table');
        const emptyMessage = document.getElementById('empty-cart-message');

        // Fungsi utama untuk menangani tampilan keranjang kosong
        function updateCartDisplay() {
            if (!cartBody) return;
            const rows = cartBody.querySelectorAll('tr');
            const rowCount = rows.length;
            
            if (rowCount === 0) {
                // Sembunyikan tabel dan tombol checkout, tampilkan pesan kosong
                if (cartTable) cartTable.style.display = 'none';
                if (checkoutButton) checkoutButton.style.display = 'none';
                if (document.querySelector('.cart-summary')) document.querySelector('.cart-summary').style.display = 'none';

                if (emptyMessage) emptyMessage.style.display = 'block';
            } else {
                // Tampilkan semua elemen
                if (cartTable) cartTable.style.display = 'table';
                if (checkoutButton) checkoutButton.style.display = 'block';
                if (document.querySelector('.cart-summary')) document.querySelector('.cart-summary').style.display = 'block';
                if (emptyMessage) emptyMessage.style.display = 'none';
            }
        }
        
        // Fungsi untuk mengirim permintaan AJAX ke update_cart.php
        function sendUpdate(productId, action, change = null) {
            const formData = new FormData();
            formData.append('product_id', productId);
            formData.append('action', action);
            if (change) {
                formData.append('change', change);
            }

            // 🛠️ PENYESUAIAN STRUKTUR: Mengarah ke folder includes/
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
                    // **Setelah sukses, reload halaman untuk menampilkan data PHP/DB terbaru**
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
                    const actionType = btn.dataset.action; // 'increment' atau 'decrement'

                    sendUpdate(productId, 'update', actionType);
                }
            });

            // Event Listener untuk tombol Hapus (🗑️)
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

        // Panggil fungsi display saat halaman dimuat
        updateCartDisplay();
    });
    </script>
</body>
</html>