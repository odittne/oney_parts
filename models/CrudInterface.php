<?php
namespace App\Models;

interface CrudInterface {
    public function create($data);
    public function read();
    public function update($id, $data);
    public function delete($id);
}