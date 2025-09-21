<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) {
    header("Location: ../auth/login.php");
    exit;
}

// Ambil role untuk dropdown
$roles = $conn->query("SELECT * FROM roles");

// Tambah user
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $password = md5($_POST['password']); // hashing sederhana
    $role_id = $_POST['role'];

    $sql = "INSERT INTO users (role_id, name, email, password) 
            VALUES ('$role_id', '$nama', '$email', '$password')";
    $conn->query($sql);
    header("Location: user.php");
}

// Hapus user
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $sql = "DELETE FROM users WHERE id=$id";
    $conn->query($sql);
    header("Location: user.php");
}

// Ubah role user
if (isset($_POST['ubah_role'])) {
    $id = $_POST['user_id'];
    $role_id = $_POST['role_id'];
    $sql = "UPDATE users SET role_id='$role_id' WHERE id='$id'";
    $conn->query($sql);
    header("Location: user.php");
}

$result = $conn->query("SELECT users.*, roles.name AS role_name 
                        FROM users 
                        JOIN roles ON users.role_id = roles.id");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <style>
        .navbar {
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.18);
        }

        .navbar-brand {
            font-weight: bold;
            letter-spacing: 0.5px;
        }
    </style>
    
    <meta charset="UTF-8">
    <title>KELOLA USER</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>
<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg">
    <div class="container-fluid d-flex justify-content-between align-items-center">
        <a class="navbar-brand text-white fw-bold" href="index.php">KELOLA USERS</a>
        <div>
            <a href="index.php" class="btn btn-success btn-sm">
             DASHBOARD
            </a>
        </div>
    </div>
</nav>
<!-- Card Judul -->
        <div class="card mb-4">
            <div class="card-body text-center">
                <h3 class="fw-bold" style="color:#1e3c72;">KELOLA USER</h3>
            </div>
        </div>
<div class="container mt-4">
    <!-- Form Tambah User -->
    <div class="card shadow">
        <div class="card-header text-white" style="background-color:#1e3c72;">
            <h4 class="mb-0">TAMBAH USER</h4>
        </div>
        <div class="card-body">
            <form method="POST" class="row g-3">
                <div class="col-md-3">
                    <input type="text" name="nama" class="form-control" placeholder="Nama Lengkap" required>
                </div>
                <div class="col-md-3">
                    <input type="email" name="email" class="form-control" placeholder="Email" required>
                </div>
                <div class="col-md-2">
                    <input type="password" name="password" class="form-control" placeholder="Password" required>
                </div>
                <div class="col-md-3">
                    <select name="role" class="form-select" required>
                        <option value="">-- Pilih Role --</option>
                        <?php
                        $roles->data_seek(0); // reset pointer
                        while ($row = $roles->fetch_assoc()) { ?>
                            <option value="<?= $row['id'] ?>"><?= $row['name'] ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-md-1 d-grid">
                    <button type="submit" name="tambah" class="btn btn-success">Tambah</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabel User -->
    <div class="card mt-4 shadow">
        <div class="card-header text-white" style="background-color:#1e3c72;">
            <h4 class="mb-0">DAFTAR USER</h4>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $roles->data_seek(0); // reset pointer lagi
                        $all_roles = $roles->fetch_all(MYSQLI_ASSOC);

                        $result->data_seek(0);
                        while ($row = $result->fetch_assoc()) { ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= htmlspecialchars($row['name']) ?></td>
                                <td><?= htmlspecialchars($row['email']) ?></td>
                                <td>
                                    <form method="POST" class="d-flex align-items-center">
                                        <input type="hidden" name="user_id" value="<?= $row['id'] ?>">
                                        <select name="role_id" class="form-select form-select-sm me-2" onchange="this.form.submit()">
                                            <?php foreach ($all_roles as $r) { ?>
                                                <option value="<?= $r['id'] ?>" <?= $r['id'] == $row['role_id'] ? 'selected' : '' ?>>
                                                    <?= $r['name'] ?>
                                                </option>
                                            <?php } ?>
                                        </select>
                                        <input type="hidden" name="ubah_role" value="1">
                                    </form>
                                </td>
                                <td class="text-center">
                                    <a href="user.php?hapus=<?= $row['id'] ?>" 
                                       onclick="return confirm('Hapus user ini?')" 
                                       class="btn btn-sm btn-danger">
                                       <i class="bi bi-trash"></i> Hapus
                                    </a>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
                <?php if ($result->num_rows == 0): ?>
                    <div class="alert alert-warning text-center">Belum ada user yang terdaftar.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
