<?php
namespace App\Http\Controllers;
use App\Models\Seopage;
use App\Models\Category;
use App\Models\Product;
use App\Models\Medialibrary;
use App\Models\Testimonial;
use App\Models\Blog;
use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactMail;
use App\Models\Emailsettings;
use App\Mail\ContactReplyMail;

class Homepagecontroller extends Controller
{
    public function homepage()
    {
        $seotags = Seopage::where('slug', 'home')->first();
        $categories = Category::where(function($query){
            $query->whereNull('parent_id')
                ->orWhere('parent_id', 0);
        })->get();
        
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

        $newarrivalsProducts = Product::select(
            'products.*',
            'categories.title as category_name',
            'categories.slug as category_slug'
        )
        ->leftJoin('product_categories', 'products.id', '=', 'product_categories.product_id')
        ->leftJoin('categories', 'categories.id', '=', 'product_categories.category_id')
        ->where('products.cat_status', 1)
        ->whereRaw("FIND_IN_SET(2, products.status_tags)")
        ->orderBy('products.short_order')
        ->get();

        $certificateslogo = Medialibrary::where('category_id',3)->where('status',1)->get();
        $testimonials = Testimonial::where('status',1)->get();
        $latestblog = Blog::where('cat_status', 1)
        ->latest('id')
        ->limit(3)
        ->get();

        // Banners (Publish status, sort order ke hisaab se)
        $banners = Banner::where('status', 1)
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'desc')
            ->get();

        return view('front.index', compact('categories','featuredProducts','newarrivalsProducts','certificateslogo','testimonials','latestblog','seotags','banners'));
    }

    public function contactSubmit(Request $request)
    {
        $validator = \Validator::make($request->all(), [
            'name'      => 'required|max:100',
            'email'     => 'nullable|email|max:100',
            'phone'     => 'required|max:20',
            'message'   => 'required|max:1000',

        ]);

        if ($validator->fails()) {

            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);

        }
        try {
            $data = [
                'name'      => $request->name,
                'email'     => $request->email,
                'phone'     => $request->phone,
                'message'   => $request->message,
            ];
            
            $mailsetupdetails = Emailsettings::first();
            $mail = Mail::to($mailsetupdetails->to_mail);
            if (!empty($mailsetupdetails->cc_mail)) {
                $mail->cc(array_map('trim', explode(',', $mailsetupdetails->cc_mail)));
            }
            if (!empty($mailsetupdetails->bcc_mail)) {
                $mail->bcc(array_map('trim', explode(',', $mailsetupdetails->bcc_mail)));
            }
            $mail->send(new ContactMail($data));
                
            // Customer Thank You Mail
            Mail::to($request->email)->send(new ContactReplyMail($data));
            return response()->json([
                'status' => true,
                'message' => 'Thank you! Your enquiry has been submitted successfully.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile()
            ]);
        }
    }
}