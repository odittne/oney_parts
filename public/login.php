<?php
session_start();

require "../config/Database.php";
require "../models/AbstractModel.php";
require "../models/User.php";

use App\Config\Database;
use App\Models\User;

$db = (new Database())->connect();
$userModel = new User($db);

$error = "";

if($_POST){
    $user = $userModel->login($_POST['email'], $_POST['password']);

    if($user){
        $_SESSION['user'] = $user;
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Email atau Password salah!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Admin - Oney Parts</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-dark d-flex align-items-center justify-content-center vh-100">

<div class="card shadow-lg p-4" style="width: 400px; border-radius: 20px;">
    
    <h3 class="text-center mb-4">🔐 Oney Parts Admin</h3>

    <?php if($error): ?>
        <div class="alert alert-danger text-center">
            <?= $error ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" placeholder="Masukkan email" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
        </div>

        <button type="submit" class="btn btn-warning w-100 fw-bold">
            Login
        </button>
    </form>

</div>

</body>
</html>