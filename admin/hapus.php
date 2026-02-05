<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

include '../koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Ambil info gambar untuk dihapus
    $sql = "SELECT gambar FROM produk WHERE id = $id";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();

    // Hapus data dari DB
    $del = "DELETE FROM produk WHERE id = $id";
    if ($conn->query($del)) {
        // Hapus file gambar jika ada
        if (!empty($row['gambar']) && file_exists('../uploads/'.$row['gambar'])) {
            unlink('../uploads/'.$row['gambar']);
        }
    }
}

header('Location: index.php?status=deleted');
exit;
?>
