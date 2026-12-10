<?php
namespace App\Http\Controllers\Admin;

use App\Models\Category;
use App\Models\Product;
use App\Models\Testimonial;
use App\Models\Blog;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login()
    {
        if(Auth::guard('admin')->check())
        {
            return redirect('lvadmin/dashboard');
        }
        return view('admin.login');
    }

    public function loginCheck(Request $request)
    {
        $request->validate([
            'email_username' => 'required',
            'password' => 'required'
        ]);

        $login_type = filter_var($request->email_username, FILTER_VALIDATE_EMAIL)
                        ? 'email'
                        : 'username';
        $remember = $request->remember_me ? true : false;

        if(Auth::guard('admin')->attempt([
                $login_type => $request->email_username,
                'password' => $request->password
            ], $remember))
        {
            return redirect('lvadmin/dashboard');
        }
        return back()->with('error','Invalid Login Credentials');
    }

    public function dashboard()
{
    $totalCategories = Category::count();
    $totalPosts = Blog::count();
    $totalProducts = Product::count();
    $totalTestimonials = Testimonial::count();

    return view('admin.dashboard', compact(
        'totalCategories',
        'totalPosts',
        'totalProducts',
        'totalTestimonials'
    ));
}

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('lvadmin/login')
                ->with('success','Logout Successfully');
    }

    public function profilesettings()
    {
        try {
            $editdata = Admin::first();
            return view('admin.profile-settings', compact('editdata'));
        } catch (\Exception $e) {
            abort(404);
        }
    }

    public function submitForm(Request $request)
    {
        $data = Admin::first();

        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'username' => 'required',
            'display_img' => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:800',
        ],[
            'name.required' => 'Name is required',
            'email.required' => 'Email is required',
            'username.required' => 'Username is required',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Profile Image Upload
        |--------------------------------------------------------------------------
        */

        $display_img = $data->display_img ?? '';

        if($request->hasFile('display_img'))
        {
            if(!empty($data->display_img))
            {
                $oldPath = public_path(
                    'basedir/uploads/profilesettings/'.
                    $data->display_img
                );

                if(file_exists($oldPath))
                {
                    unlink($oldPath);
                }
            }
            $file = $request->file('display_img');

            $display_img = time().'_'.
                            $file->getClientOriginalName();
            $uploadPath = public_path(
                'basedir/uploads/profilesettings'
            );
            if(!file_exists($uploadPath))
            {
                mkdir($uploadPath, 0777, true);
            }
            $file->move(
                $uploadPath,
                $display_img
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Save Profile
        |--------------------------------------------------------------------------
        */
        $data->name = $request->name;
        $data->username = $request->username;
        $data->email = $request->email;
        $data->display_img = $display_img;

        // Password change only if entered
        if(!empty($request->password))
        {
            $data->password = bcrypt($request->password);
        }
        $data->save();
        return response()->json([
            'status' => true,
            'is_edit' => true,
            'message' => 'Profile Updated Successfully'
        ]);
    }

    public function deleteImage(Request $request)
    {
        $data = Admin::find($request->pid);
        if(!$data){
            return response()->json([
                'status' => false
            ]);
        }
        if($request->type == 'display_img'){
            if($data->display_img &&
                file_exists(public_path('basedir/uploads/profilesettings/'.$data->display_img))){
                unlink(public_path('basedir/uploads/profilesettings/'.$data->display_img));
            }
            $data->display_img = null;
        }
        $data->save();
        return response()->json([
            'status' => true
        ]);
    }
}