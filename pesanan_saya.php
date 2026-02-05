<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Pesanan Saya - FreshFruit.Id</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav>
        <a href="index.php" class="logo">FreshFruit.Id</a>
        <ul>
            <li><a href="index.php">Kembali ke Beranda</a></li>
        </ul>
    </nav>
    <div class="container" style="margin-top: 50px;">
        <h2>Riwayat Pesanan Saya</h2>
        
        <?php if (isset($_GET['status']) && $_GET['status'] == 'upload_success'): ?>
            <p style="color: green; background: #e8f5e9; padding: 10px; border-radius: 5px;">Bukti pembayaran berhasil diupload! Mohon tunggu konfirmasi admin.</p>
        <?php endif; ?>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Produk</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT orders.*, produk.nama AS product_name 
                        FROM orders 
                        JOIN produk ON orders.product_id = produk.id 
                        WHERE orders.user_id = '$user_id' 
                        ORDER BY orders.created_at DESC";
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        ?>
                        <tr>
                            <td>#<?php echo $row['id']; ?></td>
                            <td><?php echo htmlspecialchars($row['product_name']); ?> <br> <small>Qty: <?php echo $row['quantity']; ?></small></td>
                            <td>Rp <?php echo number_format($row['total_price'], 0, ',', '.'); ?></td>
                            <td>
                                <?php if($row['status'] == 'pending'): ?>
                                    <span style="background: #f1c40f; color: white; padding: 3px 8px; border-radius: 4px;">Belum Bayar</span>
                                <?php elseif($row['status'] == 'menunggu_konfirmasi'): ?>
                                    <span style="background: #3498db; color: white; padding: 3px 8px; border-radius: 4px;">Menunggu Konfirmasi</span>
                                <?php elseif($row['status'] == 'selesai'): ?>
                                    <span style="background: #2ecc71; color: white; padding: 3px 8px; border-radius: 4px;">Selesai</span>
                                <?php else: ?>
                                    <span style="background: #e74c3c; color: white; padding: 3px 8px; border-radius: 4px;">Dibatalkan</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($row['status'] == 'pending'): ?>
                                    <!-- Tombol Upload -->
                                    <button onclick="showUploadModal(<?php echo $row['id']; ?>)" class="btn" style="padding: 5px 10px; font-size: 0.9em;">Upload Bukti Bayar</button>
                                <?php elseif($row['status'] == 'menunggu_konfirmasi'): ?>
                                    <small>Bukti terkirim</small>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php
                    }
                } else {
                    echo "<tr><td colspan='5' style='text-align:center;'>Belum ada pesanan.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <!-- Modal Upload -->
    <div id="uploadModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); align-items:center; justify-content:center;">
        <div style="background:white; padding:20px; border-radius:10px; width:90%; max-width:400px;">
            <h3>Upload Bukti Pembayaran</h3>
            <form action="upload_bukti.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="order_id" id="modalOrderId">
                <div class="form-group">
                    <label>Pilih Foto Transfer</label>
                    <input type="file" name="bukti" accept="image/*" required>
                </div>
                <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:20px;">
                    <button type="button" onclick="closeModal()" style="background:#7f8c8d; color:white; border:none; padding:8px 15px; border-radius:5px; cursor:pointer;">Batal</button>
                    <button type="submit" class="btn">Kirim</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function showUploadModal(id) {
            document.getElementById('modalOrderId').value = id;
            document.getElementById('uploadModal').style.display = 'flex';
        }
        function closeModal() {
            document.getElementById('uploadModal').style.display = 'none';
        }
    </script>
</body>
</html>
