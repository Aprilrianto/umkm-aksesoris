<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];
$sql = "SELECT * FROM produk WHERE id = '$id'";
$result = $conn->query($sql);
$produk = $result->fetch_assoc();

if (!$produk) {
    echo "Produk tidak ditemukan.";
    exit();
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $qty = $_POST['quantity'];
    $nama = $_POST['nama_penerima'];
    $hp = $_POST['no_telfon'];
    $alamat = $_POST['alamat'];
    $user_id = $_SESSION['user_id'];
    $total = $produk['harga'] * $qty;

    // Server-side stock validation
    if ($qty > $produk['stok']) {
        $error = "Stok tidak mencukupi!";
    } elseif ($qty <= 0) {
        $error = "Jumlah pesanan minimal 1.";
    } else {
        // Transaction for safety
        $conn->begin_transaction();
        try {
            // 1. Insert Order
            $stmt = $conn->prepare("INSERT INTO orders (user_id, product_id, quantity, total_price, status, nama_penerima, no_telfon, alamat) VALUES (?, ?, ?, ?, 'pending', ?, ?, ?)");
            $stmt->bind_param("iiidsss", $user_id, $id, $qty, $total, $nama, $hp, $alamat);
            $stmt->execute();

            // 2. Deduct Stock
            $conn->query("UPDATE produk SET stok = stok - $qty WHERE id = '$id'");

            $conn->commit();
            header("Location: index.php?status=order_success");
            exit();

        } catch (Exception $e) {
            $conn->rollback();
            $error = "Terjadi kesalahan sistem.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Checkout - <?php echo $produk['nama']; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav>
        <a href="index.php" class="logo">FreshFruit.Id</a>
    </nav>
    <div class="container" style="max-width: 800px; margin-top: 50px;">
        <h2>Form Pemesanan</h2>
        
        <?php if($error) echo "<p style='color:red'>$error</p>"; ?>

        <div style="display: flex; gap: 30px; margin-top: 30px;">
            <div style="flex: 1;">
                <img src="<?php echo !empty($produk['gambar']) ? 'uploads/'.$produk['gambar'] : 'https://placehold.co/400'; ?>" style="width: 100%; border-radius: 10px;">
                <h3><?php echo $produk['nama']; ?></h3>
                <p>Harga: Rp <?php echo number_format($produk['harga'], 0, ',', '.'); ?></p>
                <p>Sisa Stok: <strong><?php echo $produk['stok']; ?></strong></p>
            </div>
            
            <form method="POST" style="flex: 2;">
                <div class="form-group">
                    <label>Jumlah Pesan</label>
                    <input type="number" id="qty" name="quantity" min="1" max="<?php echo $produk['stok']; ?>" required value="1" oninput="updateTotal()">
                </div>
                
                <div class="form-group">
                    <label>Nama Penerima</label>
                    <input type="text" name="nama_penerima" required value="<?php echo $_SESSION['user_nama']; ?>">
                </div>

                <div class="form-group">
                    <label>No. WhatsApp / HP</label>
                    <input type="text" name="no_telfon" required placeholder="08xxxxx">
                </div>

                <div class="form-group">
                    <label>Alamat Lengkap Pengiriman</label>
                    <textarea name="alamat" required rows="3" placeholder="Jalan, RT/RW, Kelurahan, Kecamatan..."></textarea>
                </div>

                <h3 style="margin: 20px 0; color: #27ae60;">Total: Rp <span id="totalPrice"><?php echo number_format($produk['harga'], 0, ',', '.'); ?></span></h3>

                <button type="submit" class="btn" <?php echo ($produk['stok'] == 0) ? 'disabled style="background:grey; cursor:not-allowed;"' : ''; ?>>
                    <?php echo ($produk['stok'] > 0) ? 'Konfirmasi Pesanan' : 'Stok Habis'; ?>
                </button>
            </form>
        </div>
    </div>

    <script>
        const harga = <?php echo $produk['harga']; ?>;
        
        function updateTotal() {
            const qty = document.getElementById('qty').value;
            const max = <?php echo $produk['stok']; ?>;
            
            if (qty > max) {
                alert('Stok tidak mencukupi! Sisa: ' + max);
                document.getElementById('qty').value = max;
                return;
            }
            
            const total = qty * harga;
            document.getElementById('totalPrice').innerText = new Intl.NumberFormat('id-ID').format(total);
        }
    </script>
</body>
</html>
