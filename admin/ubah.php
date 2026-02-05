<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

include '../koneksi.php';

$id = $_GET['id'];
$sql = "SELECT * FROM produk WHERE id = $id";
$result = $conn->query($sql);
$data = $result->fetch_assoc();

if (!$data) {
    echo "Produk tidak ditemukan!";
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];
    $gambar_lama = $_POST['gambar_lama'];
    
    $gambar = $gambar_lama;

    // Cek jika ada upload gambar baru
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $filename = $_FILES['gambar']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        if (in_array($ext, $allowed)) {
            $new_filename = uniqid() . '.' . $ext;
            $destination = '../uploads/' . $new_filename;
            
            if (move_uploaded_file($_FILES['gambar']['tmp_name'], $destination)) {
                $gambar = $new_filename;
                // Optional: Hapus gambar lama jika bukan placeholder/default
                if (file_exists('../uploads/'.$gambar_lama) && !empty($gambar_lama)) {
                    unlink('../uploads/'.$gambar_lama);
                }
            }
        } else {
            $error = "Format gambar tidak valid.";
        }
    }

    if (empty($error)) {
        $stok = $_POST['stok'];
        $stmt = $conn->prepare("UPDATE produk SET nama=?, harga=?, deskripsi=?, gambar=?, stok=? WHERE id=?");
        $stmt->bind_param("sdssii", $nama, $harga, $deskripsi, $gambar, $stok, $id);
        
        if ($stmt->execute()) {
            $success = "Produk berhasil diperbarui!";
            // Refresh data
            $result = $conn->query($sql);
            $data = $result->fetch_assoc();
        } else {
            $error = "Gagal mengupdate database.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Produk - Admin</title>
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
        <h2>Ubah Produk</h2>
        
        <?php if ($success): ?>
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
            <script>
                Swal.fire({
                    title: 'Berhasil!',
                    text: '<?php echo $success; ?>',
                    icon: 'success',
                    confirmButtonText: 'OK'
                }).then((result) => {
                    window.location.href = "index.php";
                });
            </script>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data" style="max-width: 600px; background: white; padding: 2rem; border-radius: 10px; box-shadow: var(--shadow);">
            <div class="form-group">
                <label>Nama Produk</label>
                <input type="text" name="nama" value="<?php echo $data['nama']; ?>" required>
            </div>
            
            <div class="form-group">
                <label>Harga (Rp)</label>
                <input type="number" name="harga" value="<?php echo $data['harga']; ?>" required>
            </div>

            <div class="form-group">
                <label>Stok</label>
                <input type="number" name="stok" required min="0" value="<?php echo isset($data['stok']) ? $data['stok'] : 0; ?>">
            </div>
            
            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="deskripsi" rows="5"><?php echo $data['deskripsi']; ?></textarea>
            </div>
            
            <div class="form-group">
                <label>Gambar Produk (Biarkan kosong jika tidak ingin mengubah)</label>
                <?php if (!empty($data['gambar'])): ?>
                    <img src="../uploads/<?php echo $data['gambar']; ?>" width="100" style="margin-bottom: 10px; display:block;">
                <?php endif; ?>
                <input type="hidden" name="gambar_lama" value="<?php echo $data['gambar']; ?>">
                <input type="file" name="gambar" accept="image/*">
            </div>

            <button type="submit" class="btn">Simpan Perubahan</button>
        </form>
    </div>
</body>
</html>
