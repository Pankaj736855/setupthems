<?php

namespace App\Http\Controllers;
use App\Models\Product;
use App\Models\Seopage;
use Illuminate\Http\Request;

class Aboutpagecontroller extends Controller
{
    public function aboutpage()
    {
        $seotags = Seopage::where('slug', 'about-us')->first();

        $featuredProducts = Product::select(
            'products.*',
            'categories.title as category_name',
            'categories.slug as category_slug'
        )
        ->leftJoin('product_categories', 'products.id', '=', 'product_categories.product_id')
        ->leftJoin('categories', 'categories.id', '=', 'product_categories.category_id')
        ->where('products.cat_status', 1)
        ->whereRaw("FIND_IN_SET(1, products.status_tags)")
        ->orderBy('products.short_order')
        ->get();

        return view('front.about', compact('featuredProducts','seotags'));
    }
}
