<?php
// =================================================================================
// File: update_cart.php
// Tanggung jawab: Mengubah kuantitas produk atau menghapus produk dari session keranjang
// =================================================================================

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json');

if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Cek data yang dikirim melalui POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id']) && isset($_POST['action'])) {
    
    $product_id = trim($_POST['product_id']); // Nama Produk (string)
    $action = $_POST['action'];

    if (!isset($_SESSION['cart'][$product_id])) {
        // Jika produk tidak ada di keranjang, tidak perlu melakukan apa-apa.
        echo json_encode([
            "success" => false, 
            "message" => "Produk tidak ditemukan di keranjang."
        ]);
        exit;
    }

    $current_qty = $_SESSION['cart'][$product_id]['qty'];

    switch ($action) {
        
        case 'delete':
            // --- LOGIKA HAPUS ---
            unset($_SESSION['cart'][$product_id]);
            $message = "Produk berhasil dihapus.";
            break;

        case 'update':
            // --- LOGIKA UBAH KUANTITAS ---
            $change = isset($_POST['change']) ? $_POST['change'] : '';

            if ($change === 'increment') {
                $_SESSION['cart'][$product_id]['qty'] = $current_qty + 1;
                $message = "Kuantitas berhasil ditambah.";
            } elseif ($change === 'decrement') {
                if ($current_qty > 1) {
                    $_SESSION['cart'][$product_id]['qty'] = $current_qty - 1;
                    $message = "Kuantitas berhasil dikurangi.";
                } else {
                    // Jika kuantitas 1 dan dikurangi, hapus produk
                    unset($_SESSION['cart'][$product_id]);
                    $message = "Kuantitas dikurangi, produk dihapus karena kuantitas mencapai nol.";
                }
            } else {
                 http_response_code(400); 
                 echo json_encode(["success" => false, "message" => "Perubahan kuantitas tidak valid."]);
                 exit;
            }
            break;
            
        default:
            http_response_code(400); 
            echo json_encode(["success" => false, "message" => "Aksi tidak dikenal."]);
            exit;
    }

    // Mengembalikan respons sukses ke JavaScript
    echo json_encode([
        "success" => true,
        "message" => $message,
        "cart_count" => count($_SESSION['cart']) 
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