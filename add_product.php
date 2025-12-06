<?php
// =================================================================================
// 1. KODE PHP: OTENTIKASI & LOGIKA INSERT DATA PRODUK BARU
// =================================================================================

// Pastikan file koneksi database dan session sudah dimulai
require_once 'db_connect.php'; 

// --- OTENTIKASI ADMIN ---
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header("Location: index.php");
    exit();
}

$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Ambil dan sanitasi data input
    $name = trim($_POST['name'] ?? '');
    $price = (int)($_POST['price'] ?? 0);
    $description_id = trim($_POST['description_id'] ?? '');
    $notes = trim($_POST['notes'] ?? '');
    $gender = trim($_POST['gender'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $image_url = trim($_POST['image_url'] ?? ''); 

    // 2. Validasi sederhana
    if (empty($name) || $price <= 0 || empty($image_url)) {
        $message = '<div class="alert-error">Semua kolom wajib diisi dengan benar. Harga harus lebih dari 0.</div>';
    } else {
        try {
            $pdo = get_pdo();
            
            // Query untuk INSERT data produk baru
            $sql = "INSERT INTO products (name, price, description_id, notes, gender, category, image_url) 
                    VALUES (?, ?, ?, ?, ?, ?, ?)";
            
            $stmt = $pdo->prepare($sql);
            $success = $stmt->execute([
                $name, 
                $price, 
                $description_id, 
                $notes, 
                $gender, 
                $category, 
                $image_url
            ]);

            if ($success) {
                $message = '<div class="alert-success">Produk **' . htmlspecialchars($name) . '** berhasil ditambahkan!</div>';
                // Reset nilai input setelah berhasil
                unset($name, $price, $description_id, $notes, $gender, $category, $image_url);
            } else {
                $message = '<div class="alert-error">Gagal menambahkan produk. Coba lagi.</div>';
            }

        } catch (PDOException $e) {
            $message = '<div class="alert-error">Kesalahan Database: ' . htmlspecialchars($e->getMessage()) . '</div>';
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
        /* --- VARIABLE COLORS (Sama dengan admin_dashboard.php) --- */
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

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            font-size: 0.9em;
            opacity: 0.9;
        }

        .form-group input[type="text"],
        .form-group input[type="number"],
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid var(--color-subtle-border);
            border-radius: 4px;
            background-color: var(--color-background);
            color: var(--color-text);
            box-sizing: border-box;
            font-family: 'Montserrat', sans-serif;
            font-size: 1em;
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }

        .btn-submit {
            width: 100%;
            padding: 12px;
            margin-top: 15px;
            background-color: var(--color-accent);
            color: var(--color-contrast-text);
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 600;
            text-transform: uppercase;
            transition: background-color 0.3s;
        }
        .btn-submit:hover { background-color: var(--color-cream); }
        
        .alert-success {
            background-color: #1a4d1a;
            color: #ccffcc;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        .alert-error {
            background-color: #4d1a1a;
            color: #ffcccc;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        
        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            opacity: 0.8;
        }
    </style>
</head>
<body> 

    <div class="container">
        <h1>Tambah Produk Baru</h1>

        <?= $message ?>

        <form action="add_product.php" method="POST">
            
            <div class="form-group">
                <label for="name">Nama Produk:</label>
                <input type="text" id="name" name="name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
            </div>
            
            <div class="form-group">
                <label for="price">Harga (Rp):</label>
                <input type="number" id="price" name="price" value="<?= htmlspecialchars($_POST['price'] ?? '') ?>" min="1" required>
            </div>
            
            <div class="form-group">
                <label for="image_url">URL Gambar Produk:</label>
                <input type="text" id="image_url" name="image_url" value="<?= htmlspecialchars($_POST['image_url'] ?? '') ?>" placeholder="misal: gambar/nama_file.png" required>
            </div>

            <div class="form-group">
                <label for="description_id">Deskripsi (Bahasa Indonesia):</label>
                <textarea id="description_id" name="description_id" required><?= htmlspecialchars($_POST['description_id'] ?? '') ?></textarea>
            </div>

            <div class="form-group">
                <label for="notes">Notes/Aroma Utama:</label>
                <input type="text" id="notes" name="notes" value="<?= htmlspecialchars($_POST['notes'] ?? '') ?>" required>
            </div>
            
            <div class="form-group">
                <label for="gender">Gender:</label>
                <select id="gender" name="gender" required>
                    <option value="Wanita" <?= (($_POST['gender'] ?? '') == 'Wanita' ? 'selected' : '') ?>>Wanita</option>
                    <option value="Pria" <?= (($_POST['gender'] ?? '') == 'Pria' ? 'selected' : '') ?>>Pria</option>
                    <option value="Unisex" <?= (($_POST['gender'] ?? '') == 'Unisex' ? 'selected' : '') ?>>Unisex</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="category">Kategori:</label>
                <select id="category" name="category" required>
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