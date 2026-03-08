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

$id = $_GET['id'];
$produk->delete($id);

header("Location: index.php");