<?php
// =================================================================================
// File: includes/add_to_cart.php
// Tanggung jawab: Menerima POST product_id, menambahkannya ke session, dan 
//                 mengembalikan total kuantitas keranjang dalam format JSON.
// =================================================================================

// 1. Memulai Session (Wajib untuk mengelola data keranjang)
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// 2. Set Header untuk mengembalikan respons JSON agar bisa dibaca oleh JavaScript (AJAX)
header('Content-Type: application/json');

// 3. Cek apakah permintaan adalah POST dan memiliki product_id
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
    
    // Mengambil ID Produk (Bisa berupa angka ID atau Nama Produk string)
    $product_id = trim($_POST['product_id']); 

    // Inisialisasi keranjang jika belum pernah ada di session
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    // LOGIKA PENAMBAHAN ITEM:
    // Jika produk sudah ada di keranjang, tambahkan kuantitasnya (qty).
    // Jika belum ada, buat entri baru dengan qty = 1.
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]['qty'] += 1; 
    } else {
        $_SESSION['cart'][$product_id] = [
            'id' => $product_id,
            'qty' => 1
        ];
    }

    // ===============================================
    // --- MENGHITUNG TOTAL ITEM UNTUK BADGE ---
    // ===============================================
    $total_quantity = 0;
    
    // Menjumlahkan semua value 'qty' dari setiap produk yang ada di dalam session cart
    if (!empty($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $item) {
            $total_quantity += $item['qty'];
        }
    }
    
    // Mengembalikan respons sukses ke JavaScript
    echo json_encode([
        "success" => true,
        "message" => "Produk berhasil ditambahkan ke keranjang.",
        // cart_count ini akan digunakan JS untuk update angka di ikon keranjang
        "cart_count" => $total_quantity 
    ]);
    exit;

} else {
    // Mengembalikan respons gagal jika diakses tanpa metode POST atau tanpa ID produk
    http_response_code(400); 
    echo json_encode([
        "success" => false,
        "message" => "Permintaan tidak valid. Data tidak ditemukan."
    ]);
    exit;
}
?>