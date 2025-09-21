<?php
session_start();
include("../config/db.php");

// Cek login
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 2) {
    header("Location: ../auth/login.php");
    exit;
}

if (!isset($_GET['id'])) {
    die("ID transaksi tidak ditemukan.");
}

$id = intval($_GET['id']);
$query = $conn->query("SELECT * FROM orders WHERE id = $id");
$order = $query->fetch_assoc();

if (!$order) {
    die("Transaksi tidak ditemukan.");
}



?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Print Struk - <?= $order['order_code'] ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            font-size: 14px;
        }
        .struk {
            max-width: 320px;
            margin: auto;
            border: 1px dashed #000;
            padding: 15px;
        }
        h2, h4 {
            text-align: center;
            margin: 0;
        }
        .line {
            border-top: 1px dashed #000;
            margin: 8px 0;
        }
        table {
            width: 100%;
            font-size: 14px;
        }
        table td {
            padding: 4px 0;
        }
        .right {
            text-align: right;
        }
        .center {
            text-align: center;
        }
        .footer {
            margin-top: 10px;
            text-align: center;
            font-size: 12px;
        }
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="struk">
        <h2>POS RESTO</h2>
        <h4>Struk Transaksi</h4>
        <div class="line"></div>

        <table>
            <tr>
                <td>Kode</td>
                <td class="right"><?= $order['order_code'] ?></td>
            </tr>
            <tr>
                <td>Tanggal</td>
                <td class="right"><?= date("d-m-Y H:i", strtotime($order['order_date'])) ?></td>
            </tr>
            <tr>
                <td>Status</td>
                <td class="right">Sukses</td>
            </tr>
        </table>

        <div class="line"></div>
        <table>
            <tr>
                <td>Total</td>
                <td class="right">Rp <?= number_format($order['order_amount'], 0, ',', '.') ?></td>
            </tr>
            <tr>
                <td>Kembalian</td>
                <td class="right">Rp <?= number_format($order['order_change'], 0, ',', '.') ?></td>
            </tr>
        </table>

        <div class="line"></div>
        <div class="footer">
            Terima kasih telah berbelanja<br>
            Kasir: <?= htmlspecialchars($_SESSION['name']); ?>
        </div>
    </div>

    <div class="no-print center">
        <button onclick="window.print()">🖨 Cetak</button>
        <a href="riwayat_transaksi.php">Kembali</a>
    </div>
</body>
</html>
