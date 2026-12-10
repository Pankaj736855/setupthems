<?php

namespace App\Http\Controllers;
use App\Models\Product;
use App\Models\Seopage;
use App\Models\Category;
use Illuminate\Http\Request;

class Productspagecontroller extends Controller
{
    public function productspage()
    {
        $seotags = Seopage::where('slug', 'products')->first();

        $categories = Category::where(function($query){
            $query->whereNull('parent_id')
                ->orWhere('parent_id', 0);
        })->get();

        $allproducts = Product::select(
            'products.*',
            'categories.title as category_name',
            'categories.slug as category_slug'
        )
        ->leftJoin('product_categories', 'products.id', '=', 'product_categories.product_id')
        ->leftJoin('categories', 'categories.id', '=', 'product_categories.category_id')
        ->where('products.cat_status', 1)
        ->orderBy('products.short_order')
        ->get();
        
        return view('front.products', compact('seotags','categories','allproducts'));
    }

    public function Categoryproducts($slug)
    {
        $slugcategory = Category::where('slug', $slug)->first();
        if(empty($slugcategory)){
            return redirect()->to('/');
        }
        $categories = Category::where(function($query){
            $query->whereNull('parent_id')
                ->orWhere('parent_id', 0);
        })->get();
        
        $allproducts = Product::select(
            'products.*',
            'categories.title as category_name',
            'categories.slug as category_slug'
        )
        ->leftJoin('product_categories', 'products.id', '=', 'product_categories.product_id')
        ->leftJoin('categories', 'categories.id', '=', 'product_categories.category_id')
        ->where('products.cat_status', 1)
        ->where('categories.slug', $slug)
        ->orderBy('products.short_order')
        ->get();
        return view('front.products', compact('categories','allproducts','slugcategory'));
    }

    public function productdetailpage($slug)
    {
        $slugproduct = Product::where('slug', $slug)->first();
        if(empty($slugproduct)){
            return redirect()->to('/');
        }
        return view('front.product', compact('slugproduct'));
    }
}
