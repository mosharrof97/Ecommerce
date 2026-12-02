<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $locale = app()->getLocale();

        $filters = [
            'category' => $request->input('category', []),
            'brand' => $request->input('brand', []),
            'price_min' => $request->input('price_min'),
            'price_max' => $request->input('price_max'),
            'color' => $request->input('color', []),
            'size' => $request->input('size', []),
        ];

        $query = Product::with(['translation', 'variants.attributeValues'])
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->when(! empty($filters['category']), function ($query) use ($filters) {
                $query->whereIn('category_id', $filters['category']);
            })
            ->when(! empty($filters['brand']), function ($query) use ($filters) {
                $query->whereIn('brand_id', $filters['brand']);
            })
            ->whereHas('variants', function ($variantQuery) use ($filters) {
                
                $variantQuery
                    ->when($filters['price_min'], function ($q) use ($filters) {
                        $q->where('price', '>=', $filters['price_min']);
                    })
                    ->when($filters['price_max'], function ($q) use ($filters) {
                        
                        $q->where('price', '<=', $filters['price_max']);
                    })
                    ->when(! empty($filters['color']), function ($q) use ($filters) {
                        $q->whereHas('attributeValues', function ($avQuery) use ($filters) {
                            $avQuery->whereIn('value', $filters['color'])
                                ->whereHas('attribute', function ($aQuery) {
                                    $aQuery->where('name', 'Color');
                                });
                        });
                    })
                    ->when(! empty($filters['size']), function ($q) use ($filters) {
                        $q->whereHas('attributeValues', function ($avQuery) use ($filters) {
                            $avQuery->whereIn('value', $filters['size'])
                                ->whereHas('attribute', function ($aQuery) {
                                    $aQuery->where('name', 'Size');
                                });
                        });
                    });
            });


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

            // dd($products);

        $brands = Brand::with('translation')->withCount('products')->get();
        $categories = Category::with('translation')->withCount('products')->get();

        if ($request->ajax()) {
            return view('themes.default.partials.product-list', compact('products'))->render();
        }

        return view('themes.default.shop', compact('products', 'categories', 'brands'));
    }
}
