<?php
include 'koneksi.php';
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jualan Buah - Segar Setiap Hari</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Navigasi -->
    <nav>
        <a href="index.php" class="logo">FreshFruit.Id</a>
        <ul>
            <li><a href="#beranda">Beranda</a></li>
            <li><a href="#tentang">Tentang</a></li>
            <li><a href="#produk">Produk</a></li>
            
            <?php if(isset($_SESSION['user_id'])): ?>
                <li><a href="pesanan_saya.php">Pesanan Saya</a></li>
                <li><a href="#">Halo, <?php echo htmlspecialchars($_SESSION['user_nama']); ?></a></li>
                <li><a href="logout.php" style="color: red;">Logout</a></li>
            <?php else: ?>
                <li><a href="login.php">Masuk</a></li>
                <li><a href="register.php" class="login-btn">Daftar</a></li>
            <?php endif; ?>
        </ul>
    </nav>

    <!-- Hero Section -->
    <section id="beranda" class="hero">
        <div class="hero-content">
            <h1>Kesegaran Alam untuk Hidup Sehat</h1>
            <p>Dapatkan buah-buahan segar kualitas premium langsung dari kebun pilihan.</p>
            <a href="#produk" class="btn">Belanja Sekarang</a>
        </div>
    </section>

    <!-- Tentang Kami -->
    <section id="tentang" class="container">
        <h2 class="section-title">Kenapa Memilih Kami?</h2>
        <div class="about-grid">
            <div class="about-img">
                <img src="https://images.unsplash.com/photo-1542838132-92c53300491e?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" alt="Tentang Jualan Buah">
            </div>
            <div class="about-text">
                <p>Jualan Buah hadir untuk memenuhi kebutuhan nutrisi harian Anda. Kami bekerja sama langsung dengan petani lokal untuk memastikan buah yang Anda terima selalu segar, manis, dan bebas bahan pengawet berbahaya.</p>
                <br>
                <p>Kami percaya bahwa hidup sehat dimulai dari apa yang kita konsumsi. Oleh karena itu, kami berkomitmen untuk menyediakan buah-buahan terbaik dengan proses pengiriman yang cepat dan higienis.</p>
            </div>
        </div>
    </section>

    <!-- Produk -->
    <section id="produk" class="container">
        <h2 class="section-title">Pilihan Buah Segar</h2>
        <div class="product-grid">
            <?php
            $sql = "SELECT * FROM produk ORDER BY id DESC";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    // Cek jika ada gambar, jika tidak pakai placeholder
                    $gambar = !empty($row['gambar']) ? 'uploads/'.$row['gambar'] : 'https://placehold.co/400x400/orange/white?text=Segar';
                    ?>
                    <div class="product-card">
                        <img src="<?php echo $gambar; ?>" alt="<?php echo $row['nama']; ?>">
                        <div class="product-info">
                            <h3><?php echo $row['nama']; ?></h3>
                            <p class="price">Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></p>
                            <p>Stok: <strong><?php echo $row['stok']; ?></strong></p>
                            <p><?php echo substr($row['deskripsi'], 0, 100); ?>...</p>
                            
                            <?php if ($row['stok'] > 0): ?>
                                <a href="checkout.php?id=<?php echo $row['id']; ?>" class="btn-order">Pesan Sekarang</a>
                            <?php else: ?>
                                <button class="btn-order" style="background:#ccc; cursor:not-allowed;" disabled>Stok Habis</button>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php
                }
            } else {
                echo "<p style='text-align:center; width:100%; color: #888;'>Belum ada produk buah yang tersedia saat ini.</p>";
            }
            ?>
        </div>
    </section>

    <!-- Footer with Location & Contact -->
    <footer id="kontak">
        <div class="footer-container">
            <div class="footer-grid">
                <!-- Left: Maps -->
                <div class="footer-map">
                    <h3>Lokasi Kami</h3>
                    <div class="map-frame">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.052737525385!2d106.82424031476906!3d-6.256784995471413!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f3d91763952d%3A0xc3f7a43f8e02613d!2sJl.%20Kemang%20Raya%2C%20Jakarta%20Selatan%2C%20Daerah%20Khusus%20Ibukota%20Jakarta!5e0!3m2!1sid!2sid!4v1626084428352!5m2!1sid!2sid" width="100%" height="250" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                    </div>
                </div>
                
                <!-- Right: Contact Info -->
                <div class="footer-info">
                    <h3>Hubungi Kami</h3>
                    <p>Jualan Buah hadir untuk memenuhi kebutuhan nutrisi harian Anda.</p>
                    
                    <div class="contact-details">
                        <p><strong>Alamat:</strong><br>Jl. Kemang Raya, Jakarta Selatan</p>
                        <p><strong>Kontak:</strong><br>0812-3456-7890</p>
                    </div>


                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> FreshFruit.Id. All rights reserved. | <a href="admin/login.php" style="color: #bbb; text-decoration: none;">Login Admin</a></p>
            </div>
        </div>
    </footer>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <?php if (isset($_GET['status']) && $_GET['status'] == 'order_success'): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                title: 'Pesanan Berhasil!',
                text: 'Terima kasih telah berbelanja. Admin akan segera memproses pesanan Anda.',
                icon: 'success',
                confirmButtonText: 'OK'
            }).then(() => {
                window.history.replaceState(null, null, window.location.pathname);
            });
        });
    </script>
    <?php endif; ?>
</body>
</html>
