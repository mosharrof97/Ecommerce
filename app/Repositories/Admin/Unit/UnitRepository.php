<?php
namespace App\Repositories\Admin\Unit;

use App\Models\Unit;
// use App\Repositories\Admin\Unit\UnitRepositoryInterface;

class UnitRepository implements UnitRepositoryInterface
{
    public function getData(){
        return Unit::all();
    }

    public function find($id){
         return Unit::findOrFail($id);
    }

    public function store($data){
        return Unit::create($data);
    }

    public function Update($id, $data){
        // dd($data);
        $unit = Unit::findOrFail($id);
        $unit->update($data);

        return $unit;
    }
    public function delete($id){
        $unit = Unit::findOrFail($id);

        return $unit->delete();
    }
}
