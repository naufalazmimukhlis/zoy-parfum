<?php
// cart.php
// Tampilan dan logika untuk halaman keranjang belanja ZOY PARFUM.
// Telah dimodifikasi untuk mengambil data produk dari DATABASE (bukan hardcode).

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// ===========================================================================
// --- 1. KONEKSI DATABASE & PENGAMBILAN DATA DINAMIS ---
// ===========================================================================

// Pastikan file ini mendefinisikan fungsi get_pdo() yang mengembalikan objek PDO
// Jika Anda belum punya, ganti dengan kode koneksi DB Anda (e.g., $pdo = new PDO(...))
require_once 'db_connect.php'; 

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
        // Ini mencegah SQL Injection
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
        // Ini memastikan kita bisa mencari detail produk dengan cepat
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

// ===========================================================================
// --- 3. TAMPILAN HTML ---
// ===========================================================================
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja | ZOY PARFUM</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600&display=swap" rel="stylesheet">
    
    <style>
        /* CSS yang sudah ada */
        body { font-family: 'Montserrat', sans-serif; margin: 0; background-color: #f4f4f4; color: #333; }
        .container { max-width: 950px; margin: 40px auto; background: white; padding: 25px; border-radius: 8px; box-shadow: 0 0 15px rgba(0,0,0,0.1); }
        h1 { text-align: center; color: #8B4513; margin-bottom: 30px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; vertical-align: middle; }
        th { background-color: #f8f8f8; font-weight: 600; }
        .total-row td { font-weight: bold; background-color: #eee; }
        .product-notes { font-size: 0.8em; color: #666; margin-top: 5px; }
        .checkout-btn { display: block; width: 100%; padding: 15px; margin-top: 20px; text-align: center; background-color: #8B4513; color: white; text-decoration: none; border-radius: 5px; font-weight: bold; transition: background-color 0.3s; }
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
            margin-left: 10px;
            transition: opacity 0.2s;
        }
        .remove-btn:hover {
            opacity: 0.7;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Keranjang Belanja Anda</h1>
        
        <?php if ($cart_is_empty): ?>
            <p id="empty-cart-message" style="text-align: center; margin-top: 30px;">Keranjang Anda kosong. Yuk, <a href="koleksi.php" style="color:#8B4513;">mulai belanja</a>!</p>
        <?php else: ?>
            <table id="cart-table">
                <thead>
                    <tr>
                        <th style="width: 30%;">Nama Produk</th>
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
                            <td><?= htmlspecialchars($product['name']); ?></td>
                            <td>
                                <?= htmlspecialchars($product['description']); ?>
                                <div class="product-notes">Aroma: <?= htmlspecialchars($product['notes']); ?></div>
                            </td>
                            <td class="product-price" data-price="<?= $product['price'] ?>">
                                Rp <?= number_format($product['price'], 0, ',', '.'); ?>
                            </td>
                            <td style="text-align: center;">
                                <div class="quantity-controls">
                                    <button class="qty-btn" data-action="decrement" aria-label="Kurangi kuantitas">-</button>
                                    <span class="product-qty"><?= $quantity; ?></span>
                                    <button class="qty-btn" data-action="increment" aria-label="Tambah kuantitas">+</button>
                                </div>
                            </td>
                            <td class="product-subtotal">
                                Rp <?= number_format($subtotal, 0, ',', '.'); ?>
                            </td>
                            <td style="text-align: center;">
                                <button class="remove-btn" aria-label="Hapus produk">🗑️</button>
                            </td>
                        </tr>
                    <?php 
                        // Jika Nama Produk ada di session tapi tidak ada di DB, abaikan
                        endif; 
                    endforeach; 
                    ?>
                </tbody>
                <tfoot>
                    <tr class="total-row">
                        <td colspan="4" style="text-align: right;">Total Keseluruhan:</td>
                        <td id="grand-total-display" colspan="2">Rp <?= number_format($grand_total, 0, ',', '.'); ?></td>
                    </tr>
                </tfoot>
            </table>

            <a href="checkout.php" class="checkout-btn" id="checkout-button">Lanjutkan ke Checkout (Rp <?= number_format($grand_total, 0, ',', '.'); ?>)</a>
            
            <p style="text-align: center; margin-top: 15px;"><a href="koleksi.php" style="color:#8B4513;">Lanjut Belanja</a></p>

        <?php endif; ?>
    </div>
    
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const cartBody = document.getElementById('cart-items-body');
        const grandTotalDisplay = document.getElementById('grand-total-display');
        const checkoutButton = document.getElementById('checkout-button');
        const cartTable = document.getElementById('cart-table');
        const emptyMessage = document.getElementById('empty-cart-message');

        // Fungsi utama untuk menghitung ulang total
        function updateGrandTotal() {
            // Kita tidak lagi menghitung total di JS karena halaman akan di-reload (dihitung oleh PHP)
            // Fungsi ini hanya memastikan tampilan kosong atau tidaknya keranjang
            const rows = cartBody.querySelectorAll('tr');
            
            if (rows.length === 0) {
                if (cartTable) cartTable.style.display = 'none';
                if (emptyMessage) emptyMessage.style.display = 'block';
                if (checkoutButton) checkoutButton.style.display = 'none';
            } else {
                if (cartTable) cartTable.style.display = 'table';
                if (emptyMessage) emptyMessage.style.display = 'none';
                if (checkoutButton) checkoutButton.style.display = 'block';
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

            fetch('update_cart.php', {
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

        // Panggil fungsi total saat halaman dimuat
        updateGrandTotal();
    });
    </script>
</body>
</html>