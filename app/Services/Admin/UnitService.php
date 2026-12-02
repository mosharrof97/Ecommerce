<?php
namespace App\Services\Admin;

use App\Repositories\Admin\Unit\UnitRepositoryInterface;




class UnitService{

    protected $unitRepository;

    public function __construct( UnitRepositoryInterface $unitRepository){
        $this->unitRepository = $unitRepository;
    }

    public function getData(){
        $units = $this->unitRepository->getData();

        return $units;
    }

    public function store($request){
        // dd($request);
        return $this->unitRepository->store($request);
    }

    public function update($id, $data){
        return $this->unitRepository->update($id, $data);
    }

    public function delete($id){
        return $this->unitRepository->delete($id);
    }
}