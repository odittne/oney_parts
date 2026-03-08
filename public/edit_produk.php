<?php
session_start();

if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != "admin"){
    header("Location: login.php");
    exit;
}

require "../config/Database.php";

use App\Config\Database;

$db = (new Database())->connect();

$id = $_GET['id'] ?? 0;

// Ambil data produk
$stmt = $db->prepare("SELECT * FROM produk WHERE id = ?");
$stmt->execute([$id]);
$data = $stmt->fetch();

if(!$data){
    die("Produk tidak ditemukan");
}

$error = "";

if($_POST){

    if(!empty($_POST['nama_produk']) && !empty($_POST['harga']) && !empty($_POST['stok'])){

        $stmt = $db->prepare("
            UPDATE produk 
            SET nama_produk = ?, harga = ?, stok = ?
            WHERE id = ?
        ");

        $stmt->execute([
            $_POST['nama_produk'],
            $_POST['harga'],
            $_POST['stok'],
            $id
        ]);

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
    <title>Edit Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark px-4">
    <span class="navbar-brand">✏️ Edit Produk</span>
    <div>
        <a href="dashboard.php" class="btn btn-warning btn-sm">Dashboard</a>
        <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
</nav>

<div class="container mt-5">

    <div class="card shadow-lg p-4" style="max-width:600px; margin:auto;">
        <h4 class="mb-4 text-center">Edit Produk</h4>

        <?php if($error): ?>
            <div class="alert alert-danger">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <div class="mb-3">
                <label class="form-label">Nama Produk</label>
                <input type="text" 
                       name="nama_produk"
                       class="form-control"
                       value="<?= htmlspecialchars($data['nama_produk']) ?>"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Harga</label>
                <input type="number" 
                       name="harga"
                       class="form-control"
                       value="<?= $data['harga'] ?>"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Stok</label>
                <input type="number" 
                       name="stok"
                       class="form-control"
                       value="<?= $data['stok'] ?>"
                       required>
            </div>

            <button type="submit" class="btn btn-primary w-100">
                Update Produk
            </button>

        </form>
    </div>

</div>

</body>
</html>