<?php
// =================================================================================
// 1. KODE PHP: OTENTIKASI & LOGIKA DELETE DATA
// =================================================================================

require_once 'db_connect.php'; 

// --- OTENTIKASI ADMIN ---
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header("Location: index.php");
    exit();
}

// Hanya proses jika request datang dari POST (misalnya dari form di dashboard)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $product_id = (int)($_POST['product_id'] ?? 0);

    if ($product_id > 0) {
        try {
            $pdo = get_pdo();

            // Query untuk DELETE data produk
            $sql = "DELETE FROM products WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$product_id]);

            // Set pesan sukses
            $_SESSION['message'] = ['type' => 'success', 'text' => "Produk ID **{$product_id}** berhasil dihapus."];

        } catch (PDOException $e) {
            // Set pesan error
            $_SESSION['message'] = ['type' => 'error', 'text' => "Gagal menghapus produk. Kesalahan DB: " . htmlspecialchars($e->getMessage())];
        }
    } else {
        $_SESSION['message'] = ['type' => 'error', 'text' => "ID produk tidak valid."];
    }
}

// Redirect kembali ke halaman dashboard
header("Location: admin_dashboard.php");
exit();
?>