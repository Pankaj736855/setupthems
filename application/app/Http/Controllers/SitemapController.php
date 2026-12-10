<?php

namespace App\Http\Controllers;

use App\Models\Seopage;
use App\Models\Product;
use App\Models\Category;
use App\Models\Blog;

class SitemapController extends Controller
{
    public function index()
    {
        $seopages      = Seopage::get();
        $pages      = Blog::where('assign_data',2)->get();
        $categories = Category::where('cat_status',1)->get();
        $products   = Product::where('cat_status',1)->get();
        $blogs      = Blog::where('assign_data',1)->get();

        return response()
            ->view('sitemap', compact(
                'seopages',
                'pages',
                'categories',
                'products',
                'blogs'
            ))
            ->header('Content-Type', 'text/xml');
    }
}