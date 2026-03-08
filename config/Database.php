<?php
namespace App\Config;

use PDO;

class Database {

    private $host = "localhost";
    private $db   = "oney_parts";
    private $user = "root";
    private $pass = "";

    public function connect() {
        try {
            return new PDO(
                "mysql:host=$this->host;dbname=$this->db",
                $this->user,
                $this->pass
            );
        } catch (\PDOException $e) {
            die("Koneksi gagal: " . $e->getMessage());
        }
    }
}