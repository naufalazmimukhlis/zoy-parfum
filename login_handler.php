<?php
// Include file koneksi untuk memulai sesi dan mendapatkan objek PDO
require_once 'db_connect.php';

// Pastikan form disubmit menggunakan metode POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $pdo = get_pdo();

    // 1. Ambil data user dari database berdasarkan username
    $stmt = $pdo->prepare("SELECT id, username, password, is_admin FROM users WHERE username = :username");
    $stmt->bindParam(':username', $username);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        // 2. Verifikasi password (menggunakan password_hash adalah praktik terbaik)
        // ⚠️ PENTING: Anda harus mengganti password Admin di tabel users
        // dengan hasil dari password_hash('admin123', PASSWORD_DEFAULT) agar ini berfungsi.
        
        // Cek PENGEMBANGAN SEMENTARA (jika Anda belum tahu cara menggunakan password_hash)
        // Ini SANGAT TIDAK AMAN untuk produksi:
        $is_password_valid = ($password === $user['password']); 
        
        /* // Cek KEAMANAN STANDAR (Yang seharusnya):
        // $is_password_valid = password_verify($password, $user['password']);
        */
        
        if ($is_password_valid) {
            // 3. Verifikasi apakah user adalah Admin
            if ($user['is_admin'] == 1) {
                // Login Admin Berhasil! Set Sesi Admin
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['is_admin'] = true;
                
                // Redirect ke halaman Admin Dashboard
                header("Location: admin_dashboard.php");
                exit();
            } else {
                // User ditemukan, tapi bukan Admin
                $_SESSION['login_error'] = "Akses ditolak. Hanya Admin yang diizinkan.";
            }
        } else {
            // Password salah
            $_SESSION['login_error'] = "Username atau Password salah.";
        }
    } else {
        // Username tidak ditemukan
        $_SESSION['login_error'] = "Username atau Password salah.";
    }
}

// Jika login gagal atau tidak melalui POST, kembali ke index dengan error
header("Location: index.php");
exit();
?>