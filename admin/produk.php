<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) {
    header("Location: ../auth/login.php");
    exit;
}

// Ambil kategori untuk dropdown
$kategori = $conn->query("SELECT * FROM categories");

// Tambah produk
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $kategori_id = $_POST['kategori'];
    $deskripsi = $_POST['deskripsi'];
    $aktif = isset($_POST['aktif']) ? 1 : 0;

    $sql = "INSERT INTO products (category_id, product_name, product_price, product_description, is_active) 
            VALUES ('$kategori_id', '$nama', '$harga', '$deskripsi', '$aktif')";
    $conn->query($sql);
    $_SESSION['success'] = "Produk berhasil ditambahkan!";
    header("Location: produk.php");
    exit;
}

// Hapus produk
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $sql = "DELETE FROM products WHERE id=$id";
    $conn->query($sql);
    $_SESSION['success'] = "Produk berhasil dihapus!";
    header("Location: produk.php");
    exit;
}

// Toggle aktif/nonaktif produk
if (isset($_GET['toggle'])) {
    $id = $_GET['toggle'];
    $produk = $conn->query("SELECT is_active FROM products WHERE id=$id")->fetch_assoc();
    $new_status = $produk['is_active'] ? 0 : 1;
    $conn->query("UPDATE products SET is_active=$new_status WHERE id=$id");
    $_SESSION['success'] = "Status produk berhasil diperbarui!";
    header("Location: produk.php");
    exit;
}

$result = $conn->query("SELECT products.*, categories.category_name 
                        FROM products 
                        JOIN categories ON products.category_id = categories.id");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Kelola Produk - Admin POS Resto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <style>
        body {
            background: #f8f9fa;
        }
        .navbar {
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .card {
            border: none;
            border-radius: 16px;
        }
        .card-header {
            border-top-left-radius: 16px !important;
            border-top-right-radius: 16px !important;
        }
        .btn {
            border-radius: 10px;
        }
        .table th {
            background: #1e3c72;
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #1e3c72;">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            <a class="navbar-brand fw-bold" href="#">📦 Admin POS</a>
            <div class="d-flex">
                <a href="index.php" class="btn btn-success btn-sm">DASHBOARD</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">

        <!-- Flash Message -->
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                ✅ <?= $_SESSION['success']; unset($_SESSION['success']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <div class="card mb-4">
            <div class="card-body text-center">
                <h3 class="fw-bold" style="color:#1e3c72;">KELOLA PRODUK</h3>
            </div>
        </div>

        <!-- Card Tambah Produk -->
        <div class="card shadow-sm mb-4">
            <div class="card-header text-white" style="background-color: #1e3c72;">
                <h5 class="mb-0">TAMBAH PRODUK BARU</h5>
            </div>
            <div class="card-body">
                <form method="POST" class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Nama Produk</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Harga</label>
                        <input type="number" name="harga" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Kategori</label>
                        <select name="kategori" class="form-select" required>
                            <option value="">-- Pilih --</option>
                            <?php while ($row = $kategori->fetch_assoc()) { ?>
                                <option value="<?= $row['id'] ?>"><?= $row['category_name'] ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Deskripsi</label>
                        <input type="text" name="deskripsi" class="form-control">
                    </div>
                    <div class="col-md-1 d-flex align-items-end">
                        <div class="form-check">
                            <input type="checkbox" name="aktif" class="form-check-input" id="aktif">
                            <label for="aktif" class="form-check-label">Aktif</label>
                        </div>
                    </div>
                    <div class="col-12 text-end">
                        <button type="submit" name="tambah" class="btn btn-success">SIMPAN</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Card Daftar Produk -->
        <div class="card shadow-sm">
            <div class="card-header text-white" style="background-color: #1e3c72;">
                <h5 class="mb-0">DAFTAR PRODUK</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle text-center">
                        <thead>
                            <tr>
                                <th style="color: white;">No</th>
                                <th style="color: white;">Nama Produk</th>
                                <th style="color: white;">Kategori</th>
                                <th style="color: white;">Harga</th>
                                <th style="color: white;">Deskripsi</th>
                                <th style="color: white;">Status</th>
                                <th style="color: white;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            while ($row = $result->fetch_assoc()) { ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td class="fw-semibold"><?= htmlspecialchars($row['product_name']) ?></td>
                                    <td><span class="badge bg-info text-dark"><?= htmlspecialchars($row['category_name']) ?></span></td>
                                    <td class="text-success fw-bold">Rp <?= number_format($row['product_price'], 0, ',', '.') ?></td>
                                    <td class="text-muted">
                                        <?= $row['product_description'] ? htmlspecialchars($row['product_description']) : '<em>Tidak ada</em>' ?>
                                    </td>
                                    <td>
                                        <span class="badge <?= $row['is_active'] ? 'bg-success' : 'bg-danger' ?>">
                                            <?= $row['is_active'] ? 'Tersedia' : 'Tidak Tersedia' ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($row['is_active']): ?>
                                            <a href="produk.php?toggle=<?= $row['id'] ?>" 
                                               class="btn btn-sm btn-warning">
                                               🚫 Tidak tersedia
                                            </a>
                                        <?php else: ?>
                                            <a href="produk.php?toggle=<?= $row['id'] ?>" 
                                               class="btn btn-sm btn-success">
                                               ✅ Tersedia
                                            </a>
                                        <?php endif; ?>

                                        <a href="produk.php?hapus=<?= $row['id'] ?>"
                                            onclick="return confirm('Yakin hapus produk ini?')"
                                            class="btn btn-sm btn-outline-danger">🗑 Hapus</a>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                    <?php if ($result->num_rows == 0): ?>
                        <div class="alert alert-warning text-center">⚠ Belum ada produk yang terdaftar.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
