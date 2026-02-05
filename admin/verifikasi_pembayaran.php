<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $aksi = $_POST['aksi'];
    
    $status = 'pending';
    if ($aksi == 'terima') {
        $status = 'selesai';
    } elseif ($aksi == 'tolak') {
        $status = 'dibatalkan';
        // Optional: kembalikan stok jika dibatalkan (tapi logikanya stok sudah berkurang saat order)
        // Jika pembatalan restock:
        // $conn->query("UPDATE produk SET stok = stok + (SELECT quantity FROM orders WHERE id = $id) WHERE id = (SELECT product_id FROM orders WHERE id = $id)");
    }

    $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $id);

    if ($stmt->execute()) {
        header("Location: pesanan.php?status=verified");
    } else {
        echo "Error: " . $conn->error;
    }
    $stmt->close();
}
?>
