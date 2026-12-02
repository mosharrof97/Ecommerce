<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\LandingPage;

class LandingPageController extends Controller
{
    public function landing($slug)
    {
        // dd($slug);
        $landingPage = LandingPage::with(['product.translation', 'page'])->where('status', true)->where('slug', $slug)->firstOrFail();
        $product = $landingPage->product;

        // dd( $landingPage);
        // dd($product->variants);

        return view($landingPage->page->url, compact(['landingPage', 'product']));
    }
}
