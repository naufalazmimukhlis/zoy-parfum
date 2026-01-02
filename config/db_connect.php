<?php
/**
 * db_connect.php
 * lokasi: config/db_connect.php
 * file ini mengelola koneksi database menggunakan pdo untuk keamanan ekstra.
 */

// konfigurasi database infinityfree berdasarkan screenshot kamu
if (!defined('DB_HOST')) define('DB_HOST', 'sql102.infinityfree.com');
if (!defined('DB_NAME')) define('DB_NAME', 'if0_40811186_zoyparfum_db'); 
if (!defined('DB_USER')) define('DB_USER', 'if0_40811186');
if (!defined('DB_PASS')) define('DB_PASS', 'adminzoy123'); 

/**
 * fungsi untuk mengambil objek pdo (koneksi database).
 * @return pdo
 */
function get_pdo() {
    static $pdo = null;

    if ($pdo === null) {
        try {
            // dsn (data source name) untuk koneksi mysql
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
            
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            // membuat instance pdo baru
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
            
        } catch (PDOException $e) {
            // jika gagal, tampilkan pesan error yang informatif
            die("koneksi database gagal: " . $e->getMessage());
        }
    }
    
    return $pdo;
}

// inisialisasi koneksi untuk memastikan data sudah benar
$conn_test = get_pdo();
?>