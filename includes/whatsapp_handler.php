<?php
// =================================================================================
// File: includes/whatsapp_handler.php
// Tanggung jawab: Memproses data checkout, mengambil info produk dari DB,
//                 dan mengarahkan pengguna ke link WhatsApp Admin.
// =================================================================================

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// --- KONFIGURASI ---
$admin_whatsapp_number = '6285185224133'; // Nomor WA Admin (Diawali 62)
// -------------------

// Menyesuaikan path: Keluar dari 'includes/' lalu masuk ke 'config/'
require_once '../config/db_connect.php'; 
$pdo = get_pdo();
// Cek apakah data POST dan keranjang tersedia
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_SESSION['cart'])) {
    // Jika tidak valid, kembali ke halaman keranjang di root
    header('Location: ../cart.php');
    exit;
}

// Ambil data form dari checkout.php
$nama       = trim($_POST['nama'] ?? '');
$telepon    = trim($_POST['telepon'] ?? '');
$alamat     = trim($_POST['alamat'] ?? '');
$provinsi   = trim($_POST['provinsi'] ?? '');
$pembayaran = trim($_POST['pembayaran'] ?? '');

$product_data = [];
$product_ids_in_cart = [];
$grand_total = 0;

// ===========================================================================
// --- 1. PENGAMBILAN DATA DINAMIS DARI DATABASE ---
// ===========================================================================

// Mengambil kunci array session (yang berisi Nama Produk atau ID Produk)
if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    $product_ids_in_cart = array_keys($_SESSION['cart']);
}

if (!empty($product_ids_in_cart)) {
    try {
        $pdo = get_pdo();
        // Membuat placeholder (?) sebanyak jumlah item di keranjang
        $placeholders = implode(',', array_fill(0, count($product_ids_in_cart), '?'));

        // Ambil detail produk yang ada di keranjang berdasarkan nama/ID
        $stmt = $pdo->prepare("
            SELECT name, price, notes 
            FROM products 
            WHERE name IN ($placeholders)
        ");
        
        $stmt->execute($product_ids_in_cart);
        $db_results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Map hasil DB agar mudah diakses berdasarkan Nama Produk
        foreach ($db_results as $product) {
            $product_data[$product['name']] = $product;
        }

    } catch (PDOException $e) {
        die("Gagal mengambil data produk dari database: " . $e->getMessage());
    }
}

// Fungsi bantu format mata uang
function format_rupiah($price) {
    return 'Rp ' . number_format($price, 0, ',', '.');
}

// --- 2. KONSTRUKSI PESAN WHATSAPP (Markdown Format) ---
$order_details = "*--- PESANAN BARU ZOY PARFUM ---*\n";
$order_details .= "Halo Admin, saya ingin memesan:\n\n";

// Iterasi item di keranjang belanja
foreach ($_SESSION['cart'] as $productId => $cart_item) {
    $quantity = $cart_item['qty'] ?? 0; 
    
    if (isset($product_data[$productId]) && $quantity > 0) {
        $product = $product_data[$productId];
        $subtotal = $product['price'] * $quantity;
        $grand_total += $subtotal;
        
        $order_details .= "🛍️ *{$product['name']}*\n"; 
        $order_details .= "  - Harga Satuan: " . format_rupiah($product['price']) . "\n";
        $order_details .= "  - Jumlah: {$quantity} Qty\n";
        $safe_notes = ($product['notes'] ?? 'Tanpa catatan khusus');
        $order_details .= "  - Karakter: {$safe_notes}\n";
        $order_details .= "\n";
    }
}

// Rincian Pembayaran & Pengiriman
$order_details .= "==============================\n";
$order_details .= "Subtotal Produk: *" . format_rupiah($grand_total) . "*\n";
$order_details .= "Ongkir: _Dihitung oleh Admin berdasarkan alamat_\n";
$order_details .= "==============================\n\n";
$order_details .= "*--- DATA PENGIRIMAN ---*\n";
$order_details .= "👤 Nama: {$nama}\n";
$order_details .= "📞 No. WA: {$telepon}\n";
$order_details .= "💵 Pembayaran: *{$pembayaran}*\n";
$order_details .= "📍 Alamat:\n{$alamat}\n({$provinsi})\n\n";
$order_details .= "❗ *Admin, mohon konfirmasi total tagihan akhir kepada saya.*";

// --- 3. REDIRECT KE API WHATSAPP ---
$encoded_text = urlencode($order_details);
$whatsapp_url = "https://wa.me/{$admin_whatsapp_number}?text={$encoded_text}";

// OPSIONAL: Kosongkan keranjang setelah order "dikirim"
unset($_SESSION['cart']); 

// Pindah ke WhatsApp
header("Location: " . $whatsapp_url);
exit;
?>