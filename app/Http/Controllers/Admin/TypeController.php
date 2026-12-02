<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Type;
use App\Models\Language;
use App\Services\Admin\TypeService;
use Illuminate\Http\Request;

class TypeController extends Controller
{
    protected $typeService;

    public function __construct(TypeService $typeService)
    {
        $this->typeService = $typeService;
    }

    public function index()
    {
        return view('admin.types.index');
    }

    public function getData(Request $request)
    {
        $types = $this->typeService->getAllTypes();

        return datatables()->of($types)->make(true);
            // ->addColumn('action', function ($type) {
            //     // return $type;
            // })
            // ->make(true);
    }

    public function create()
    {
        return view('admin.types.create');
    }

    public function store(Request $request)
    {
        $rules = [
            'logo_url' => 'nullable|file|image|mimes:jpeg,png,jpg,gif,svg,webp|max:10000',
            'translations' => 'required|array',
        ];

        foreach ($request->input('translations', []) as $lang => $data) {
            $rules["translations.$lang.name"] = 'required|string|max:255';
            $rules["translations.$lang.description"] = 'required|string|min:5';
        }

        $validated = $request->validate($rules);

        $result = $this->typeService->store($request->all());

        if ($result instanceof \Illuminate\Support\MessageBag) {
            return redirect()->back()->withErrors($result)->withInput();
        }

        return redirect()->route('admin.types.index')->with('success', __('cms.types.created'));
    }

    public function edit($id)
    {
        $type = Type::with('translations')->findOrFail($id);

        $languages = Language::active()->get();

        return view('admin.types.edit', compact('type', 'languages'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'logo_url' => 'nullable|file|image|mimes:jpeg,png,jpg,gif,svg|max:10000',
            'translations' => 'required|array',
        ]);

        $result = $this->typeService->updateType($id, $request->all());

        if ($result instanceof \Illuminate\Support\MessageBag) {
            return redirect()->back()->withErrors($result)->withInput();
        }

        return redirect()->route('admin.types.index')->with('success', __('cms.types.updated'));
    }

    public function destroy($id)
    {
        $result = $this->typeService->deleteType($id);

        if ($result) {
            return response()->json([
                'success' => true,
                'message' => __('cms.types.deleted'),
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting type.',
            ]);
        }
    }

    public function updateStatus(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:types,id',
            'status' => 'required|boolean',
        ]);

        $type = Type::find($request->id);
        $type->status = $request->status;
        $type->save();

        if ($type) {
            return response()->json([
                'success' => true,
                'message' => __('cms.types.status_updated'),
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'type status could not be updated.',
            ]);
        }
    }
}
