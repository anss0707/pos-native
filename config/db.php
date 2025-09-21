<?php
$host = "localhost";
$user = "root"; // ganti kalau pakai user lain
$pass = "";     // isi password MySQL kalau ada
$db   = "db_toko";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
