<?php
// =================================================================================
// 1. KODE PHP: OTENTIKASI & LOGIKA DELETE DATA
// =================================================================================

// WAJIB: Memulai session agar bisa membaca status admin dan mengirim pesan (message)
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Mengarah ke folder config/db_connect.php
require_once '../config/db_connect.php'; 
$pdo = get_pdo();
// --- OTENTIKASI ADMIN ---
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    // Jika bukan admin, redirect ke index yang ada di root (luar folder admin)
    header("Location: ../index.php");
    exit();
}

// Hanya proses jika request datang dari POST (keamanan agar tidak bisa dihapus via URL GET)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $product_id = (int)($_POST['product_id'] ?? 0);

    if ($product_id > 0) {
        try {
            $pdo = get_pdo();

            // Query untuk DELETE data produk
            $sql = "DELETE FROM products WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$product_id]);

            // Set pesan sukses ke session untuk ditampilkan di admin_dashboard.php
            $_SESSION['message'] = [
                'type' => 'success', 
                'text' => "Produk dengan ID <strong>{$product_id}</strong> berhasil dihapus secara permanen."
            ];

        } catch (PDOException $e) {
            // Set pesan error jika terjadi kegagalan database
            $_SESSION['message'] = [
                'type' => 'error', 
                'text' => "Gagal menghapus produk. Kesalahan DB: " . htmlspecialchars($e->getMessage())
            ];
        }
    } else {
        $_SESSION['message'] = [
            'type' => 'error', 
            'text' => "ID produk tidak valid atau tidak ditemukan."
        ];
    }
}

// Redirect kembali ke halaman dashboard (masih di dalam folder yang sama)
header("Location: admin_dashboard.php");
exit();
?>