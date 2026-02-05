<?php
include 'koneksi.php';

// Add stok to produk
$sql = "SHOW COLUMNS FROM produk LIKE 'stok'";
$result = $conn->query($sql);
if ($result->num_rows == 0) {
    $conn->query("ALTER TABLE produk ADD COLUMN stok INT NOT NULL DEFAULT 0");
    echo "Added 'stok' column to 'produk' table.\n";
}

// Add columns to orders
$columns = [
    'nama_penerima' => "VARCHAR(255) NOT NULL DEFAULT ''",
    'alamat' => "TEXT",
    'no_telfon' => "VARCHAR(20) NOT NULL DEFAULT ''"
];

foreach ($columns as $col => $def) {
    $sql = "SHOW COLUMNS FROM orders LIKE '$col'";
    $result = $conn->query($sql);
    if ($result->num_rows == 0) {
        $conn->query("ALTER TABLE orders ADD COLUMN $col $def");
        echo "Added '$col' column to 'orders' table.\n";
    }
}

echo "Schema update verified.\n";
?>
