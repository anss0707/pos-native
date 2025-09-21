<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 2) {
    header("Location: ../auth/login.php");
    exit;
}
include '../config/db.php';
$result = $conn->query("SELECT * FROM products");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Stok Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: #f5f7fa;
            font-family: 'Segoe UI', sans-serif;
        }
        .card {
            border-radius: 16px;
            border: none;
        }
        .table th {
            background: #2a5298;
            color: white;
        }
        .table-striped tbody tr:nth-of-type(odd) {
            background-color: #f9fbff;
        }
    </style>
</head>

<body>
    <div class="container mt-5">
        <div class="card shadow-lg">
            <div class="card-header bg-primary text-white">
                <i class="bi bi-box-seam me-2"></i>📦 Stok Produk
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped align-middle text-center">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Produk</th>
                            <th>Harga</th>
                            <th>Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= $row['id'] ?></td>
                                <td class="text-start"><?= htmlspecialchars($row['product_name']) ?></td>
                                <td>Rp <?= number_format($row['product_price'], 0, ',', '.') ?></td>
                                <td>
                                    <?php if ($row['stock'] <= 5): ?>
                                        <span class="badge bg-danger">Sisa <?= $row['stock'] ?></span>
                                    <?php else: ?>
                                        <span class="badge bg-success"><?= $row['stock'] ?></span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <a href="index.php" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
    </div>
</body>

</html>
