<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 2) {
    header("Location: ../auth/login.php");
    exit;
}
include '../config/db.php';

// Ambil data produk aktif
$products = $conn->query("SELECT * FROM products WHERE is_active=1");

if (isset($_POST['submit'])) {
    $product_id = intval($_POST['product_id']);
    $qty = intval($_POST['qty']);
    $paid = intval($_POST['paid']);

    // Ambil harga produk
    $p = $conn->query("SELECT * FROM products WHERE id=$product_id")->fetch_assoc();
    $subtotal = $p['product_price'] * $qty;

    // Hitung kembalian
    $change = $paid - $subtotal;
    if ($change < 0) {
        $error = "⚠️ Uang dibayar kurang!";
    } else {
        // Simpan order
        $conn->query("INSERT INTO orders (order_code, order_date, order_amount, order_paid, order_change, order_status, created_at) 
                      VALUES (UUID(), NOW(), '$subtotal', '$paid', '$change', 'success', NOW())");
        $order_id = $conn->insert_id;

        // Simpan detail order
        $conn->query("INSERT INTO order_details (order_id, product_id, qty, order_price, order_subtotal, created_at) 
                      VALUES ('$order_id', '$product_id', '$qty', '" . $p['product_price'] . "', '$subtotal', NOW())");

        $success = "✅ Transaksi berhasil! Total: Rp " . number_format($subtotal,0,',','.') . 
                   " | Dibayar: Rp " . number_format($paid,0,',','.') . 
                   " | Kembalian: Rp " . number_format($change,0,',','.');
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Transaksi Kasir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #f0f4ff, #e6f0fa);
            font-family: 'Segoe UI', sans-serif;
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
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-dark shadow-sm">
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

<!-- Content -->
<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header text-white" style="background-color: #2a5298;">
            <i class="bi bi-cart-plus me-2"></i>TRANSAKSI PENJUALAN
        </div>
        <div class="card-body">
            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><i class="bi bi-exclamation-triangle me-2"></i><?= $error ?></div>
            <?php elseif (isset($success)): ?>
                <div class="alert alert-success"><i class="bi bi-check-circle me-2"></i><?= $success ?></div>
            <?php endif; ?>

            <form method="post" id="formTransaksi">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Pilih Produk</label>
                    <select name="product_id" id="productSelect" class="form-select shadow-sm" required>
                        <option value="">-- Pilih Produk --</option>
                        <?php while ($row = $products->fetch_assoc()): ?>
                            <option value="<?= $row['id'] ?>" data-price="<?= $row['product_price'] ?>">
                                <?= $row['product_name'] ?> - Rp <?= number_format($row['product_price'],0,',','.') ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Qty</label>
                    <input type="number" name="qty" id="qty" class="form-control shadow-sm" min="1" value="1" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Uang Dibayar</label>
                    <input type="number" name="paid" class="form-control shadow-sm" min="0" required>
                </div>

                <!-- Preview Subtotal -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Subtotal</label>
                    <input type="text" id="subtotalPreview" class="form-control" readonly>
                </div>

                <button type="submit" name="submit" class="btn btn-success">
                    <i class="bi bi-check2-circle"></i> Proses
                </button>
                <a href="index.php" class="btn btn-danger" >
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </form>
        </div>
    </div>
</div>

<script>
    const productSelect = document.getElementById('productSelect');
    const qtyInput = document.getElementById('qty');
    const subtotalPreview = document.getElementById('subtotalPreview');

    function updateSubtotal() {
        const price = parseInt(productSelect.options[productSelect.selectedIndex]?.dataset.price || 0);
        const qty = parseInt(qtyInput.value) || 0;
        const subtotal = price * qty;
        subtotalPreview.value = subtotal > 0 ? "Rp " + subtotal.toLocaleString('id-ID') : "";
    }

    productSelect.addEventListener('change', updateSubtotal);
    qtyInput.addEventListener('input', updateSubtotal);
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
