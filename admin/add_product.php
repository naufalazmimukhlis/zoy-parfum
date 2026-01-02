<?php
// =================================================================================
// 1. KODE PHP: OTENTIKASI & LOGIKA UPLOAD + INSERT DATA
// =================================================================================

// ⚠️ WAJIB: Memulai Session agar pengecekan Admin berhasil
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Menyesuaikan path ke file db_connect yang ada di root
require_once '../db_connect.php'; 

// --- OTENTIKASI ADMIN ---
// Jika bukan admin, tendang balik ke index di luar folder admin
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header("Location: ../index.php");
    exit();
}

$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Ambil data input
    $name = trim($_POST['name'] ?? '');
    $price = (int)($_POST['price'] ?? 0);
    $description_id = trim($_POST['description_id'] ?? '');
    $notes = trim($_POST['notes'] ?? '');
    $gender = trim($_POST['gender'] ?? '');
    $category = trim($_POST['category'] ?? '');

    // 2. Logika Unggah Gambar
    $image_url_for_db = ''; // Ini yang akan disimpan di database
    if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
        
        // Path internal untuk proses upload (keluar folder admin)
        $upload_dir_internal = '../assets/images/'; 
        // Path publik untuk disimpan di database (agar bisa diakses index.php)
        $upload_dir_public = 'assets/images/'; 
        
        // Buat folder jika belum ada
        if (!is_dir($upload_dir_internal)) {
            mkdir($upload_dir_internal, 0755, true);
        }

        $file_extension = pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION);
        $new_filename = uniqid() . '.' . $file_extension;
        
        $target_path_internal = $upload_dir_internal . $new_filename;

        if (move_uploaded_file($_FILES['image_file']['tmp_name'], $target_path_internal)) {
            $image_url_for_db = $upload_dir_public . $new_filename;
        } else {
            $message = '<div class="alert-error">Gagal mengunggah gambar ke server.</div>';
        }
    }

    // 3. Validasi & Simpan ke Database
    if (empty($message)) {
        if (empty($name) || $price <= 0 || empty($image_url_for_db)) {
            $message = '<div class="alert-error">Semua kolom wajib diisi. Pastikan Anda telah memilih gambar.</div>';
        } else {
            try {
                $pdo = get_pdo();
                $sql = "INSERT INTO products (name, price, description_id, notes, gender, category, image_url) 
                        VALUES (?, ?, ?, ?, ?, ?, ?)";
                
                $stmt = $pdo->prepare($sql);
                $success = $stmt->execute([$name, $price, $description_id, $notes, $gender, $category, $image_url_for_db]);

                if ($success) {
                    $message = '<div class="alert-success">Produk <strong>' . htmlspecialchars($name) . '</strong> berhasil ditambahkan!</div>';
                    // Kosongkan form setelah berhasil
                    $_POST = array(); 
                }
            } catch (PDOException $e) {
                $message = '<div class="alert-error">Kesalahan Database: ' . htmlspecialchars($e->getMessage()) . '</div>';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk Baru | Admin ZOY</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600&family=Montserrat:wght@400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --color-text: #EAEAEA;
            --color-background: #1A1A1A;
            --color-accent: #B8860B; 
            --color-cream: #FFDEAD;
            --color-subtle-border: #333333;
            --color-card-bg: #222222;
            --color-contrast-text: #1A1A1A; 
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background-color: var(--color-background);
            color: var(--color-text);
            margin: 0; padding: 20px;
        }

        .container {
            max-width: 600px;
            margin: 40px auto;
            padding: 30px;
            background-color: var(--color-card-bg);
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }

        h1 {
            font-family: 'Cormorant Garamond', serif;
            color: var(--color-accent);
            text-align: center;
            margin-bottom: 30px;
        }

        .form-group { margin-bottom: 18px; }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            font-size: 0.85em;
            color: var(--color-cream);
        }

        .form-group input, .form-group textarea, .form-group select {
            width: 100%;
            padding: 12px;
            border: 1px solid var(--color-subtle-border);
            border-radius: 4px;
            background-color: #2a2a2a;
            color: #fff;
            box-sizing: border-box;
        }

        .btn-submit {
            width: 100%;
            padding: 14px;
            background-color: var(--color-accent);
            color: var(--color-contrast-text);
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 700;
            text-transform: uppercase;
            margin-top: 10px;
        }

        .btn-submit:hover { background-color: var(--color-cream); }
        
        .alert-success { background: #1b4332; color: #95d5b2; padding: 15px; border-radius: 4px; margin-bottom: 20px; }
        .alert-error { background: #5a181b; color: #ffb3b3; padding: 15px; border-radius: 4px; margin-bottom: 20px; }
        
        .back-link { display: block; text-align: center; margin-top: 25px; color: var(--color-accent); text-decoration: none; font-size: 0.9em; }
    </style>
</head>
<body> 

    <div class="container">
        <h1>Tambah Produk Baru</h1>

        <?php echo $message; ?>

        <form action="add_product.php" method="POST" enctype="multipart/form-data">
            
            <div class="form-group">
                <label>Nama Produk:</label>
                <input type="text" name="name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
            </div>
            
            <div class="form-group">
                <label>Harga (Rp):</label>
                <input type="number" name="price" value="<?= htmlspecialchars($_POST['price'] ?? '') ?>" min="1" required>
            </div>
            
            <div class="form-group">
                <label>Pilih Gambar Produk (JPG/PNG):</label>
                <input type="file" name="image_file" accept="image/*" required>
                <small style="color: #888;">Gambar akan otomatis tersimpan di folder assets/images/</small>
            </div>

            <div class="form-group">
                <label>Deskripsi:</label>
                <textarea name="description_id" required><?= htmlspecialchars($_POST['description_id'] ?? '') ?></textarea>
            </div>

            <div class="form-group">
                <label>Aroma Utama (Notes):</label>
                <input type="text" name="notes" value="<?= htmlspecialchars($_POST['notes'] ?? '') ?>" placeholder="Contoh: Bergamot, Rose, Oud" required>
            </div>
            
            <div class="form-group">
                <label>Gender:</label>
                <select name="gender" required>
                    <option value="Wanita" <?= (($_POST['gender'] ?? '') == 'Wanita' ? 'selected' : '') ?>>Wanita</option>
                    <option value="Pria" <?= (($_POST['gender'] ?? '') == 'Pria' ? 'selected' : '') ?>>Pria</option>
                    <option value="Unisex" <?= (($_POST['gender'] ?? '') == 'Unisex' ? 'selected' : '') ?>>Unisex</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Kategori:</label>
                <select name="category" required>
                    <option value="Koleksi" <?= (($_POST['category'] ?? '') == 'Koleksi' ? 'selected' : '') ?>>Koleksi Biasa</option>
                    <option value="Eksklusif" <?= (($_POST['category'] ?? '') == 'Eksklusif' ? 'selected' : '') ?>>Eksklusif</option>
                </select>
            </div>

            <button type="submit" class="btn-submit">Simpan Produk</button>
        </form>

        <a href="admin_dashboard.php" class="back-link">← Kembali ke Dashboard</a>
    </div>

</body>
</html>