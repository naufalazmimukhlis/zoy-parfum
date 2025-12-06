<?php
// =================================================================================
// File: add_to_cart.php (MODIFIKASI)
// Tanggung jawab: Menerima POST product_id, menambahkannya ke session, dan 
//                 mengembalikan total kuantitas keranjang.
// =================================================================================

// 1. Memulai Session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// 2. Set Header untuk mengembalikan respons JSON
header('Content-Type: application/json');

// 3. Cek apakah permintaan adalah POST dan memiliki product_id
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
    
    // Perhatikan: Sebelumnya menggunakan intval, tetapi jika product_id Anda adalah Nama Produk (string), 
    // Anda harus menggunakan trim() atau filter_var(..., FILTER_SANITIZE_STRING)
    $product_id = trim($_POST['product_id']); // Gunakan trim() jika ID adalah string (Nama Produk)

    // Inisialisasi keranjang jika belum ada
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    // Asumsi: Keranjang menyimpan ID produk dan kuantitas.
    // Jika produk sudah ada, tambahkan kuantitasnya. Jika belum, set kuantitas 1.
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]['qty'] += 1; // Tambah kuantitas
    } else {
        // Struktur keranjang:
        $_SESSION['cart'][$product_id] = [
            'id' => $product_id,
            'qty' => 1
        ];
    }

    // ===============================================
    // --- LOGIKA BARU UNTUK MENGHITUNG TOTAL BADGE ---
    // ===============================================
    $total_quantity = 0;
    // Menjumlahkan semua kolom 'qty' dari setiap item di keranjang
    if (!empty($_SESSION['cart'])) {
        $total_quantity = array_sum(array_column($_SESSION['cart'], 'qty'));
    }
    
    // Mengembalikan respons sukses ke JavaScript
    echo json_encode([
        "success" => true,
        "message" => "Produk berhasil ditambahkan.",
        // KIRIM TOTAL KUANTITAS (PENTING UNTUK BADGE)
        "cart_count" => $total_quantity 
    ]);
    exit;

} else {
    // Mengembalikan respons gagal jika ada masalah dengan permintaan
    http_response_code(400); 
    echo json_encode([
        "success" => false,
        "message" => "Permintaan tidak valid."
    ]);
    exit;
}
?>