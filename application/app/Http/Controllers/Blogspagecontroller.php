<?php

namespace App\Http\Controllers;
use App\Models\Seopage;
use App\Models\Blog;
use Illuminate\Http\Request;

class Blogspagecontroller extends Controller
{
    public function blogspage()
    {
        $seotags = Seopage::where('slug', 'blog')->first();
        $blogs = Blog::orderBy('id','desc')->get();
        return view('front.blogs', compact('seotags','blogs'));
    }

    public function blogdetailpage($slug){
        $blog = Blog::where('slug','=',$slug)->first();
        $latestblog = Blog::orderBy('id','desc')->take(5)->get();
        if(!empty($blog)){
            return view('front.blog', compact('blog','latestblog'));
        }else{
            return redirect()->to('/');
        }
    }
}
