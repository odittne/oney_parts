<?php
session_start();

if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != "admin"){
    header("Location: login.php");
    exit;
}

require "../config/Database.php";
require "../models/AbstractModel.php";
require "../models/CrudInterface.php";
require "../models/Produk.php";

use App\Config\Database;
use App\Models\Produk;

$db = (new Database())->connect();
$produk = new Produk($db);

$error = "";

if($_POST){

    if(!empty($_POST['nama']) && !empty($_POST['harga']) && !empty($_POST['stok'])){

        $data = [
            "nama" => $_POST['nama'],
            "harga" => $_POST['harga'],
            "stok" => $_POST['stok'],
            "gambar" => ""
        ];

        $produk->create($data);

        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Semua field wajib diisi!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-dark bg-dark px-4">
    <span class="navbar-brand">📦 Tambah Produk</span>
    <div>
        <a href="dashboard.php" class="btn btn-warning btn-sm">Dashboard</a>
        <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
</nav>

<div class="container mt-5">

    <div class="card shadow-lg p-4" style="max-width: 600px; margin:auto;">
        <h4 class="mb-4 text-center">Tambah Produk Baru</h4>

        <?php if($error): ?>
            <div class="alert alert-danger">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Nama Produk</label>
                <input type="text" name="nama" class="form-control" placeholder="Masukkan nama produk" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Harga</label>
                <input type="number" name="harga" class="form-control" placeholder="Masukkan harga" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Stok</label>
                <input type="number" name="stok" class="form-control" placeholder="Masukkan stok" required>
            </div>

            <button type="submit" class="btn btn-success w-100">
                Simpan Produk
            </button>
        </form>

    </div>

</div>

</body>
</html>