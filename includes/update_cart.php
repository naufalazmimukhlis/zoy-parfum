<?php
// =================================================================================
// File: includes/update_cart.php
// Tanggung jawab: Mengubah kuantitas produk atau menghapus produk dari session keranjang
// =================================================================================

// 1. Memulai Session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// 2. Set Header untuk mengembalikan respons JSON
header('Content-Type: application/json');

// Pastikan session cart tersedia dalam bentuk array
if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// 3. Cek data yang dikirim melalui POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id']) && isset($_POST['action'])) {
    
    $product_id = trim($_POST['product_id']); // Nama Produk atau ID (string/int)
    $action = $_POST['action'];

    // Validasi apakah produk ada di keranjang
    if (!isset($_SESSION['cart'][$product_id])) {
        echo json_encode([
            "success" => false, 
            "message" => "Produk tidak ditemukan di keranjang."
        ]);
        exit;
    }

    $current_qty = $_SESSION['cart'][$product_id]['qty'];
    $message = "";

    switch ($action) {
        
        case 'delete':
            // --- LOGIKA HAPUS PRODUK ---
            unset($_SESSION['cart'][$product_id]);
            $message = "Produk berhasil dihapus dari keranjang.";
            break;

        case 'update':
            // --- LOGIKA UBAH KUANTITAS (Tambah/Kurang) ---
            $change = isset($_POST['change']) ? $_POST['change'] : '';

            if ($change === 'increment') {
                $_SESSION['cart'][$product_id]['qty'] = $current_qty + 1;
                $message = "Kuantitas berhasil ditambah.";
            } elseif ($change === 'decrement') {
                if ($current_qty > 1) {
                    $_SESSION['cart'][$product_id]['qty'] = $current_qty - 1;
                    $message = "Kuantitas berhasil dikurangi.";
                } else {
                    // Jika kuantitas sudah 1 dan dikurangi, maka produk dihapus
                    unset($_SESSION['cart'][$product_id]);
                    $message = "Produk dihapus karena kuantitas mencapai nol.";
                }
            } else {
                http_response_code(400); 
                echo json_encode(["success" => false, "message" => "Aksi perubahan kuantitas tidak valid."]);
                exit;
            }
            break;
            
        default:
            http_response_code(400); 
            echo json_encode(["success" => false, "message" => "Aksi tidak dikenal."]);
            exit;
    }

    // --- HITUNG ULANG TOTAL KUANTITAS UNTUK BADGE ---
    $total_quantity = 0;
    if (!empty($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $item) {
            $total_quantity += $item['qty'];
        }
    }

    // Mengembalikan respons sukses ke JavaScript
    echo json_encode([
        "success" => true,
        "message" => $message,
        "cart_count" => $total_quantity 
    ]);
    exit;

} else {
    // Mengembalikan respons gagal jika permintaan tidak sesuai
    http_response_code(400); 
    echo json_encode([
        "success" => false,
        "message" => "Permintaan tidak valid (Bad Request)."
    ]);
    exit;
}
?>