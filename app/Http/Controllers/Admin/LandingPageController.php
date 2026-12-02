<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LandingPage;
use App\Models\Page;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class LandingPageController extends Controller
{
    public function index()
    {

        // $pages = LandingPage::select('langing_pages.*');
        // dd($pages);
        $landingPage = LandingPage::get();

        // dd($landingPage);
        return view('admin.landing_page_setup.index', compact('landingPage'));
    }

    public function data(Request $request)
    {
        $pages = LandingPage::select('landing_pages.*');

        return DataTables::of($pages)
            ->addColumn('product_name', function ($page) {
                return $page->product?->translation?->name ?? '---';
            })
            ->addColumn('page_name', function ($page) {
                return $page->page?->name ?? '---';
            })
            ->addColumn('action', function ($page) {
                $editRoute = route('admin.landing.page.edit', $page->slug);
                $landingRoute = route('landing.page', $page->slug);

                return '
    <span class="border border-info dt-trash rounded-3 d-inline-block">
        <a href="'.$landingRoute.'" target="_blank"> <i class="bi bi-eye-fill pencil-edit-color"></i></a>
    </span>

    <span class="border border-edit dt-trash rounded-3 d-inline-block">
        <a href="'.$editRoute.'">
            <i class="bi bi-pencil-fill pencil-edit-color"></i>
        </a>
    </span>

    <span class="border border-danger dt-trash rounded-3 d-inline-block" onclick="deletePage(\''.e($page->slug).'\')">
        <i class="bi bi-trash-fill text-danger"></i>
    </span>
    ';
            })->editColumn('status', function ($page) {
                return $page->status;
            })
            ->rawColumns(['action', 'status'])
            ->make(true);
    }

    public function create()
    {
        $pages = Page::get();
        $products = Product::with('translations')->get();

        return view('admin.landing_page_setup.create', compact(['pages', 'products']));
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'product_id' => ['required'],
            'page_id' => ['required'],
        ]);

        $baseSlug = Str::slug($request->name);
        $slug = $baseSlug;
        $counter = 1;

        while (LandingPage::where('slug', $slug)->exists()) {
            $slug = 'landing-'.$baseSlug.'-'.$counter++;
        }
        LandingPage::create([
            'product_id' => $request->product_id,
            'page_id' => $request->page_id,
            'slug' => $slug,
            // 'status' => $request->status ?? 1,
        ]);

        return redirect()->route('admin.landing.page.index');
    }

    public function edit($slug)
    {
        $pages = Page::get();
        $products = Product::with('translations')->get();
        $landingPage = LandingPage::where('slug', $slug)->firstOrFail();

        return view('admin.landing_page_setup.edit', compact(['pages', 'landingPage', 'products']));
    }

    public function update($slug)
    {
        $page = LandingPage::where('slug', $slug)->firstOrFail();
        $request->validate([
            'product_id' => ['required'],
            'page_id' => ['required'],
        ]);

        $page->update([
            'product_id' => $request->product_id,
            'page_id' => $request->page_id,
            // 'status' => $request->status ?? 1,
        ]);

        return redirect()->route('admin.landing.page.edit', $page->slug);
    }

    public function status(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:products,id',
            'status' => 'required|boolean',
        ]);
        $landingPage = LandingPage::find($request->id);
        $landingPage->update([
            'status' => $request->status,
        ]);
        if ($landingPage) {
            return response()->json(['success' => true, 'message' => __('cms.landing.status_updated')]);
        } else {
            return response()->json(['success' => false, 'message' => 'Landing Page status could not be updated.']);
        }
    }

    public function destroy($slug)
    {
        $page = LandingPage::where('slug', $slug)->firstOrFail();
        $page->delete();

        return response()->json([
            'success' => true,
            'message' => 'Page deleted successfully.',
        ]);
    }
}
