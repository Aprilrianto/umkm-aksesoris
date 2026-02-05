<?php
include 'koneksi.php';

// Add bukti_bayar column
$sql1 = "ALTER TABLE orders ADD COLUMN bukti_bayar VARCHAR(255) DEFAULT NULL";
if ($conn->query($sql1) === TRUE) {
    echo "Column 'bukti_bayar' added successfully.<br>";
} else {
    echo "Error adding column: " . $conn->error . "<br>";
}

// Update ENUM to include 'menunggu_konfirmasi'
// Current: 'pending', 'selesai', 'dibatalkan'
// New: 'pending', 'menunggu_konfirmasi', 'selesai', 'dibatalkan'
$sql2 = "ALTER TABLE orders MODIFY COLUMN status ENUM('pending', 'menunggu_konfirmasi', 'selesai', 'dibatalkan') DEFAULT 'pending'";
if ($conn->query($sql2) === TRUE) {
    echo "ENUM status updated successfully.<br>";
} else {
    echo "Error updating ENUM: " . $conn->error . "<br>";
}

// Create uploads/bukti directory if not exists
if (!file_exists('uploads/bukti')) {
    mkdir('uploads/bukti', 0777, true);
    echo "Directory 'uploads/bukti' created.<br>";
}

echo "Schema update complete.";
?>
