<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

include '../koneksi.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];
    
    // File Upload Handling
    $gambar = '';
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $filename = $_FILES['gambar']['name'];
        $filetype = $_FILES['gambar']['type'];
        $filesize = $_FILES['gambar']['size'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        if (in_array($ext, $allowed)) {
            // Generate unique name
            $new_filename = uniqid() . '.' . $ext;
            $destination = '../uploads/' . $new_filename;
            
            if (move_uploaded_file($_FILES['gambar']['tmp_name'], $destination)) {
                $gambar = $new_filename;
            } else {
                $error = "Gagal mengupload gambar.";
            }
        } else {
            $error = "Format gambar tidak valid (hanya jpg, jpeg, png, webp).";
        }
    }

    if (empty($error)) {
        $stok = $_POST['stok'];
        $stmt = $conn->prepare("INSERT INTO produk (nama, harga, deskripsi, gambar, stok) VALUES (?, ?, ?, ?, ?)");
        
        if ($stmt === false) {
            die("Error Preparing Statement: " . $conn->error . " (Kemungkinan kolom 'stok' belum ada di database. Silakan jalankan update_schema.php)");
        }

        $stmt->bind_param("sdssi", $nama, $harga, $deskripsi, $gambar, $stok);
        
        if ($stmt->execute()) {
            $success = "Produk berhasil ditambahkan!";
        } else {
            $error = "Gagal menyimpan ke database: " . $conn->error;
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk - Admin</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <nav>
        <a href="index.php" class="logo">Admin Panel</a>
        <ul>
            <li><a href="index.php">Kembali ke Dashboard</a></li>
        </ul>
    </nav>

    <div class="container">
        <h2>Tambah Produk Baru</h2>
        
        <?php if ($error): ?>
            <p style="color: red; margin-bottom: 1rem;"><?php echo $error; ?></p>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
            <script>
                Swal.fire({
                    title: 'Berhasil!',
                    text: '<?php echo $success; ?>',
                    icon: 'success',
                    confirmButtonText: 'OK'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = "index.php";
                    }
                });
            </script>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data" style="max-width: 600px; background: white; padding: 2rem; border-radius: 10px; box-shadow: var(--shadow);">
            <div class="form-group">
                <label>Nama Produk</label>
                <input type="text" name="nama" required>
            </div>
            
            <div class="form-group">
                <label>Harga (Rp)</label>
                <input type="number" name="harga" required>
            </div>

            <div class="form-group">
                <label>Stok</label>
                <input type="number" name="stok" required min="0" value="0">
            </div>
            
            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="deskripsi" rows="5"></textarea>
            </div>
            
            <div class="form-group">
                <label>Gambar Produk</label>
                <input type="file" name="gambar" accept="image/*">
                <small style="color: #666;">Format: JPG, PNG, WebP. Maks 2MB.</small>
            </div>

            <button type="submit" class="btn">Simpan Produk</button>
        </form>
    </div>
</body>
</html>
