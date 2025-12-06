<?php
// Pastikan file koneksi database dan session sudah dimulai
require_once 'db_connect.php'; 

// Hapus semua variabel sesi
$_SESSION = array();

// Hancurkan sesi
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

session_destroy();

// Redirect kembali ke halaman utama
header("Location: index.php");
exit();
?>