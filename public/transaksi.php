<?php
session_start();

if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != "admin"){
    header("Location: login.php");
    exit;
}

require "../config/Database.php";

use App\Config\Database;

$db = (new Database())->connect();

$data = $db->query("
    SELECT t.*, 
           IFNULL(u.nama, 'Guest') as nama_user, 
           p.nama_produk
    FROM transaksi t
    LEFT JOIN users u ON t.user_id = u.id
    JOIN produk p ON t.produk_id = p.id
    ORDER BY t.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Transaksi - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-dark bg-dark px-4">
    <span class="navbar-brand">🧾 Oney Parts - Transaksi</span>
    <div>
        <a href="dashboard.php" class="btn btn-warning btn-sm">Dashboard</a>
        <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
</nav>

<div class="container mt-4">

    <div class="card shadow-lg p-4">
        <h4 class="mb-3">Data Transaksi</h4>

        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>User</th>
                    <th>Produk</th>
                    <th>Jumlah</th>
                    <th>Total</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $data->fetch()) { ?>
                <tr>
                    <td>
                        <span class="badge bg-secondary">
                            <?= $row['nama_user'] ?>
                        </span>
                    </td>
                    <td><?= $row['nama_produk'] ?></td>
                    <td><?= $row['jumlah'] ?></td>
                    <td class="fw-bold text-success">
                        Rp <?= number_format($row['total']) ?>
                    </td>
                    <td><?= $row['tanggal'] ?? '-' ?></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>

    </div>

</div>

</body>
</html>