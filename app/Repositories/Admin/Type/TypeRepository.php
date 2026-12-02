<?php

namespace App\Repositories\Admin\Type;

use App\Models\Type;

class TypeRepository implements TypeRepositoryInterface
{
    public function getAll()
    {
        return Type::all();
    }

    public function find($id)
    {
        return Type::findOrFail($id);
    }

    public function store($data)
    {
        return Type::create([
            'slug' => $data['slug'],
            'logo_url' => $data['logo_url'],
            'status' => $data['status'],
        ]);
    }

    public function update($id, array $data)
    {
        $type = Type::findOrFail($id);
        $type->update($data);

        return $type;
    }

    public function delete($id)
    {
        $type = Type::findOrFail($id);

        return $type->delete();
    }
}
