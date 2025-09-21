<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 2) {
    header("Location: ../auth/login.php");
    exit;
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // hapus transaksi di tabel orders
    $conn->query("DELETE FROM orders WHERE id = $id");

    // hapus detail transaksi terkait
    $conn->query("DELETE FROM order_details WHERE order_id = $id");

    header("Location: riwayat.php?msg=deleted");
    exit;
} else {
    header("Location: riwayat.php");
    exit;
}
?>
