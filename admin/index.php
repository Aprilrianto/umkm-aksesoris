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
    <title>Dashboard Admin - Jualan Buah</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

    <div class="admin-wrapper">
        <!-- Sidebar -->
        <div class="sidebar">
            <a href="index.php" class="logo">Admin Panel</a>
            <ul>
                <li><a href="index.php" class="active">Produk</a></li>
                <li><a href="pesanan.php">Pesanan</a></li>
                <li><a href="users.php">Pengguna Aktif</a></li>
                <li><a href="../index.php" target="_blank">Lihat Website</a></li>
                <li><a href="logout.php" style="color: #e74c3c;">Logout</a></li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="admin-content">

    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h2 style="margin-bottom: 0;">Daftar Produk</h2>
            <a href="tambah.php" class="btn">+ Tambah Produk</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Gambar</th>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT * FROM produk ORDER BY id DESC";
                $result = $conn->query($sql);
                $no = 1;

                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        $gambar = !empty($row['gambar']) ? '../uploads/'.$row['gambar'] : 'https://via.placeholder.com/50';
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><img src="<?php echo $gambar; ?>" alt="img" width="50" height="50" style="object-fit:cover; border-radius:5px;"></td>
                            <td><?php echo $row['nama']; ?></td>
                            <td>Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></td>
                            <td><?php echo $row['stok']; ?></td>
                            <td class="action-links">
                                <a href="ubah.php?id=<?php echo $row['id']; ?>" class="edit-btn">Ubah</a>
<a href="hapus.php?id=<?php echo $row['id']; ?>" class="delete-btn">Hapus</a>
                            </td>
                        </tr>
                        <?php
                    }
                } else {
                    echo "<tr><td colspan='5' style='text-align:center;'>Belum ada data produk.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>


    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // Konfirmasi Hapus
        const deleteLinks = document.querySelectorAll('.delete-btn');
        deleteLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const href = this.getAttribute('href');

                Swal.fire({
                    title: 'Yakin ingin menghapus?',
                    text: "Data yang dihapus tidak bisa dikembalikan!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = href;
                    }
                })
            });
        });

        // Cek parameter status untuk alert sukses delete
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('status') === 'deleted') {
            Swal.fire({
                title: 'Terhapus!',
                text: 'Data produk berhasil dihapus.',
                icon: 'success',
                confirmButtonText: 'OK'
            });
            // Bersihkan URL
            window.history.replaceState(null, null, window.location.pathname);
        }
    </script>

        </div> <!-- End admin-content -->
    </div> <!-- End admin-wrapper -->
</body>
</html>
