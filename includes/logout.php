<?php
// =================================================================================
// File: includes/logout.php
// Tanggung jawab: Menghancurkan session user dan mengarahkan kembali ke root.
// =================================================================================

// 1. Memulai session agar bisa diidentifikasi mana yang akan dihancurkan
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// 2. Menghapus semua variabel sesi di memori server
$_SESSION = array();

// 3. Menghapus cookie session di sisi browser (Opsional tapi direkomendasikan untuk keamanan)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 4. Menghancurkan session secara permanen
session_destroy();

// 5. Redirect kembali ke halaman utama (naik satu tingkat keluar dari folder includes)
header("Location: ../index.php");
exit();
?>