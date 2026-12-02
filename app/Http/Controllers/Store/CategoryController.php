<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display category page with products.
     */
    public function show($slug, Request $request)
    {
        $category = Category::with(['translation', 'parent.translation'])
            ->where('slug', $slug)
            ->firstOrFail();

        $query = Product::with([
            'translations',
            'primaryVariant',
            'reviews',
            'images',
        ])
            ->withCount(['reviews' => function ($q) {
                $q->where('is_approved', 1);
            }])
            ->withAvg(['reviews' => function ($q) {
                $q->where('is_approved', 1);
            }], 'rating')
            ->where('status', 1)
            ->where('category_id', $category->id);

        if ($request->filled('min_price') || $request->filled('max_price')) {

            $minPrice = $request->input('min_price');
            $maxPrice = $request->input('max_price');

            $query->whereHas('primaryVariant', function ($q) use ($minPrice, $maxPrice) {

                if ($minPrice !== null && $minPrice !== '') {
                    $q->where('price', '>=', (float) $minPrice);
                }

                if ($maxPrice !== null && $maxPrice !== '') {
                    $q->where('price', '<=', (float) $maxPrice);
                }

            });
        }

        if ($request->filled('sort')) {
            switch ($request->sort) {
                case 'price_asc':
                    $query->join('product_variants', 'products.id', '=', 'product_variants.product_id')
                        ->where('product_variants.is_primary', 1)
                        ->orderBy('product_variants.price', 'asc')
                        ->select('products.*');
                    break;

                case 'price_desc':
                    $query->join('product_variants', 'products.id', '=', 'product_variants.product_id')
                        ->where('product_variants.is_primary', 1)
                        ->orderBy('product_variants.price', 'desc')
                        ->select('products.*');
                    break;

                case 'newest':
                    $query->latest();
                    break;

                case 'oldest':
                    $query->oldest();
                    break;

                

                default:
                    $query->latest();
                    break;
            }
        } else {
            $query->latest();
        }

        $products = $query->paginate(20);


        $breadcrumbs = [];
        $parent = $category;
        while ($parent) {
            $breadcrumbs[] = $parent;
            $parent = $parent->parent;
        }
        $breadcrumbs = array_reverse($breadcrumbs);
        $brands = Brand::with('translation')->withCount('products')->get();

        // return view('themes.default.category', compact('category', 'products', 'breadcrumbs'));

        if ($request->ajax()) {
            return view('themes.default.partials.product-list', compact('products'))->render();
        }

        return view('themes.default.category', compact('products', 'brands','category'));
    }
}
