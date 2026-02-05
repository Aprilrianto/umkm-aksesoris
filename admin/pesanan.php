<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}
include '../koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan - Admin</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

    <div class="admin-wrapper">
        <div class="sidebar">
            <a href="index.php" class="logo">Admin Panel</a>
            <ul>
                <li><a href="index.php">Produk</a></li>
                <li><a href="pesanan.php" class="active">Pesanan</a></li>
                <li><a href="users.php">Pengguna Aktif</a></li>
                <li><a href="../index.php" target="_blank">Lihat Website</a></li>
                <li><a href="logout.php" style="color: #e74c3c;">Logout</a></li>
            </ul>
        </div>

        <div class="admin-content">
            <h2>Daftar Pesanan</h2>
            <div class="container" style="margin-top: 20px; padding: 0;">
                
                <button onclick="exportPDF()" class="btn" style="background:#e74c3c; margin-bottom:15px;">Export PDF</button>

                <!-- Hidden Header for PDF -->
                <div id="pdfHeader" style="display:none; text-align:center; mb-4;">
                    <h2>Laporan Penjualan</h2>
                    <p>Tanggal Cetak: <?php echo date('d F Y'); ?></p>
                    <hr>
                </div>

                <div id="printArea">
                    <table id="orderTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Penerima</th>
                                <th>Bukti Bayar</th>
                                <th>Produk & Qty</th>
                                <th>Total</th>
                                <th>Status / Verifikasi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "SELECT orders.id, orders.nama_penerima, orders.alamat, orders.no_telfon, orders.quantity, orders.bukti_bayar, produk.nama AS product_name, orders.total_price, orders.status, orders.created_at 
                                    FROM orders 
                                    JOIN produk ON orders.product_id = produk.id 
                                    ORDER BY orders.created_at DESC";
                            $result = $conn->query($sql);

                            if ($result->num_rows > 0) {
                                while($row = $result->fetch_assoc()) {
                                    $bukti = !empty($row['bukti_bayar']) ? '../uploads/bukti/'.$row['bukti_bayar'] : '';
                                    ?>
                                    <tr>
                                        <td>#<?php echo $row['id']; ?></td>
                                        <td>
                                            <strong><?php echo htmlspecialchars($row['nama_penerima']); ?></strong><br>
                                            <small><?php echo htmlspecialchars($row['no_telfon']); ?></small>
                                        </td>
                                        <td>
                                            <?php if($bukti): ?>
                                                <a href="<?php echo $bukti; ?>" target="_blank">
                                                    <img src="<?php echo $bukti; ?>" style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px; border: 1px solid #ddd;">
                                                </a>
                                            <?php else: ?>
                                                <span style="color:#bbb; font-size:0.8em;">Belum ada</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($row['product_name']); ?> <br> <small>x<?php echo $row['quantity']; ?></small></td>
                                        <td>Rp <?php echo number_format($row['total_price'], 0, ',', '.'); ?></td>
                                        <td>
                                            <?php if($row['status'] == 'menunggu_konfirmasi'): ?>
                                                <div style="display:flex; gap:5px; flex-direction:column;">
                                                    <form action="verifikasi_pembayaran.php" method="POST">
                                                        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                                        <input type="hidden" name="aksi" value="terima">
                                                        <button type="submit" style="background:#2ecc71; color:white; border:none; padding:5px 10px; border-radius:3px; cursor:pointer; width:100%;">Terima</button>
                                                    </form>
                                                    <form action="verifikasi_pembayaran.php" method="POST">
                                                        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                                        <input type="hidden" name="aksi" value="tolak">
                                                        <button type="submit" style="background:#e74c3c; color:white; border:none; padding:5px 10px; border-radius:3px; cursor:pointer; width:100%;">Tolak</button>
                                                    </form>
                                                </div>
                                            <?php elseif($row['status'] == 'selesai'): ?>
                                                <span style="color:#2ecc71; font-weight:bold;">Lunas / Selesai</span>
                                            <?php elseif($row['status'] == 'dibatalkan'): ?>
                                                <span style="color:#e74c3c;">Dibatalkan</span>
                                            <?php else: ?>
                                                <span style="background:#f1c40f; color:white; padding:3px 8px; border-radius:4px; font-size:0.8em;">Menunggu Pembayaran</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                echo "<tr><td colspan='6' style='text-align:center;'>Belum ada pesanan.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                
                <!-- html2pdf.js CDN -->
                <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
                <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                <script>
                    <?php if(isset($_GET['status']) && $_GET['status'] == 'verified'): ?>
                        Swal.fire('Berhasil!', 'Pembayaran telah diverifikasi.', 'success');
                    <?php endif; ?>

                    function exportPDF() {
                        const element = document.getElementById('printArea');
                        const header = document.getElementById('pdfHeader');
                        
                        // Show header temporarily
                        header.style.display = 'block';
                        element.insertBefore(header, element.firstChild);

                        const opt = {
                            margin:       10,
                            filename:     'Laporan_Pesanan_<?php echo date('Y-m-d'); ?>.pdf',
                            image:        { type: 'jpeg', quality: 0.98 },
                            html2canvas:  { scale: 2 },
                            jsPDF:        { unit: 'mm', format: 'a4', orientation: 'landscape' }
                        };
                        
                        html2pdf().set(opt).from(element).save().then(() => {
                            // Hide header again
                            header.style.display = 'none';
                        });
                    }
                </script>
            </div>
        </div>
    </div>

</body>
</html>
