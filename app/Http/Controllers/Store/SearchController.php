<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Storage;

class SearchController extends Controller
{
    // public function suggestions(Request $request)
    // {
    //     $query = $request->input('q');
    //     $locale = $request->input('locale', App::getLocale());
            
    //     $products = Product::whereHas('translations', function ($q) use ($query, $locale) {
    //         $q->where('name', 'like', "%{$query}%")->where('language_code', $locale);
    //     })
    //         ->with([
    //             'translations' => function ($q) use ($locale) {
    //                 $q->where('language_code', $locale)->select('product_id', 'name');
    //             },
    //             'thumbnail',
    //         ])
    //         ->limit(10)
    //         ->get(['id', 'slug']);

    //     // $products = $products->map(function ($product) {
    //     //     return [
    //     //         'id' => $product->id,
    //     //         'slug' => $product->slug,
    //     //         'thumbnail' => $product->thumbnail
    //     //             ? Storage::url($product->thumbnail->image_url)
    //     //             : asset('default-thumbnail.jpg'),
    //     //         'name' => $product->translations->first()->name ?? null,
    //     //     ];
    //     // });

    //     return response()->json(['products'=>$products]);
    // }

//     public function suggestions(Request $request)
// {
//     $query = trim($request->input('q', ''));
//     $locale = $request->input('locale', App::getLocale());

//     if (strlen($query) < 2) {
//         return response()->json([
//             'products' => []
//         ]);
//     }

//     $products = Product::where('status', 1)
//         ->whereHas('translations', function ($q) use ($query, $locale) {
//             $q->where('language_code', $locale)
//                 ->where('name', 'like', "%{$query}%");
//         })
//         ->with([
//             'translations' => function ($q) use ($locale) {
//                 $q->where('language_code', $locale)
//                     ->select('product_id', 'name');
//             },
//             'thumbnail',
//         ])
//         ->limit(10)
//         ->get(['id', 'slug']);

//     $products = $products->map(function ($product) {

//         return [
//             'id' => $product->id,
//             'slug' => $product->slug,
//             'name' => $product->translations->first()->name ?? '',
//             'thumbnail' => $product->thumbnail
//                 ? Storage::url($product->thumbnail->image_url)
//                 : asset('assets/img/default.jpg'),
//         ];
//     });

//     return response()->json([
//         'products' => $products
//     ]);
// }

public function suggestions(Request $request)
{
    $query = trim($request->input('q', ''));
    $locale = $request->input('locale', App::getLocale());

    if (mb_strlen($query) < 2) {
        return response()->json([
            'products' => []
        ]);
    }

    $products = Product::query()
        ->where('status', 1)

        // Product translation অনুযায়ী search
        ->whereHas('translations', function ($q) use ($query, $locale) {
            $q->where('language_code', $locale)
                ->where('name', 'LIKE', '%' . $query . '%');
        })

        ->with([
            'translations' => function ($q) use ($locale) {
                $q->where('language_code', $locale);
            },
            'thumbnail'
        ])

        ->select('id', 'slug')
        ->limit(10)
        ->get();

    // $products = $products->map(function ($product) {

    //     $translation = $product->translations->first();

    //     return [
    //         'id' => $product->id,
    //         'slug' => $product->slug,
    //         'name' => $translation?->name ?? '',
    //         'thumbnail' => $product->thumbnail
    //             ? Storage::url($product->thumbnail->image_url)
    //             : asset('assets/img/default.jpg'),
    //     ];
    // })->values();

    $products = $products->map(function ($product) {
        $translation = $product->translations->first();
        $variant = $product->primaryVariant;

        return [
            'id' => $product->id,
            'slug' => $product->slug,
            'name' => $translation?->name ?? '',
            'thumbnail' => $product->thumbnail
                ? Storage::url($product->thumbnail->image_url)
                : asset('assets/img/default.jpg'),
            'price' => $variant?->price,
            'discount_price' => $variant?->discount_price,
            'currency' => $currency->symbol ?? '৳',
            'unit' => $variant?->unit ?? 'per kg',
            'stock' => $variant?->stock,
        ];
    })->values();

    return response()->json([
        'products' => $products
    ]);
}

    public function searchResults(Request $request)
    {
        $query = $request->input('q');
        $locale = $request->input('language_code', App::getLocale());

        $products = Product::whereHas('translations', function ($q) use ($query, $locale) {
            $q->where('name', 'like', "%{$query}%")->where('language_code', $locale);
        })
            ->with([
                'translations' => function ($q) use ($locale) {
                    $q->where('language_code', $locale)->select('product_id', 'name', 'description');
                },
                'thumbnail',
            ])
            ->paginate(10);

        return view('search-results', compact('products', 'query'));
    }
}
