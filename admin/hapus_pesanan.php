<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Optional: Return stock logic could be added here if needed, 
    // but for now we just delete the record as per request.
    
    $stmt = $conn->prepare("DELETE FROM orders WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: pesanan.php?status=deleted");
    } else {
        echo "Error: " . $conn->error;
    }
    $stmt->close();
}
?>
