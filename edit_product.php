<?php
// =================================================================================
// 1. KODE PHP: OTENTIKASI, FETCH DATA LAMA & LOGIKA UPDATE DATA
// =================================================================================

require_once 'db_connect.php'; 

// --- OTENTIKASI ADMIN ---
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header("Location: index.php");
    exit();
}

$message = '';
$product_data = null;
$product_id = (int)($_GET['id'] ?? ($_POST['id'] ?? 0));

try {
    $pdo = get_pdo();

    if ($product_id > 0) {
        // --- AMBIL DATA PRODUK LAMA (GET/READ) ---
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$product_id]);
        $product_data = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$product_data) {
            die("Produk dengan ID {$product_id} tidak ditemukan.");
        }
    } else {
        die("ID Produk tidak valid.");
    }

    // --- LOGIKA UPDATE DATA (POST) ---
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = trim($_POST['name'] ?? '');
        $price = (int)($_POST['price'] ?? 0);
        $description_id = trim($_POST['description_id'] ?? '');
        $notes = trim($_POST['notes'] ?? '');
        $gender = trim($_POST['gender'] ?? '');
        $category = trim($_POST['category'] ?? '');
        $image_url = trim($_POST['image_url'] ?? ''); 

        // 1. Validasi sederhana
        if (empty($name) || $price <= 0 || empty($image_url)) {
            $message = '<div class="alert-error">Semua kolom wajib diisi dengan benar. Harga harus lebih dari 0.</div>';
        } else {
            
            // 2. Query untuk UPDATE data produk
            $sql = "UPDATE products SET 
                    name = ?, 
                    price = ?, 
                    description_id = ?, 
                    notes = ?, 
                    gender = ?, 
                    category = ?, 
                    image_url = ? 
                    WHERE id = ?";
            
            $stmt = $pdo->prepare($sql);
            $success = $stmt->execute([
                $name, 
                $price, 
                $description_id, 
                $notes, 
                $gender, 
                $category, 
                $image_url,
                $product_id
            ]);

            if ($success) {
                $message = '<div class="alert-success">Produk **' . htmlspecialchars($name) . '** berhasil diperbarui!</div>';
                // Update product_data agar form menampilkan data terbaru
                $product_data['name'] = $name;
                $product_data['price'] = $price;
                $product_data['description_id'] = $description_id;
                $product_data['notes'] = $notes;
                $product_data['gender'] = $gender;
                $product_data['category'] = $category;
                $product_data['image_url'] = $image_url;
            } else {
                $message = '<div class="alert-error">Gagal memperbarui produk. Coba lagi.</div>';
            }
        }
    }

} catch (PDOException $e) {
    die("Kesalahan Database: " . htmlspecialchars($e->getMessage()));
}

// Data yang akan digunakan untuk mengisi formulir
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
        /* CSS sama dengan add_product.php */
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
            margin: 0; padding: 0;
        }

        .container {
            max-width: 800px;
            margin: 40px auto;
            padding: 30px;
            background-color: var(--color-card-bg);
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        h1 {
            font-family: 'Cormorant Garamond', serif;
            color: var(--color-accent);
            text-align: center;
            margin-bottom: 30px;
        }
        
        .product-preview {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            gap: 20px;
        }
        .product-preview img {
            width: 80px;
            height: 80px;
            object-fit: contain;
            border: 1px solid var(--color-subtle-border);
            border-radius: 4px;
        }
        .product-preview p {
            margin: 0;
            font-size: 1.2em;
            font-weight: 600;
        }

        .form-group { margin-bottom: 20px; }
        .form-group label {
            display: block; margin-bottom: 8px; font-weight: 600;
            font-size: 0.9em; opacity: 0.9;
        }

        .form-group input[type="text"],
        .form-group input[type="number"],
        .form-group textarea,
        .form-group select {
            width: 100%; padding: 10px; border: 1px solid var(--color-subtle-border);
            border-radius: 4px; background-color: var(--color-background);
            color: var(--color-text); box-sizing: border-box;
            font-family: 'Montserrat', sans-serif; font-size: 1em;
        }
        
        .form-group textarea { resize: vertical; min-height: 100px; }

        .btn-submit {
            width: 100%; padding: 12px; margin-top: 15px;
            background-color: var(--color-accent); color: var(--color-contrast-text);
            border: none; border-radius: 4px; cursor: pointer;
            font-weight: 600; text-transform: uppercase;
            transition: background-color 0.3s;
        }
        .btn-submit:hover { background-color: var(--color-cream); }
        
        .alert-success {
            background-color: #1a4d1a; color: #ccffcc; padding: 15px;
            border-radius: 4px; margin-bottom: 20px;
        }
        .alert-error {
            background-color: #4d1a1a; color: #ffcccc; padding: 15px;
            border-radius: 4px; margin-bottom: 20px;
        }
        
        .back-link {
            display: block; text-align: center; margin-top: 20px; opacity: 0.8;
        }
    </style>
</head>
<body> 

    <div class="container">
        <h1>Edit Produk #<?= $product_id ?></h1>

        <?= $message ?>
        
        <div class="product-preview">
            <img src="<?= htmlspecialchars($product_data['image_url']) ?>" alt="Preview">
            <p><?= htmlspecialchars($product_data['name']) ?></p>
        </div>

        <form action="edit_product.php?id=<?= $product_id ?>" method="POST">
            <input type="hidden" name="id" value="<?= $product_id ?>">
            
            <div class="form-group">
                <label for="name">Nama Produk:</label>
                <input type="text" id="name" name="name" value="<?= htmlspecialchars($data_form['name']) ?>" required>
            </div>
            
            <div class="form-group">
                <label for="price">Harga (Rp):</label>
                <input type="number" id="price" name="price" value="<?= htmlspecialchars($data_form['price']) ?>" min="1" required>
            </div>
            
            <div class="form-group">
                <label for="image_url">URL Gambar Produk:</label>
                <input type="text" id="image_url" name="image_url" value="<?= htmlspecialchars($data_form['image_url']) ?>" required>
            </div>

            <div class="form-group">
                <label for="description_id">Deskripsi (Bahasa Indonesia):</label>
                <textarea id="description_id" name="description_id" required><?= htmlspecialchars($data_form['description_id']) ?></textarea>
            </div>

            <div class="form-group">
                <label for="notes">Notes/Aroma Utama:</label>
                <input type="text" id="notes" name="notes" value="<?= htmlspecialchars($data_form['notes']) ?>" required>
            </div>
            
            <div class="form-group">
                <label for="gender">Gender:</label>
                <select id="gender" name="gender" required>
                    <?php 
                        $genders = ['Wanita', 'Pria', 'Unisex'];
                        foreach ($genders as $g) {
                            $selected = ($data_form['gender'] == $g) ? 'selected' : '';
                            echo "<option value='{$g}' {$selected}>{$g}</option>";
                        }
                    ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="category">Kategori:</label>
                <select id="category" name="category" required>
                    <?php 
                        $categories = ['Koleksi', 'Eksklusif'];
                        foreach ($categories as $c) {
                            $selected = ($data_form['category'] == $c) ? 'selected' : '';
                            echo "<option value='{$c}' {$selected}>{$c}</option>";
                        }
                    ?>
                </select>
            </div>

            <button type="submit" class="btn-submit">Simpan Perubahan</button>
        </form>

        <a href="admin_dashboard.php" class="back-link">← Kembali ke Dashboard</a>
    </div>

</body>
</html>