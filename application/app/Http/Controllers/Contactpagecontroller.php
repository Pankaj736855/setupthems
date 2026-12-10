<?php

namespace App\Http\Controllers;
use App\Models\Product;
use App\Models\Seopage;
use Illuminate\Http\Request;

class Contactpagecontroller extends Controller
{
    public function contactpage()
    {
        $seotags = Seopage::where('slug', 'contact-us')->first();
        return view('front.contact', compact('seotags'));
    }
}
