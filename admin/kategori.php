<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) {
    header("Location: ../auth/login.php");
    exit;
}

// Tambah kategori
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama'];
    $sql = "INSERT INTO categories (category_name) VALUES ('$nama')";
    $conn->query($sql);
    $_SESSION['success'] = "Kategori berhasil ditambahkan!";
    header("Location: kategori.php");
    exit;
}

// Hapus kategori
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $sql = "DELETE FROM categories WHERE id=$id";
    $conn->query($sql);
    $_SESSION['success'] = "Kategori berhasil dihapus!";
    header("Location: kategori.php");
    exit;
}

$result = $conn->query("SELECT * FROM categories");
?>

<?php

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) {
    header("Location: ../auth/login.php");
    exit;
}

// Tambah kategori
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama'];
    $sql = "INSERT INTO categories (category_name) VALUES ('$nama')";
    $conn->query($sql);
    $_SESSION['success'] = "Kategori berhasil ditambahkan!";
    header("Location: kategori.php");
    exit;
}

// Hapus kategori
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $sql = "DELETE FROM categories WHERE id=$id";
    $conn->query($sql);
    $_SESSION['success'] = "Kategori berhasil dihapus!";
    header("Location: kategori.php");
    exit;
}

$result = $conn->query("SELECT * FROM categories");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Kelola Kategori - Admin POS Resto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <style>
        body {
            background: #f5f7fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .navbar {
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.18);
        }

        .navbar-brand {
            font-weight: bold;
            letter-spacing: 0.5px;
        }

        .card {
            border: none;
            border-radius: 14px;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.08);
            animation: fadeIn 0.6s ease;
        }

        .card-header {
            font-weight: bold;
            border-radius: 14px 14px 0 0 !important;
        }

        .btn-primary {
            background: linear-gradient(135deg, #2a5298, #2a5298);
            border: none;
            border-radius: 10px;
            font-weight: 600;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #2a5298, #2a5298);
            transform: translateY(-2px);
        }

        .btn-danger {
            border-radius: 8px;
            font-weight: 600;
        }

        table th {
            background: #2a5298 !important;
            color: #fff;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 14px;
        }

        table td {
            vertical-align: middle;
            font-size: 15px;
        }

        .table-hover tbody tr:hover {
            background-color: #f1f5ff;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>

    <!-- Navbar -->
<nav class="navbar navbar-expand-lg">
    <div class="container-fluid d-flex justify-content-between align-items-center">
        <a class="navbar-brand text-white fw-bold" href="index.php">⚙️ POS Resto - Admin</a>
        <div class="d-felx rounded-top">
            <a href="index.php" class="btn btn-success btn-sm ">
             DASHBOARD
            </a>
        </div>
    </div>
</nav>


    <div class="container py-4">

        <!-- Flash Message -->
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                ✅ <?= $_SESSION['success'];
                    unset($_SESSION['success']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Card Judul -->
        <div class="card mb-4">
            <div class="card-body text-center">
                <h3 class="fw-bold" style="color:#1e3c72;">KELOLA KATEGORI PRODUK</h3>
            </div>
        </div>

        <!-- Form Tambah Kategori -->
        <div class="card mb-4">
            <div class="card-header text-white text-center fw-bold" style="background-color:#1e3c72;">
                ➕ TAMBAH KATEGORI BARU
            </div>
            <div class="card-body">
                <form method="POST" class="row g-2">
                    <div class="col-md-10">
                        <input type="text" name="nama" class="form-control shadow-sm"
                            placeholder="Nama Kategori" required>
                    </div>
                    <div class="col-md-2 d-grid">
                        <button type="submit" name="tambah"
                            class="btn btn-success d-flex align-items-center justify-content-center">
                            <i class="bi bi-floppy me-2"></i> SIMPAN
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tabel Kategori -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center text-white fw-bold"
                style="background-color:#1e3c72;">
                📋 DAFTAR KATEGORI
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-bordered text-center align-middle">
                        <thead style="background-color:#1e3c72;">
                            <tr>
                                <th style="width:5%; color:white;">No</th>
                                <th style="color:white;">Nama Kategori</th>
                                <th style="width:15%; color:white;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            while ($row = $result->fetch_assoc()) { ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td class="text-start fw-semibold"><?= htmlspecialchars($row['category_name']) ?></td>
                                    <td>
                                        <a href="kategori.php?hapus=<?= $row['id'] ?>"
                                            onclick="return confirm('Yakin hapus kategori ini?')"
                                            class="btn btn-outline-danger btn-sm">
                                            <i class="bi bi-trash me-1"></i>Hapus
                                        </a>
                                    </td>
                                </tr>
                            <?php } ?>
                            <?php if ($result->num_rows == 0): ?>
                                <tr>
                                    <td colspan="3" class="text-muted">⚠ Belum ada kategori.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
