<?php
namespace App\Models;

abstract class AbstractModel {
    protected $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    abstract public function read();
}