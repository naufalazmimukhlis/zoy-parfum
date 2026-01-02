<?php
// =================================================================================
// 1. KODE PHP: OTENTIKASI, FETCH DATA LAMA & LOGIKA UPDATE DATA
// =================================================================================

// ⚠️ WAJIB: Memulai Session agar data login bisa terbaca
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Menyesuaikan path ke folder config
require_once '../config/db_connect.php'; 
$pdo = get_pdo();
// --- OTENTIKASI ADMIN ---
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    // Kembali ke index di root
    header("Location: ../index.php");
    exit();
}

$message = '';
$product_data = null;
$product_id = (int)($_GET['id'] ?? ($_POST['id'] ?? 0));

try {
    $pdo = get_pdo();

    if ($product_id > 0) {
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$product_id]);
        $product_data = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$product_data) {
            die("Produk dengan ID {$product_id} tidak ditemukan.");
        }
    } else {
        die("ID Produk tidak valid.");
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = trim($_POST['name'] ?? '');
        $price = (int)($_POST['price'] ?? 0);
        $description_id = trim($_POST['description_id'] ?? '');
        $notes = trim($_POST['notes'] ?? '');
        $gender = trim($_POST['gender'] ?? '');
        $category = trim($_POST['category'] ?? '');
        $image_url = trim($_POST['image_url'] ?? ''); 

        if (empty($name) || $price <= 0 || empty($image_url)) {
            $message = '<div class="alert-error">Semua kolom wajib diisi dengan benar.</div>';
        } else {
            $sql = "UPDATE products SET name = ?, price = ?, description_id = ?, notes = ?, gender = ?, category = ?, image_url = ? WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            $success = $stmt->execute([$name, $price, $description_id, $notes, $gender, $category, $image_url, $product_id]);

            if ($success) {
                $message = '<div class="alert-success">Produk <strong>' . htmlspecialchars($name) . '</strong> berhasil diperbarui!</div>';
                // Refresh data untuk tampilan form agar data terbaru muncul
                $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
                $stmt->execute([$product_id]);
                $product_data = $stmt->fetch(PDO::FETCH_ASSOC);
            } else {
                $message = '<div class="alert-error">Gagal memperbarui produk.</div>';
            }
        }
    }
} catch (PDOException $e) {
    die("Kesalahan Database: " . htmlspecialchars($e->getMessage()));
}

$data_form = $_POST ? $_POST : $product_data;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk #<?= $product_id ?> | Admin ZOY</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600&family=Montserrat:wght@400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --color-text: #EAEAEA; --color-background: #1A1A1A; --color-accent: #B8860B; 
            --color-cream: #FFDEAD; --color-subtle-border: #333333; --color-card-bg: #222222;
            --color-contrast-text: #1A1A1A; 
        }
        body { font-family: 'Montserrat', sans-serif; background-color: var(--color-background); color: var(--color-text); margin: 0; padding: 20px; }
        .container { max-width: 800px; margin: 40px auto; padding: 30px; background-color: var(--color-card-bg); border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.3); }
        h1 { font-family: 'Cormorant Garamond', serif; color: var(--color-accent); text-align: center; margin-bottom: 30px; }
        .product-preview { display: flex; align-items: center; justify-content: center; margin-bottom: 25px; gap: 20px; padding: 15px; border: 1px dashed var(--color-subtle-border); border-radius: 8px; }
        .product-preview img { width: 100px; height: 100px; object-fit: cover; border: 1px solid var(--color-accent); border-radius: 4px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 600; color: var(--color-cream); font-size: 0.9em; }
        .form-group input, .form-group textarea, .form-group select { width: 100%; padding: 12px; border: 1px solid var(--color-subtle-border); background: #2a2a2a; color: var(--color-text); border-radius: 4px; box-sizing: border-box; }
        .btn-submit { width: 100%; padding: 14px; background: var(--color-accent); color: var(--color-contrast-text); border: none; border-radius: 4px; font-weight: 700; cursor: pointer; text-transform: uppercase; transition: 0.3s; }
        .btn-submit:hover { background: var(--color-cream); }
        .alert-success { background: #1a4d1a; color: #ccffcc; padding: 15px; border-radius: 4px; margin-bottom: 20px; text-align: center; }
        .alert-error { background: #4d1a1a; color: #ffcccc; padding: 15px; border-radius: 4px; margin-bottom: 20px; text-align: center; }
        .back-link { display: block; text-align: center; margin-top: 25px; color: var(--color-accent); text-decoration: none; font-weight: 600; }
        .back-link:hover { text-decoration: underline; }
    </style>
</head>
<body> 
    <div class="container">
        <h1>Edit Produk #<?= $product_id ?></h1>
        
        <?= $message ?>

        <div class="product-preview">
            <img src="../<?= htmlspecialchars($product_data['image_url']) ?>" alt="Preview">
            <div>
                <small style="color: #888;">Preview Saat Ini:</small>
                <p style="margin: 5px 0; font-weight: 600;"><?= htmlspecialchars($product_data['name']) ?></p>
            </div>
        </div>

        <form action="edit_product.php?id=<?= $product_id ?>" method="POST">
            <input type="hidden" name="id" value="<?= $product_id ?>">
            
            <div class="form-group">
                <label>Nama Produk:</label>
                <input type="text" name="name" value="<?= htmlspecialchars($data_form['name']) ?>" required>
            </div>

            <div class="form-group">
                <label>Harga (Rp):</label>
                <input type="number" name="price" value="<?= htmlspecialchars($data_form['price']) ?>" min="1" required>
            </div>

            <div class="form-group">
                <label>Path/URL Gambar:</label>
                <input type="text" name="image_url" value="<?= htmlspecialchars($data_form['image_url']) ?>" required>
                <small style="color: #888;">Contoh: gambar/produk1.jpg</small>
            </div>

            <div class="form-group">
                <label>Deskripsi:</label>
                <textarea name="description_id" rows="4" required><?= htmlspecialchars($data_form['description_id']) ?></textarea>
            </div>

            <div class="form-group">
                <label>Notes (Aroma):</label>
                <input type="text" name="notes" value="<?= htmlspecialchars($data_form['notes']) ?>" required>
            </div>

            <div class="form-group">
                <label>Gender:</label>
                <select name="gender">
                    <?php foreach (['Wanita', 'Pria', 'Unisex'] as $g): ?>
                        <option value="<?= $g ?>" <?= ($data_form['gender'] == $g ? 'selected' : '') ?>><?= $g ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Kategori:</label>
                <select name="category">
                    <?php foreach (['Koleksi', 'Eksklusif'] as $c): ?>
                        <option value="<?= $c ?>" <?= ($data_form['category'] == $c ? 'selected' : '') ?>><?= $c ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" class="btn-submit">Simpan Perubahan</button>
        </form>

        <a href="admin_dashboard.php" class="back-link">← Kembali ke Dashboard</a>
    </div>
</body>
</html>