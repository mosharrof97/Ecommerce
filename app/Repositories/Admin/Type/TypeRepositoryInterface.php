<?php

namespace App\Repositories\Admin\Type;

interface TypeRepositoryInterface
{
    public function getAll();

    public function find($id);

    public function store(array $data);

    public function update($id, array $data);

    public function delete($id);
}
