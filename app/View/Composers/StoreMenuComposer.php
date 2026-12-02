<?php

namespace App\View\Composers;

use App\Models\Category;
use App\Models\Menu;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class StoreMenuComposer
{
    public function compose(View $view)
    {
        $locale = app()->getLocale();
        $headerMenu = null;

        if (Schema::hasTable('menus')) {
            $headerMenu = Menu::where('status', 1)
                ->with([
                    'menuItems' => function ($query) use ($locale) {
                        $query->orderBy('order_number', 'asc')
                            ->with(['translation' => function ($query) use ($locale) {
                                $query->where('language_code', $locale);
                            }]);
                    },
                ])
                ->first();

            // $view->with('headerMenu', $headerMenu);
        }

        $categories = Category::where('status', 1)->with(['translation' => function ($query) use ($locale) {
                            $query->where('language_code', $locale); }]) ->get();

        $view->with('categories', $categories);
        $view->with([ 'categories' => $categories, 'headerMenu' => $headerMenu, ]);
            
    }
}
