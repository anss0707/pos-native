<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 2) {
    header("Location: ../auth/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Kasir - POS Resto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #f0f4ff, #e6f0fa);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .navbar {
            background: linear-gradient(45deg, #2a5298, #2a5298);
        }
        .card {
            border-radius: 20px;
            border: none;
        }
        .btn-lg {
            border-radius: 12px;
            padding: 15px;
            font-size: 1.1rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        .btn-lg i {
            font-size: 1.3rem;
        }
        .footer {
            margin-top: auto;
            padding: 15px;
            text-align: center;
            color: #6b7280;
            font-size: 0.9rem;
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#"><i class="bi bi-cash-stack me-2"></i>POS Resto - Kasir</a>
            <div class="d-flex">
                <span class="navbar-text text-white me-3">
                    👋 <?= htmlspecialchars($_SESSION['name']); ?>
                </span>
                <a href="../auth/logout.php" class="btn btn-outline-light btn-sm">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </div>
        </div>
    </nav>

    <!-- Content -->
    <div class="container d-flex align-items-center justify-content-center flex-grow-1">
        <div class="col-md-6">
            <div class="card shadow-lg p-4">
                <h3 class="text-center fw-bold mb-4" style="color: #2a5298;">
                    <i class="bi bi-shop-window me-2"></i> Menu Kasir
                </h3>
                <div class="d-grid gap-3">
                    <a href="transaksi.php" class="btn btn-primary text-white btn-lg" style="background-color: #2a5298;" >
                        <i class="bi bi-plus-circle"></i> Transaksi Baru
                    </a>
                    <a href="riwayat.php" class="btn btn-success btn-lg">
                        <i class="bi bi-journal-text"></i> Riwayat Transaksi
                    </a>
                    <a href="../auth/logout.php" class="btn btn-danger btn-lg">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        © <?= date("Y"); ?> POS Resto | Kasir Panel
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
