<?php
// =================================================================================
// 1. KODE PHP: MEMULAI SESI & LOGIKA LOGIN
// =================================================================================

// ⚠️ Memastikan Sesi Dimulai sebelum menggunakan $_SESSION
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Menyesuaikan path koneksi: keluar dari 'includes/' masuk ke 'config/'
require_once '../config/db_connect.php';
$pdo = get_pdo();
// Pastikan form disubmit menggunakan metode POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $pdo = get_pdo();

    // 1. Ambil data user dari database berdasarkan username
    $stmt = $pdo->prepare("SELECT id, username, password, is_admin FROM users WHERE username = :username");
    $stmt->bindParam(':username', $username);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        // 2. Verifikasi password.
        // Baris di bawah menggunakan pengecekan string langsung (sesuai kode bawaan Anda)
        $is_password_valid = ($password === $user['password']); 
        
        if ($is_password_valid) {
            // 3. Verifikasi apakah user adalah Admin (kolom is_admin = 1)
            if ($user['is_admin'] == 1) {
                // Login Admin Berhasil! Set Sesi Admin
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['is_admin'] = true;
                
                // Redirect ke halaman Admin Dashboard (keluar 'includes/' masuk ke 'admin/')
                header("Location: ../admin/admin_dashboard.php");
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

// Jika login gagal atau tidak melalui POST, kembali ke index di root
header("Location: ../index.php");
exit();
?>