<?php
namespace App\Models;

class Produk extends AbstractModel implements CrudInterface {

    public function create($data) {
        $sql = "INSERT INTO produk(nama_produk,harga,stok,gambar)
                VALUES(:nama,:harga,:stok,:gambar)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($data);
    }

    public function read() {
        return $this->conn->query("SELECT * FROM produk");
    }

    public function update($id, $data) {
        $sql = "UPDATE produk SET nama_produk=:nama,
                harga=:harga, stok=:stok WHERE id=:id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($data);
    }

    public function delete($id) {
        return $this->conn->query("DELETE FROM produk WHERE id=$id");
    }

    // Polymorphism + Overloading (parameter opsional)
    public function hitungTotal($harga, $jumlah, $diskon = 0) {
        return ($harga * $jumlah) - $diskon;
    }
}