<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Blog;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Crypt;

class Blogcontroller extends Controller
{
    public function blog()
    {
        $categories = Category::where(function($query){
            $query->whereNull('parent_id')
                ->orWhere('parent_id', 0);
        })->get();
        return view('admin.blog', compact('categories'));
    }

    public function blogspage()
    {
        return view('admin.blogs');
    }

    public function editblog($id)
    {
        try {
            $categories = Blog::where(function($query){
            $query->whereNull('parent_id')
                ->orWhere('parent_id', 0);
            })->get();
            $id = Crypt::decryptString($id);
            $editdata = Blog::findOrFail($id);
            return view('admin.blog', compact('editdata','categories'));
        } catch (\Exception $e) {
            abort(404);
        }
    }

    public function blogsData(Request $request, $type)
    {
        $blogs = Blog::where('assign_data',$type)->orderBy('id', 'DESC')->get();

        $data = [];

        foreach($blogs as $blog)
        {
            $data[] = [

                /*
                |--------------------------------------------------------------------------
                | Blog Title
                |--------------------------------------------------------------------------
                */

                'title' => '

                    <div class="d-flex align-items-center gap-2">

                        <input
                            class="short_order listingshort_order"
                            value="'.$blog->short_order.'"
                            data-item_id="'.$blog->id.'"
                        >

                        <span
                            class="wordlimit"
                            data-bs-toggle="tooltip"
                            data-bs-placement="top"
                            title="'.$blog->title.'"
                        >
                            '.$blog->title.'
                        </span>

                    </div>

                ',

                /*
                |--------------------------------------------------------------------------
                | Blog Image
                |--------------------------------------------------------------------------
                */

                'image' => '
                <div class="d-flex align-items-center gap-2">
                    <!-- Display Image -->
                    '.(
                        $blog->display_img
                        ? '<img
                                src="'.asset('basedir/uploads/blogs/'.$blog->display_img).'"
                                width="40"
                                height="40"
                                data-bs-toggle="tooltip" data-bs-placement="top" title="'.$blog->display_img_alt.'"
                                style="object-fit:cover;border-radius:5px;"
                            >'
                        : '<img
                                src="'.asset('basedir/webpanel/img/no-img.png').'"
                                width="40"
                                height="40"
                                style="object-fit:cover;border-radius:5px;"
                            >'
                    ).'
                    <!-- Banner Image -->
                    '.(
                        $blog->bc_img
                        ? '<img
                                src="'.asset('basedir/uploads/blogs/'.$blog->bc_img).'"
                                width="30"
                                data-bs-placement="top" title="'.$blog->bc_img_alt.'"
                                style="object-fit:cover;border-radius:5px;"
                            >'
                        : '<img
                                src="'.asset('basedir/webpanel/img/no-img.png').'"
                                width="30"
                                height="30"
                                style="object-fit:cover;border-radius:5px;"
                            >'
                    ).'
                </div>
                ',

                /*
                |--------------------------------------------------------------------------
                | Status Tags
                |--------------------------------------------------------------------------
                */

                'status_tags' => collect(
                    explode(',', $blog->status_tags)
                )->map(function ($tag) {

                    return match(trim($tag)) {

                        '1' => '
                            <span class="badge bg-primary me-1 statustagbages">
                                Featured
                            </span>
                        ',

                        '2' => '
                            <span class="badge bg-success me-1 statustagbages">
                                New Arrivals
                            </span>
                        ',

                        '3' => '
                            <span class="badge bg-warning me-1 statustagbages">
                                Best Selling
                            </span>
                        ',

                        default => ''
                    };

                })->implode(''),

                /*
                |--------------------------------------------------------------------------
                | Created Date
                |--------------------------------------------------------------------------
                */

                'created_at' => date(
                    'd M Y',
                    strtotime($blog->created_at)
                ),

                /*
                |--------------------------------------------------------------------------
                | Status
                |--------------------------------------------------------------------------
                */

                'status' => '

                    <div class="d-flex flex-column gap-1">

                        '.(

                            $blog->cat_status == 1

                            ? '
                                <span class="badge bg-success statustagbages">
                                    Active
                                </span>
                            '

                            : '
                                <span class="badge bg-danger statustagbages">
                                    Inactive
                                </span>
                            '

                        ).'

                    </div>

                ',

