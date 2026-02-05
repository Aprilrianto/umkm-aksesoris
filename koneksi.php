<?php
$host = 'localhost';
$user = 'root';
$pass = ''; // Default XAMPP password
$db   = 'umkm_aksesoris';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
