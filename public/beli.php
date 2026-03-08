<?php
require "../config/Database.php";
require "../models/AbstractModel.php";
require "../models/CrudInterface.php";
require "../models/Produk.php";

use App\Config\Database;
use App\Models\Produk;

$db = (new Database())->connect();
$produk = new Produk($db);

$id = $_GET['id'] ?? 0;

$stmt = $db->prepare("SELECT * FROM produk WHERE id = ?");
$stmt->execute([$id]);
$data = $stmt->fetch();

if(!$data){
    die("Produk tidak ditemukan");
}

$message = "";

if($_POST){

    $jumlah = (int) $_POST['jumlah'];

    if($jumlah <= 0){
        $message = "<div class='alert alert-danger'>Jumlah tidak valid!</div>";
    }
    elseif($jumlah <= $data['stok']){

        $total = $produk->hitungTotal($data['harga'], $jumlah);

        $db->prepare("INSERT INTO transaksi
            (user_id, produk_id, jumlah, total)
            VALUES(NULL, ?, ?, ?)")
            ->execute([$id, $jumlah, $total]);

        $db->prepare("UPDATE produk SET stok = stok - ? WHERE id = ?")
            ->execute([$jumlah, $id]);

        $message = "<div class='alert alert-success'>Pembelian Berhasil!</div>";

        // refresh data stok
        $stmt->execute([$id]);
        $data = $stmt->fetch();

    } else {
        $message = "<div class='alert alert-warning'>Stok Tidak Cukup!</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pembelian Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <div class="card shadow">
        <div class="card-body">

            <h3 class="mb-4">Pembelian Produk</h3>

            <?= $message; ?>

            <div class="row">
                <div class="col-md-4">
                    <img src="https://via.placeholder.com/250" class="img-fluid rounded">
                </div>

                <div class="col-md-8">
                    <h5><?= htmlspecialchars($data['nama_produk']); ?></h5>
                    <p>Harga : <strong>Rp <?= number_format($data['harga']); ?></strong></p>
                    <p>Stok Tersedia : <?= $data['stok']; ?></p>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Jumlah Beli</label>
                            <input type="number" name="jumlah" class="form-control" min="1" required>
                        </div>

                        <button type="submit" class="btn btn-success">
                            Beli Sekarang
                        </button>
                        <a href="index.php" class="btn btn-secondary">
                            Kembali
                        </a>
                    </form>

                </div>
            </div>

        </div>
    </div>

</div>

</body>
</html>