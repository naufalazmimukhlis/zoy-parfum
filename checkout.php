<?php
// checkout.php
// Menampilkan form checkout dan ringkasan pesanan, menggunakan data produk dari DB.

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// 🛠️ PENYESUAIAN STRUKTUR: Mengarah ke folder config
require_once 'config/db_connect.php'; 
$pdo = get_pdo();

$product_data = [];
$product_ids_in_cart = [];
$grand_total = 0;
$total_qty = 0;

// ===========================================================================
// --- 1. PENGAMBILAN DATA DINAMIS DARI DATABASE ---
// ===========================================================================

if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    $product_ids_in_cart = array_keys($_SESSION['cart']);
}

if (!empty($product_ids_in_cart)) {
    try {
        $pdo = get_pdo();
        // Menggunakan tanda tanya (?) sebagai placeholder
        $placeholders = implode(',', array_fill(0, count($product_ids_in_cart), '?'));

        // Ambil detail produk berdasarkan ID/Nama (keys di keranjang)
        $stmt = $pdo->prepare("
            SELECT name, price, notes 
            FROM products 
            WHERE name IN ($placeholders)
        ");
        
        $stmt->execute($product_ids_in_cart);
        $db_results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Ubah hasil DB menjadi array asosiatif dengan Kunci = Nama Produk
        foreach ($db_results as $product) {
            $product_data[$product['name']] = $product;
        }

    } catch (PDOException $e) {
        // Hanya menampilkan error yang lebih spesifik jika mode development
        die("Kesalahan Database Saat Memuat Produk: " . $e->getMessage());
    }
}

// ===========================================================================
// --- 2. PERHITUNGAN TOTAL ---
// ===========================================================================
$cart_is_empty = empty($_SESSION['cart']);

// Hitung Grand Total (Hanya Produk)
if (!$cart_is_empty) {
    foreach ($_SESSION['cart'] as $productId => $cart_item) {
        $quantity = $cart_item['qty'] ?? 0; 

        if (isset($product_data[$productId]) && $quantity > 0) {
            $product = $product_data[$productId];
            $subtotal = $product['price'] * $quantity;
            $grand_total += $subtotal;
            $total_qty += $quantity;
        }
    }
}

// Cek jika keranjang kosong
if ($grand_total === 0 || $cart_is_empty) {
    header('Location: cart.php'); 
    exit;
}

// Format harga
function format_rupiah($price) {
    return 'Rp ' . number_format($price, 0, ',', '.');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - ZOY PARFUM</title>
    <style>
        body { font-family: sans-serif; margin: 20px; background-color: #f4f4f9; }
        .container { display: flex; max-width: 1200px; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .form-section, .summary-section { padding: 20px; }
        .form-section { flex: 2; border-right: 1px solid #ddd; }
        .summary-section { flex: 1; background-color: #f9f9f9; border-left: 1px solid #ddd; }
        h2 { border-bottom: 2px solid #ccc; padding-bottom: 10px; margin-bottom: 20px; }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input[type="text"], textarea, select { width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .radio-group label { display: inline-block; font-weight: normal; margin-right: 15px; }
        .order-item { border-bottom: 1px dashed #eee; padding: 10px 0; font-size: 0.9em; }
        .order-total { margin-top: 20px; font-size: 1.2em; font-weight: bold; color: #333; }
        .checkout-btn { width: 100%; padding: 15px; background-color: #25D366; color: white; border: none; border-radius: 5px; font-size: 1.1em; margin-top: 20px; cursor: pointer; }
        .checkout-btn:hover { background-color: #128C7E; }
        
        :root {
            --color-primary: #333;
            --color-background: #f4f4f9;
        }
        body { 
            font-family: sans-serif; 
            margin: 0; /* Hapus margin default */
            padding: 20px; 
            background-color: var(--color-background); 
        }
        .container { 
            display: flex; 
            flex-direction: row; /* Default: Samping-sampingan */
            max-width: 1200px; 
            margin: auto; 
            background: white; 
            padding: 0; /* Hapus padding luar container */
            border-radius: 8px; 
            box-shadow: 0 0 10px rgba(0,0,0,0.1); 
        }
        .form-section, .summary-section { 
            padding: 20px; 
            box-sizing: border-box; 
        }
        .form-section { 
            flex: 2; 
            border-right: 1px solid #ddd; 
        }
        .summary-section { 
            flex: 1; 
            background-color: #f9f9f9; 
            border-left: 1px solid #ddd; 
        }

        /* ====================================================== */
        /* --- MEDIA QUERY UNTUK LAYAR MOBILE (Max 768px) --- */
        /* ====================================================== */
        @media (max-width: 768px) {
            .container {
                flex-direction: column; /* Ubah menjadi atas-bawah */
                padding: 10px;
                box-shadow: none;
            }
            body {
                padding: 10px;
            }
            .form-section {
                border-right: none;
                border-bottom: 1px solid #ddd; /* Tambah batas di bawah form */
            }
            .summary-section {
                border-left: none;
                margin-top: 10px;
            }
            .checkout-btn {
                font-size: 1em;
            }
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="form-section">
            <h2>Informasi Pengiriman & Pembayaran</h2>
            <form action="includes/whatsapp_handler.php" method="POST">
                
                <label for="nama">Nama Lengkap:</label>
                <input type="text" id="nama" name="nama" required>

                <label for="telepon">Nomor WhatsApp (Cth: 6281234...):</label>
                <input type="text" id="telepon" name="telepon" placeholder="Masukkan nomor tanpa 0 di depan (e.g. 62812...)" pattern="62[0-9]{9,15}" title="Diawali 62 dan minimal 9 angka" required>

                <label for="alamat">Alamat Lengkap:</label>
                <textarea id="alamat" name="alamat" rows="4" required></textarea>
                
                <label for="provinsi">Provinsi/Kota/Kecamatan:</label>
                <input type="text" id="provinsi" name="provinsi" placeholder="Cth: Bandung, Jawa Barat" required>

                <h3 style="margin-top: 25px;">Metode Pembayaran:</h3>
                <div class="radio-group">
                    <label>
                        <input type="radio" name="pembayaran" value="COD" required> 
                        COD (Bayar di Tempat)
                    </label>
                    <label>
                        <input type="radio" name="pembayaran" value="Transfer Bank"> 
                        Transfer Bank (BCA/Mandiri)
                    </label>
                </div>

                <button type="submit" class="checkout-btn">
                    Proses Pesanan via WhatsApp
                </button>
            </form>
        </div>

        <div class="summary-section">
            <h2>Ringkasan Pesanan</h2>
            
            <?php foreach ($_SESSION['cart'] as $productId => $cart_item): 
                $quantity = $cart_item['qty'] ?? 0; 

                if (isset($product_data[$productId]) && $quantity > 0):
                    $product = $product_data[$productId];
                    $subtotal = $product['price'] * $quantity;
            ?>
                <div class="order-item">
                    <strong><?php echo htmlspecialchars($product['name']); ?></strong><br>
                    <?php echo format_rupiah($product['price']); ?> x <?php echo $quantity; ?> Qty
                    <span style="float: right;"><?php echo format_rupiah($subtotal); ?></span>
                </div>
            <?php 
                endif; 
            endforeach; 
            ?>

            <div class="order-total" style="margin-top: 15px; font-size: 1.1em; font-weight: bold;">
                <p>Subtotal Produk: <span style="float: right;"><?php echo format_rupiah($grand_total); ?></span></p>
            </div>
            
            <div class="order-total" style="font-size: 1.1em; border-bottom: 1px solid #ddd; padding-bottom: 10px;">
                <p>Ongkos Kirim: 
                    <span style="float: right; color: red;">Dikonfirmasi Admin</span>
                </p>
                <p style="font-size: 0.8em; color: #777; margin-top: -10px; margin-bottom: 0;">
                    (Akan dihitung manual berdasarkan alamat pengiriman Anda)
                </p>
            </div>

            <div class="order-total" style="color: #4CAF50; margin-top: 15px;">
                <p>Total Item: <?php echo $total_qty; ?> Produk</p>
                <p>TOTAL AKHIR (Produk): <span style="float: right;"><?php echo format_rupiah($grand_total); ?></span></p>
            </div>
            
            <p style="margin-top: 15px; font-size: 0.9em; color: #777;">
                Total di atas *BELUM TERMASUK* Ongkos Kirim. Admin akan menginformasikan total final.
            </p>
        </div>
    </div>
</body>
</html>