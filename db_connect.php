<?php
// Cek apakah sesi belum dimulai. Jika belum, baru panggil session_start().
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
// ⚠️ GANTI KREDENSIAL INI SESUAI DENGAN PENGATURAN DATABASE ANDA
define('DB_HOST', 'localhost');
define('DB_NAME', 'zoyparfum_db'); // Pastikan sama dengan nama DB di skrip SQL
define('DB_USER', 'root');          // User default XAMPP/MAMP
define('DB_PASS', '');              // Password default XAMPP/MAMP (biasanya kosong)

try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Koneksi berhasil, variabel $pdo siap digunakan
} catch (PDOException $e) {
    // Tampilkan pesan error jika koneksi gagal (hanya untuk development)
    die("Koneksi Database Gagal: " . $e->getMessage());
}

/**
 * Fungsi untuk mengambil objek PDO.
 * @return PDO
 */
function get_pdo() {
    global $pdo;
    return $pdo;
}


?>