                /*
                |--------------------------------------------------------------------------
                | Action
                |--------------------------------------------------------------------------
                */

                'action' => '

                    <div class="dropdown d-inline-block">

                        <button
                            type="button"
                            class="drop-arrow-none btn btn-icon btn-outline-light btn-sm border-0"
                            data-bs-toggle="dropdown"
                        >
                            <i class="ti ti-dots-vertical fs-18 text-dark"></i>
                        </button>

                        <ul class="dropdown-menu dropdown-menu-end">

                            <li>

                                <a
                                    class="dropdown-item"
                                    href="'.url(
                                        config('constants.admin_prefix').'/blog/edit/'.
                                        Crypt::encryptString($blog->id)
                                    ).'"
                                >
                                    Edit
                                </a>

                            </li>

                            <li>

                                <a
                                    class="dropdown-item text-danger deleteBlog"
                                    href="javascript:void(0)"
                                    data-id="'.$blog->id.'"
                                >
                                    Delete
                                </a>

                            </li>

                        </ul>

                    </div>

                '
            ];
        }

        return DataTables::of($data)

            ->addIndexColumn()

            ->rawColumns([
                'title',
                'image',
                'status_tags',
                'status',
                'action'
            ])

            ->make(true);
    }

    public function submitForm(Request $request)
    {
        // Decode ID
        $id = !empty($request->e_id)
                ? base64_decode($request->e_id)
                : '';
        /*
        |--------------------------------------------------------------------------
        | Validation
        |--------------------------------------------------------------------------
        */
        $request->validate([
            'title' => 'required',
            'slug' => 'required|unique:blogs,slug,'.($id ?? ''),
            'short_order' => 'nullable|unique:blogs,short_order,'.($id ?? ''),
            'display_img' => 'nullable|image|mimes:jpg,webp,jpeg,png,gif|max:800',
            'bc_img' => 'nullable|image|mimes:jpg,jpeg,webp,png,gif|max:800',

        ],[
            'title.required' => 'Title is required',
            'slug.required' => 'Slug is required',
            'slug.unique' => 'Slug already exists',
            'display_img.max' => 'Display image max size 800KB',
            'bc_img.max' => 'Banner image max size 800KB',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Edit Or Add
        |--------------------------------------------------------------------------
        */

        if(!empty($id))
        {
            $data = Blog::find($id);
            if(!$data)
            {
                return response()->json([
                    'status' => false,
                    'message' => 'Data Not Found'
                ]);
            }
        }else{
            $data = new Blog();
        }

        /*
        |--------------------------------------------------------------------------
        | Display Image Upload
        |--------------------------------------------------------------------------
        */

        $display_img = $request->e_display_img;
        if($request->hasFile('display_img'))
        {
            // Delete Old Image
            if(!empty($request->e_display_img))
            {
                $oldPath = public_path(
                    'basedir/uploads/blogs/'.$request->e_display_img
                );
                if(file_exists($oldPath))
                {
                    unlink($oldPath);
                }
            }

            $file = $request->file('display_img');
            $display_img = time().'_display.'.
                            $file->getClientOriginalExtension();
            $uploadPath = public_path(
                'basedir/uploads/blogs'
            );
            if(!file_exists($uploadPath))
            {
                mkdir($uploadPath, 0777, true);
            }
            $file->move($uploadPath, $display_img);
        }

        /*
        |--------------------------------------------------------------------------
        | Banner Image Upload
        |--------------------------------------------------------------------------
        */

        $bc_img = $request->e_bc_img;

        if($request->hasFile('bc_img'))
        {
            // Delete Old Image
            if(!empty($request->e_bc_img))
            {
                $oldPath = public_path(
                    'basedir/uploads/blogs/'.$request->e_bc_img
                );
                if(file_exists($oldPath))
                {
                    unlink($oldPath);
                }
            }

            $file = $request->file('bc_img');
            $bc_img = time().'_banner.'.
                        $file->getClientOriginalExtension();

            $uploadPath = public_path(
                'basedir/uploads/blogs'
            );
            if(!file_exists($uploadPath))
            {
                mkdir($uploadPath, 0777, true);
            }
            $file->move($uploadPath, $bc_img);
        }

        /*
        |--------------------------------------------------------------------------
        | Save Data
        |--------------------------------------------------------------------------
        */

        $data->title = $request->title;
        $data->slug = Str::slug($request->slug);
        $data->parent_id = !empty($request->parent_id)
                                ? $request->parent_id
                                : 0;
        $data->display_img = $display_img;
        $data->display_img_alt = $request->display_img_alt;
        $data->bc_img = $bc_img;
        $data->bc_img_alt = $request->bc_img_alt;
        $data->date = $request->date;
        $data->time = $request->time;
        $data->cat_status = $request->cat_status;
        $data->status_tags = isset($request->status_tags)
                                    ? implode(',', $request->status_tags)
                                    : '';
        $data->short_order = $request->short_order;
        $data->short_content = $request->short_content;
        $data->long_content = $request->long_content;
        $data->meta_title = $request->meta_title;
        $data->meta_keyword = $request->meta_keyword;
        $data->meta_desc = $request->meta_desc;
        $data->head_codes = $request->head_codes;
        $data->body_codes = $request->body_codes;
        $data->redirect_url = $request->redirect_url;
        $data->redirect_type = $request->redirect_type;
        $data->assign_data = $request->assign_data;
        $data->save();

        /*
        |--------------------------------------------------------------------------
        | Updated Categories Dropdown
        |--------------------------------------------------------------------------
        */

        $categories = Blog::with('children')
            ->where(function($query){
                $query->whereNull('parent_id')
                    ->orWhere('parent_id', 0);
            })
            ->get();

        return response()->json([
            'status' => true,
            'is_edit' => !empty($id) ? true : false,
            'message' => !empty($id)
                            ? 'Data Updated Successfully'
                            : 'Data Added Successfully',

        ]);
    }

    public function deleteblog($id)
    {
        $data = Blog::find($id);
        if(!$data)
        {
            return response()->json([
                'status' => false,
                'message' => 'Data Not Found'
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Delete Display Image
        |--------------------------------------------------------------------------
        */

        if(!empty($data->display_img))
        {
            $displayPath = public_path(
                "basedir/uploads/blogs/".$data->display_img
            );
            if(file_exists($displayPath))
            {
                unlink($displayPath);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Delete BC Image
        |--------------------------------------------------------------------------
        */

        if(!empty($data->bc_img))
        {
            $bcPath = public_path(
                "basedir/uploads/blogs/".$data->bc_img
            );

            if(file_exists($bcPath))
            {
                unlink($bcPath);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Delete data
        |--------------------------------------------------------------------------
        */

        $data->delete();

        return response()->json([
            'status' => true,
            'message' => 'Data Deleted Successfully'
        ]);
    }

    public function deleteImage(Request $request)
    {
        $data = Blog::find($request->pid);
        if(!$data){
            return response()->json([
                'status' => false
            ]);
        }
        
        if($request->type == 'display_img'){
            if($data->display_img &&
                file_exists(public_path('basedir/uploads/blogs/'.$data->display_img))){
                unlink(public_path('basedir/uploads/blogs/'.$data->display_img));
            }
            $data->display_img = null;
        }

        if($request->type == 'bc_img'){
            if($data->bc_img &&
                file_exists(public_path('basedir/uploads/blogs/'.$data->bc_img))){
                unlink(public_path('basedir/uploads/blogs/'.$data->bc_img));
            }
            $data->bc_img = null;
        }

        $data->save();
        return response()->json([
            'status' => true
        ]);
    }

    public function updateShortOrder(Request $request)
    {
        $data = Blog::find($request->id);
        if(!$data)
        {
            return response()->json([
                'status' => false,
                'message' => 'Data Not Found'
            ]);
        }
        /*
        |--------------------------------------------------------------------------
        | Check Duplicate Short Order
        |--------------------------------------------------------------------------
        */
        $exists = Blog::where(
                        'short_order',
                        $request->short_order
                    )
                    ->where(
                        'id',
                        '!=',
                        $request->id
                    )
                    ->exists();
        if($exists)
        {
            return response()->json([
                'status' => false,
                'message' => 'Short Order Already Exists'
            ]);
        }
        /*
        |--------------------------------------------------------------------------
        | Update
        |--------------------------------------------------------------------------
        */
        $data->short_order = $request->short_order;
        $data->save();
        return response()->json([
            'status' => true,
            'message' => 'Updated Successfully'
        ]);
    }
}