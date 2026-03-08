<?php
namespace App\Models;

class User extends AbstractModel {

    public function register($data) {
        $sql = "INSERT INTO users(nama,email,password,role)
                VALUES(:nama,:email,:password,'user')";
        return $this->conn->prepare($sql)->execute($data);
    }

    public function login($email,$password) {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE email=?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if($user && password_verify($password,$user['password'])){
            return $user;
        }
        return false;
    }

    public function read(){
        return $this->conn->query("SELECT * FROM users");
    }
}