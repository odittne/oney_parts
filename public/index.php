<?php
session_start();

require "../config/Database.php";
require "../models/AbstractModel.php";
require "../models/CrudInterface.php";
require "../models/Produk.php";

use App\Config\Database;
use App\Models\Produk;

$db = (new Database())->connect();
$produk = new Produk($db);
$data = $produk->read();

// Helper
$isLogin = isset($_SESSION['user']);
$isAdmin = $isLogin && $_SESSION['user']['role'] === "admin";
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Oney Parts</title>
    <link rel="stylesheet" href="../style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<!-- NAVBAR -->
<nav class="navbar navbar-dark bg-dark navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">Oney Parts</a>

        <div>
            <?php if($isLogin): ?>
                <span class="text-white me-3">
                    Halo, <?= htmlspecialchars($_SESSION['user']['nama']); ?>
                </span>

                <?php if($isAdmin): ?>
                    <a href="tambah_produk.php" class="btn btn-warning btn-sm">
                        + Tambah Produk
                    </a>
                <?php endif; ?>

                <a href="logout.php" class="btn btn-danger btn-sm">
                    Logout
                </a>

            <?php else: ?>
                <a href="login.php" class="btn btn-primary btn-sm">
                    Login
                </a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<!-- PRODUK -->
<div class="container mt-5">
    <h3 class="mb-4">Daftar Variasi Motor</h3>

    <div class="row">
        <?php while($row = $data->fetch()): ?>
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body d-flex flex-column">

                        <h5 class="card-title">
                            <?= htmlspecialchars($row['nama_produk']); ?>
                        </h5>

                        <p class="card-text mb-1">
                            <strong>Harga:</strong>
                            Rp<?= number_format($row['harga']); ?>
                        </p>

                        <p class="card-text mb-3">
                            <strong>Stok:</strong>
                            <?= $row['stok']; ?>
                        </p>

                        <div class="mt-auto">

                            <?php if($row['stok'] > 0): ?>
                                <a href="beli.php?id=<?= $row['id']; ?>"
                                   class="btn btn-primary btn-sm w-100 mb-2">
                                    Beli
                                </a>
                            <?php else: ?>
                                <button class="btn btn-secondary btn-sm w-100 mb-2" disabled>
                                    Stok Habis
                                </button>
                            <?php endif; ?>

                            <?php if($isAdmin): ?>
                                <div class="d-flex justify-content-between">
                                    <a href="edit_produk.php?id=<?= $row['id']; ?>"
                                       class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <a href="hapus_produk.php?id=<?= $row['id']; ?>"
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('Yakin ingin hapus produk ini?')">
                                        Hapus
                                    </a>
                                </div>
                            <?php endif; ?>

                        </div>

                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>

</body>
</html>