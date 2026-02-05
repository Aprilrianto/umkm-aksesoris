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
    <title>Pengguna - Admin</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

    <div class="admin-wrapper">
        <div class="sidebar">
            <a href="index.php" class="logo">Admin Panel</a>
            <ul>
                <li><a href="index.php">Produk</a></li>
                <li><a href="pesanan.php">Pesanan</a></li>
                <li><a href="users.php" class="active">Pengguna Aktif</a></li>
                <li><a href="../index.php" target="_blank">Lihat Website</a></li>
                <li><a href="logout.php" style="color: #e74c3c;">Logout</a></li>
            </ul>
        </div>

        <div class="admin-content">
            <h2>Daftar Pengguna Aktif</h2>
            <div class="container" style="margin-top: 20px; padding: 0;">
                
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Bergabung Sejak</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT * FROM users ORDER BY created_at DESC";
                        $result = $conn->query($sql);
                        $no = 1;

                        if ($result->num_rows > 0) {
                            while($row = $result->fetch_assoc()) {
                                ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td><?php echo htmlspecialchars($row['nama']); ?></td>
                                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                                    <td><?php echo date('d M Y', strtotime($row['created_at'])); ?></td>
                                    <td>
                                        <a href="hapus_user.php?id=<?php echo $row['id']; ?>" class="delete-user-btn" style="color: white; background: #e74c3c; padding: 5px 10px; text-decoration: none; border-radius: 5px; font-size: 0.8rem;">Hapus</a>
                                    </td>
                                </tr>
                                <?php
                            }
                        } else {
                            echo "<tr><td colspan='5' style='text-align:center;'>Belum ada pengguna.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
                
                <!-- SweetAlert2 -->
                <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                <script>
                     const deleteLinks = document.querySelectorAll('.delete-user-btn');
                     deleteLinks.forEach(link => {
                        link.addEventListener('click', function(e) {
                            e.preventDefault();
                            const href = this.getAttribute('href');

                            Swal.fire({
                                title: 'Hapus Pengguna?',
                                text: "Semua riwayat pesanan pengguna ini juga akan ikut terhapus!",
                                icon: 'warning',
                                showCancelButton: true,
                                confirmButtonColor: '#d33',
                                cancelButtonColor: '#3085d6',
                                confirmButtonText: 'Ya, Hapus Semuanya'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    window.location.href = href;
                                }
                            })
                        });
                    });
                </script>
            </div>
        </div>
    </div>

</body>
</html>
