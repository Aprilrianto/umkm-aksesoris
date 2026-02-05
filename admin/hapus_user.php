<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $conn->begin_transaction();

    try {
        // 1. Delete user's orders first (Foreign Key constraint)
        $stmt1 = $conn->prepare("DELETE FROM orders WHERE user_id = ?");
        $stmt1->bind_param("i", $id);
        $stmt1->execute();
        $stmt1->close();

        // 2. Delete the user
        $stmt2 = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt2->bind_param("i", $id);
        $stmt2->execute();
        $stmt2->close();

        $conn->commit();
        header("Location: users.php?status=deleted");

    } catch (Exception $e) {
        $conn->rollback();
        echo "Error deleting user: " . $e->getMessage();
    }
}
?>
