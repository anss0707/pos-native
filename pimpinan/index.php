<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

if ($_SESSION['role_id'] != 3) {
    echo "Akses ditolak!";
    exit;
}

// tambahkan koneksi ke database
include '../config/db.php';

// Total transaksi
$total_transaksi = $conn->query("SELECT COUNT(DISTINCT order_id) as jumlah FROM order_details")
    ->fetch_assoc()['jumlah'] ?? 0;

// Total omset
$total_sales = $conn->query("SELECT SUM(order_subtotal) as total FROM order_details")
    ->fetch_assoc()['total'] ?? 0;
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dashboard Pimpinan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: #f4f6f9;
            font-family: 'Segoe UI', sans-serif;
        }
        .card {
            border-radius: 16px;
            border: none;
        }
        .stat-card {
            transition: 0.3s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm" style="background-color: #2a5298;">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="#">
                <i class="bi bi-graph-up-arrow me-2"></i> POS Resto - Pimpinan
            </a>
            <div class="d-flex">
                <span class="navbar-text text-white me-3">
                    <i class="bi bi-person"></i>
                    <?= $_SESSION['name']; ?>
                </span>
            </div>
        </div>
    </nav>

    <!-- Content -->
    <div class="container my-5">
    <div class="d-flex align-items-center justify-content-center mb-4">
        <i class="bi bi-clipboard-data me-2 fs-3" style="color: #2a5298;"></i>
        <h3 class="fw-bold mb-0" style="color: #2a5298;">DASHBOARD BOS TOKO</h3>
    </div>

    <!-- Statistik Card -->
    <div class="row g-4 mb-4">
        <!-- Total Penjualan -->
        <div class="col-md-4">
            <div class="card stat-card shadow-sm text-center p-4 h-100">
                <i class="bi bi-cash-stack fs-1 text-success mb-3"></i>
                <h5 class="fw-bold">Total Penjualan</h5>
                <p class="fs-5 text-muted mb-0">Rp <?= number_format($total_sales, 0, ',', '.') ?></p>
            </div>
        </div>

        <!-- Transaksi -->
        <div class="col-md-4">
            <div class="card stat-card shadow-sm text-center p-4 h-100">
                <i class="bi bi-receipt fs-1 text-primary mb-3"></i>
                <h5 class="fw-bold">Total Transaksi</h5>
                <p class="fs-5 text-muted mb-0"><?= $total_transaksi ?></p>
            </div>
        </div>

        <!-- Customer (opsional kalau mau ditambah nanti) -->
        <div class="col-md-4">
            <div class="card stat-card shadow-sm text-center p-4 h-100">
                <i class="bi bi-people fs-1 text-warning mb-3"></i>
                <h5 class="fw-bold">Customer</h5>
                <p class="fs-5 text-muted mb-0"><?= $total_transaksi ?></p>
            </div>
        </div>
    </div>

    <!-- Menu Aksi -->
    <div class="card shadow-lg p-4">
        <h5 class="mb-3 fw-bold text-secondary">Menu Aksi</h5>
        <div class="list-group">
            <a href="laporan.php" class="list-group-item list-group-item-action">
                <i class="bi bi-file-earmark-bar-graph me-2 text-primary"></i> Laporan Penjualan
            </a>
            <a href="../auth/logout.php" class="list-group-item list-group-item-action text-danger">
                <i class="bi bi-box-arrow-right me-2"></i> Logout
            </a>
        </div>
    </div>
</div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>


