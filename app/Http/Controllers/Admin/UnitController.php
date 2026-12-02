<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Unit;
use App\Services\Admin\UnitService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UnitController extends Controller
{
    protected $unitService;
    public function __construct(UnitService $unitService){
        $this->unitService = $unitService;
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $units = $this->unitService->getData();

        // dd($units);
        return view('admin.units.index');
    }

    public function getData(Request $request){
        $units = $this->unitService->getData();

    
        return datatables()->of($units)->make(true);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.units.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $rules = [
            // 'logo_url' => 'nullable|file|image|mimes:jpeg,png,jpg,gif,svg,webp|max:10000',
            'name'=> 'required|string|max:255',
            // 'description'=> 'required|string|min:5',
        ];

        $validated = $request->validate($rules);
        // dd($request->all());
        $unit = $this->unitService->store($request->all());

        return redirect()->route('admin.units.index')->with('success', __('cms.units.created'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Unit $unit)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $unit = Unit::findOrFail($id);
        return view('admin.units.edit', compact('unit'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // $name = strtolower(trim($request->name));
        $name = ucfirst(strtolower(trim($request->name)));

        $request->merge([
            'name' => $name,
        ]);

        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('units', 'name')->ignore($id),
            ],
        ]);
        // dd($request->all());
        $unit = $request->all();
        
        $this->unitService->update($id, $unit);

        return redirect()->route('admin.units.index')->with('success', __('cms.units.update'));
        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $this->unitService->delete($id);

        return redirect()->route('admin.units.index')->with('success', __('cms.units.delete'));
    }
}
