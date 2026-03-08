<?php
session_start();

if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != "admin"){
    header("Location: login.php");
    exit;
}

require "../config/Database.php";

use App\Config\Database;

$db = (new Database())->connect();

// Hitung total produk
$totalProduk = $db->query("SELECT COUNT(*) FROM produk")->fetchColumn();

// Hitung total transaksi
$totalTransaksi = $db->query("SELECT COUNT(*) FROM transaksi")->fetchColumn();

// Hitung total pemasukan
$totalPemasukan = $db->query("SELECT SUM(total) FROM transaksi")->fetchColumn();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-dark bg-dark px-4">
    <span class="navbar-brand">⚙️ Oney Parts Admin</span>
    <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
</nav>

<div class="container mt-4">

    <!-- Welcome Card -->
    <div class="card shadow-lg p-4 mb-4">
        <h3 class="fw-bold">
            👋 Selamat Datang, <?= $_SESSION['user']['nama']; ?>
        </h3>
        <p class="text-muted">
            Kelola produk dan pantau transaksi di sini.
        </p>
    </div>

    <!-- Statistik -->
    <div class="row text-center">
        <div class="col-md-4">
            <div class="card shadow p-3">
                <h5>Total Produk</h5>
                <h3><?= $totalProduk ?></h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow p-3">
                <h5>Total Transaksi</h5>
                <h3><?= $totalTransaksi ?></h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow p-3">
                <h5>Total Pemasukan</h5>
                <h3 class="text-success">
                    Rp <?= number_format($totalPemasukan ?? 0) ?>
                </h3>
            </div>
        </div>
    </div>

    <!-- Menu -->
    <div class="mt-4">
        <a href="tambah_produk.php" class="btn btn-warning">
            + Tambah Produk
        </a>

        <a href="transaksi.php" class="btn btn-primary">
            Lihat Transaksi
        </a>
    </div>

</div>

</body>
</html>