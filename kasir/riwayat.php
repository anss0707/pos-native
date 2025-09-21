<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 2) {
    header("Location: ../auth/login.php");
    exit;
}

$result = $conn->query("SELECT * FROM orders ORDER BY order_date DESC");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Riwayat Transaksi - Kasir</title>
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
            border-radius: 18px;
            border: none;
        }

        .card-header {
            border-radius: 18px 18px 0 0 !important;
            font-weight: 600;
        }

        table thead {
            background: #f9fafb;
            font-weight: 600;
        }

        .badge {
            font-size: 0.9rem;
            padding: 6px 10px;
        }

        .footer {
            margin-top: auto;
            padding: 12px;
            text-align: center;
            color: #6b7280;
            font-size: 0.85rem;
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">
                <i class="bi bi-cash-coin me-2"></i>POS RESTO - KASIR
            </a>
            <div class="d-flex">
                <span class="navbar-text text-white me-3">
                    <i class="bi bi-person"></i>
                    <?= htmlspecialchars($_SESSION['name']); ?>
                </span>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="card shadow-lg">
            <div class="card-header text-white d-flex align-items-center" style="background-color: #2a5298;">
                <i class="bi bi-journal-text me-2"></i> RIWAYAT TRANSAKSI
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle text-center">
                        <thead class="table-light">
                            <tr>
                                <th>Kode Order</th>
                                <th>Tanggal</th>
                                <th>Total</th>
                                <th>Kembalian</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($result->num_rows > 0): ?>
                                <?php while ($row = $result->fetch_assoc()): ?>
                                    <tr>
                                        <td><span class="badge bg-success"><?= $row['order_code'] ?></span></td>
                                        <td><?= date("d-m-Y H:i", strtotime($row['order_date'])) ?></td>
                                        <td><b>Rp <?= number_format($row['order_amount'], 0, ',', '.') ?></b></td>
                                        <td>Rp <?= number_format($row['order_change'], 0, ',', '.') ?></td>
                                        <td>
                                                <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Sukses</span>
                                        </td>
                                        <td>
    <a href="print_transaksi.php?id=<?= $row['id'] ?>" 
       class="btn btn-sm btn-primary" target="_blank">
       <i class="bi bi-printer"></i> Print
    </a>
    <a href="hapus_transaksi.php?id=<?= $row['id'] ?>" 
       class="btn btn-sm btn-danger"
       onclick="return confirm('Yakin ingin menghapus transaksi ini?');">
       <i class="bi bi-trash"></i> Hapus
    </a>
</td>

                                        
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted">Belum ada transaksi.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <a href="index.php" class="btn btn-danger mt-3">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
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
