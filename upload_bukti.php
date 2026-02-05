<?php
session_start();
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['bukti']) && isset($_POST['order_id'])) {
    
    $order_id = $_POST['order_id'];
    $file = $_FILES['bukti'];
    
    // Validasi
    $allowed = ['jpg', 'jpeg', 'png', 'webp'];
    $filename = $file['name'];
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    
    if (in_array($ext, $allowed)) {
        $new_name = 'bukti_' . $order_id . '_' . uniqid() . '.' . $ext;
        $destination = 'uploads/bukti/' . $new_name;
        
        if (move_uploaded_file($file['tmp_name'], $destination)) {
            // Update DB
            $stmt = $conn->prepare("UPDATE orders SET bukti_bayar = ?, status = 'menunggu_konfirmasi' WHERE id = ?");
            $stmt->bind_param("si", $new_name, $order_id);
            
            if ($stmt->execute()) {
                header("Location: pesanan_saya.php?status=upload_success");
            } else {
                echo "Database Error: " . $conn->error;
            }
        } else {
            echo "Gagal upload file.";
        }
    } else {
        echo "Format file tidak valid.";
    }
}
?>
