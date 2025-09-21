<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

// hanya role pimpinan
if ($_SESSION['role_id'] != 3) {
    echo "Akses ditolak!";
    exit;
}

include '../config/db.php';

// Total transaksi
$total_transaksi = $conn->query("SELECT COUNT(DISTINCT order_id) as jumlah FROM order_details")
    ->fetch_assoc()['jumlah'] ?? 0;

// Total omset
$total_sales = $conn->query("SELECT SUM(order_subtotal) as total FROM order_details")
    ->fetch_assoc()['total'] ?? 0;

// Produk terlaris
$top_products = $conn->query("
    SELECT p.product_name, SUM(od.qty) as total_qty
    FROM order_details od
    JOIN products p ON od.product_id = p.id
    GROUP BY od.product_id
    ORDER BY total_qty DESC
    LIMIT 5
");

// Simpan data untuk chart
$product_names = [];
$product_qtys = [];
while ($row = $top_products->fetch_assoc()) {
    $product_names[] = $row['product_name'];
    $product_qtys[] = $row['total_qty'];
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan - Pimpinan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <style>
        body {
            background: #f4f6f9;
            font-family: 'Segoe UI', sans-serif;
        }
        .card {
            border-radius: 16px;
            border: none;
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm" style="background-color: #2a5298;">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="#">
                <i class="bi bi-graph-up-arrow me-2"></i> POS RESTO - LAPORAN
            </a>
            <div class="d-flex">
                <span class="navbar-text text-white me-3">
                    <i class="bi bi-person"></i>
                    <?= $_SESSION['name']; ?>
                </span>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <div class="row g-4">
            <!-- Card Omset -->
            <div class="col-md-6">
                <div class="card shadow-sm p-4 text-center">
                    <h5 class="text-muted">Total Omset</h5>
                    <h2 class="fw-bold text-success">Rp <?= number_format($total_sales, 0, ',', '.') ?></h2>
                </div>
            </div>
            <!-- Card Transaksi -->
            <div class="col-md-6">
                <div class="card shadow-sm p-4 text-center">
                    <h5 class="text-muted">Jumlah Transaksi</h5>
                    <h2 class="fw-bold text-primary"><?= $total_transaksi ?></h2>
                </div>
            </div>
        </div>

        <!-- Produk Terlaris -->
        <div class="card shadow-sm p-4 mt-4">
            <h5 class="mb-3 fw-bold text-secondary">🏆 Produk Terlaris</h5>
            <?php if (!empty($product_names)): ?>
                <canvas id="topProductsChart" height="120"></canvas>
            <?php else: ?>
                <p class="text-muted">Belum ada data penjualan.</p>
            <?php endif; ?>
        </div>

        <a href="index.php" class="btn btn-danger mt-4">Kembali</a>
    </div>

    <script>
        <?php if (!empty($product_names)): ?>
        const ctx = document.getElementById('topProductsChart');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?= json_encode($product_names) ?>,
                datasets: [{
                    label: 'Jumlah Terjual',
                    data: <?= json_encode($product_qtys) ?>,
                    backgroundColor: ['#0d6efd', '#198754', '#ffc107', '#dc3545', '#6f42c1']
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false },
                    title: { display: true, text: '5 Produk Terlaris', font: { size: 16 } }
                }
            }
        });
        <?php endif; ?>
    </script>
</body>
</html>
