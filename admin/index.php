<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}
if ($_SESSION['role_id'] != 1) { // hanya admin
    echo "Akses ditolak!";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>ADMIN HALAMAN TOKO</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f7fa;
            margin: 0;
            padding: 0;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 240px;
            height: 100%;
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            color: #fff;
            padding: 20px 0;
            box-shadow: 2px 0 15px rgba(0, 0, 0, 0.2);
        }

        .sidebar h3 {
            text-align: center;
            margin-bottom: 40px;
            font-weight: bold;
            font-size: 22px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 14px 25px;
            color: #fff;
            text-decoration: none;
            font-size: 15px;
            transition: all 0.3s ease;
        }

        .sidebar a:hover {
            background: rgba(255, 255, 255, 0.15);
            padding-left: 35px;
        }

        /* Content */
        .content {
            margin-left: 240px;
            padding: 20px;
        }

        /* Navbar */
        .navbar-custom {
            background: #fff;
            padding: 12px 25px;
            border-radius: 12px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar-custom h4 {
            margin: 0;
            color: #2a5298;
            font-weight: bold;
        }

        .navbar-custom span {
            font-size: 15px;
            color: #333;
        }

        /* Welcome Section */
        .welcome-card {
            background: linear-gradient(135deg, #2a5298, #1e3c72);
            color: #fff;
            border-radius: 14px;
            padding: 28px;
            margin-bottom: 30px;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.18);
            animation: fadeIn 0.6s ease;
        }

        .welcome-card h5 {
            font-weight: bold;
            font-size: 22px;
        }

        .welcome-card p {
            font-size: 15px;
            opacity: 0.95;
        }

        /* Menu Table Style */
        .menu-table {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 22px;
        }

        .menu-box {
            background: #fff;
            border-radius: 14px;
            padding: 22px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.1);
            transition: 0.3s ease;
            text-align: center;
            animation: fadeIn 0.8s ease;
        }

        .menu-box:hover {
            transform: translateY(-6px);
        }

        .menu-box h1 {
            font-weight: bold;
            color: #2a5298;
            margin-bottom: 12px;
        }

        .menu-box p {
            color: #555;
            font-size: 14px;
            margin-bottom: 14px;
        }

        /* Button inside card */
        .menu-box a.btn {
            border-radius: 8px;
            font-weight: 600;
            transition: 0.3s ease;
            
        }

        .menu-box a.btn:hover {
            transform: scale(1.05);
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-12px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    a {
        text-decoration: none;   /* hilangkan underline */
        color: inherit;          /* pakai warna teks parent */
    }
    a:hover {
        color: #0d6efd;          /* kasih warna saat hover (opsional) */
    }
    
   
</style>

    </style>
</head>

<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <h3>HALAMAN ADMIN TOKO</h3>
        <a href="produk.php"><i class="bi bi-box-seam" ></i> KELOLA PRODUK</a>
        <a href="kategori.php"><i class="bi bi-folder"></i> KELOLA KATEGORI</a>
        <a href="user.php"><i class="bi bi-people"></i> KELOLA USER</a>
        <a href="../auth/logout.php"><i class="bi bi-box-arrow-right"></i>LOG-OUT</a>
    </div>

    <!-- Content -->
    <div class="content">
        <!-- Navbar -->
        <div class="navbar-custom">
            <h4>Dashboard Admin</h4>
            <span>Halo, <b><?php echo $_SESSION['name']; ?></b></span>
        </div>

        <!-- Welcome Section -->
        <div class="welcome-card">
            <h5>Selamat Datang, <?php echo $_SESSION['name']; ?> 🎉</h5>
            <p>Anda login sebagai <b>Administrator</b>. Silakan gunakan menu di bawah untuk mengelola data restoran dengan mudah.</p>
        </div>

        <!-- Menu Cards -->
        <div class="menu-table">
            <div class="menu-box">
                <i class="bi bi-box-seam " style="font-size: 80px;"></i>
                    <h1>PRODUK</h1>
                <p>Tempat untuk me-ngelola produk.</p>
                <a href="produk.php" class="btn btn-primary btn-sm">Kelola Produk</a>
            </div>

            <div class="menu-box">
                <i class="bi bi-folder" style="font-size: 80px;"></i>
                <h1>KATEGORI</h1>
                <p>Tempat untuk mengatur kategori produk.</p>
                <a href="kategori.php" class="btn btn-success btn-sm">Kelola Kategori</a>
            </div>

            <div class="menu-box">
                <i class="bi bi-person" style="font-size: 80px;"></i>
                <h1>USER</h1>
                <p>Tempat untuk me-ngelola user toko.</p>
                <a href="user.php" class="btn btn-warning btn-sm " >Kelola User</a>
            </div>
        </div>
    </div>
</body>

</html>
