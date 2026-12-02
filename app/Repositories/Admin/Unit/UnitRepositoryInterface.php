<?php
namespace App\Repositories\Admin\Unit;


interface UnitRepositoryInterface{
    public function getData();
    public function find($id);
    public function store($data);
    public function Update($id, $data);
    public function delete($id);
}
