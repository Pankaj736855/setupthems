<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\ProductCategory;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Crypt;

class Categorycontroller extends Controller
{
    public function category()
    {
        $categories = Category::where(function($query){
            $query->whereNull('parent_id')
                ->orWhere('parent_id', 0);
        })->get();
        return view('admin.category', compact('categories'));
    }

    public function categoriespage()
    {
        return view('admin.categories');
    }

    public function editcategory($id)
    {
        try {
            $categories = Category::where(function($query){
            $query->whereNull('parent_id')
                ->orWhere('parent_id', 0);
            })->get();
            $id = Crypt::decryptString($id);
            $editdata = Category::findOrFail($id);
            return view('admin.category', compact('editdata','categories'));
        } catch (\Exception $e) {
            abort(404);
        }
    }

    public function categoriesData(Request $request)
    {
        // $categories = Category::with('children')
        //     ->orderBy('id', 'DESC')
        //     ->get();

        $categories = Category::with('children')
        ->where(function($query){
            $query->whereNull('parent_id')
                ->orWhere('parent_id', 0);
        })
        ->orderBy('id', 'DESC')
        ->get();
    
        $data = [];
        foreach($categories as $category){
            $this->buildCategoryRows($category, $data);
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

    private function buildCategoryRows($category, &$data, $level = 0)
    {
        $data[] = [

            'title' => str_repeat(
                            '&nbsp;&nbsp;&nbsp;&nbsp;',
                            $level
                        ) .
                        ($level > 0 ? '↳ ' : '') .
                        '<input class="short_order listingshort_order" value="'.$category->short_order.'" data-cat_id="'.$category->id.'"><span class="wordlimit" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$category->title.'">'.$category->title.'</span>',



            'image' => '
                <div class="d-flex align-items-center gap-2">
                    <!-- Display Image -->
                    '.(
                        $category->display_img
                        ? '<img
                                src="'.asset('basedir/uploads/category/'.$category->display_img).'"
                                width="40"
                                height="40"
                                data-bs-toggle="tooltip" data-bs-placement="top" title="'.$category->display_img_alt.'"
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
                        $category->bc_img
                        ? '<img
                                src="'.asset('basedir/uploads/category/'.$category->bc_img).'"
                                width="40"
                                data-bs-placement="top" title="'.$category->bc_img_alt.'"
                                style="object-fit:cover;border-radius:5px;"
                            >'
                        : '<img
                                src="'.asset('basedir/webpanel/img/no-img.png').'"
                                width="40"
                                height="40"
                                style="object-fit:cover;border-radius:5px;"
                            >'
                    ).'
                </div>
                ',

            'created_at' => date(
                                'd M Y',
                                strtotime($category->created_at)
                            ),

            'status_tags' => collect(explode(',', $category->status_tags))
            ->map(function ($tag) {

                return match(trim($tag)) {
                    '1' => '<div class="mainbagessec"><span class="badge bg-primary me-1 statustagbages">Featured</span>',
                    '2' => '<span class="badge bg-success me-1 statustagbages">New Arrivals</span>',
                    '3' => '<span class="badge bg-warning me-1 statustagbages">Best Selling</span></div>',
                    default => ''
                };

            })->implode(''),

            'status' => '
            <div class="d-flex flex-column gap-1">
                '.(

                    $category->cat_status == 1

                    ? '<span class="badge bg-success statustagbages">
                            Active
                    </span>'

                    : '<span class="badge bg-danger statustagbages">
                            Inactive
                    </span>'

                ).'

                '.(

                    $category->header_status == 1

                    ? '<span class="badge bg-success statustagbages">
                            In Header Show
                    </span>'

                    : '<span class="badge bg-secondary statustagbages">
                           In Header Hide
                    </span>'
                ).'
            </div>
            ',

            'action' => '
                <div class="dropdown d-inline-block">
                    <button type="button"
                        class="drop-arrow-none btn btn-icon btn-outline-light btn-sm border-0"
                        data-bs-toggle="dropdown">
                        <i class="ti ti-dots-vertical fs-18 text-dark"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <a class="dropdown-item" href="'.url('lvadmin/category/edit/'.Crypt::encryptString($category->id)).'">
                                Edit
                            </a>
                        </li>
                        <li>
                            <a
                                class="dropdown-item text-danger deleteCategory"
                                href="javascript:void(0)"
                                data-id="'.$category->id.'"
                            >
                                Delete
                            </a>
                        </li>
                    </ul>
                </div>
                '
        ];

        if($category->children->count()){

            foreach($category->children as $child){

                $this->buildCategoryRows(
                    $child,
                    $data,
                    $level + 1
                );

            }

        }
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
            'slug' => 'required|unique:categories,slug,'.($id ?? ''),
            'short_order' => 'nullable|unique:categories,short_order,'.($id ?? ''),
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
            $category = Category::find($id);
            if(!$category)
            {
                return response()->json([
                    'status' => false,
                    'message' => 'Category Not Found'
                ]);
            }
        }else{
            $category = new Category();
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
                    'basedir/uploads/category/'.$request->e_display_img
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
                'basedir/uploads/category'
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
                    'basedir/uploads/category/'.$request->e_bc_img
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
                'basedir/uploads/category'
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

        $category->title = $request->title;
        $category->slug = Str::slug($request->slug);
        $category->parent_id = !empty($request->parent_id)
                                ? $request->parent_id
                                : 0;
        $category->display_img = $display_img;
        $category->display_img_alt = $request->display_img_alt;
        $category->bc_img = $bc_img;
        $category->bc_img_alt = $request->bc_img_alt;
        $category->cat_status = $request->cat_status;
        $category->status_tags = isset($request->status_tags)
                                    ? implode(',', $request->status_tags)
                                    : '';
        $category->short_order = $request->short_order;
        $category->header_status = $request->header_status;
        $category->short_content = $request->short_content;
        $category->long_content = $request->long_content;
        $category->meta_title = $request->meta_title;
        $category->meta_keyword = $request->meta_keyword;
        $category->meta_desc = $request->meta_desc;
        $category->head_codes = $request->head_codes;
        $category->body_codes = $request->body_codes;
        $category->redirect_url = $request->redirect_url;
        $category->redirect_type = $request->redirect_type;
        $category->save();

        /*
        |--------------------------------------------------------------------------
        | Updated Categories Dropdown
        |--------------------------------------------------------------------------
        */

        $categories = Category::with('children')
            ->where(function($query){
                $query->whereNull('parent_id')
                    ->orWhere('parent_id', 0);
            })
            ->get();

        $html = '<option value="">Select Parent Category</option>';
        foreach($categories as $categoryItem)
        {
            $html .= view(
                'admin.category.child-category',
                [
                    'category' => $categoryItem,
                    'level' => 0
                ]
            )->render();
        }

        return response()->json([
            'status' => true,
            'is_edit' => !empty($id) ? true : false,
            'message' => !empty($id)
                            ? 'Category Updated Successfully'
                            : 'Category Added Successfully',
            'category_dropdown' => $html

        ]);
    }

    public function deletecategory($id)
    {
        $category = Category::find($id);
        if(!$category)
        {
            return response()->json([
                'status' => false,
                'message' => 'Category Not Found'
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Check Child Categories
        |--------------------------------------------------------------------------
        */

        $childExists = Category::where(
            'parent_id',
            $category->id
        )->exists();
        if($childExists)
        {
            return response()->json([
                'status' => false,
                'message' => 'This category is used as a parent category. Please move or delete child categories first.'
            ]);
        }

        $productExists = ProductCategory::where(
            'category_id',
            $category->id
        )->exists();
        if($productExists)
        {
            return response()->json([
                'status' => false,
                'message' => 'This category is used as a parent category. Please move or delete product first.'
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Delete Display Image
        |--------------------------------------------------------------------------
        */

        if(!empty($category->display_img))
        {
            $displayPath = public_path(
                "basedir/uploads/category/".$category->display_img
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

        if(!empty($category->bc_img))
        {
            $bcPath = public_path(
                "basedir/uploads/category/".$category->bc_img
            );

            if(file_exists($bcPath))
            {
                unlink($bcPath);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Delete Category
        |--------------------------------------------------------------------------
        */

        $category->delete();

        return response()->json([
            'status' => true,
            'message' => 'Category Deleted Successfully'
        ]);
    }

    public function deleteImage(Request $request)
    {
        $category = Category::find($request->pid);
        if(!$category){
            return response()->json([
                'status' => false
            ]);
        }
        
        if($request->type == 'display_img'){
            if($category->display_img &&
                file_exists(public_path('basedir/uploads/category/'.$category->display_img))){
                unlink(public_path('basedir/uploads/category/'.$category->display_img));
            }
            $category->display_img = null;
        }

        if($request->type == 'bc_img'){
            if($category->bc_img &&
                file_exists(public_path('basedir/uploads/category/'.$category->bc_img))){
                unlink(public_path('basedir/uploads/category/'.$category->bc_img));
            }
            $category->bc_img = null;
        }

        $category->save();
        return response()->json([
            'status' => true
        ]);
    }

    public function updateShortOrder(Request $request)
    {
        $category = Category::find($request->id);
        if(!$category)
        {
            return response()->json([
                'status' => false,
                'message' => 'Category Not Found'
            ]);
        }
        /*
        |--------------------------------------------------------------------------
        | Check Duplicate Short Order
        |--------------------------------------------------------------------------
        */
        // $exists = Category::where(
        //                 'short_order',
        //                 $request->short_order
        //             )
        //             ->where(
        //                 'id',
        //                 '!=',
        //                 $request->id
        //             )
        //             ->exists();
        // if($exists)
        // {
        //     return response()->json([
        //         'status' => false,
        //         'message' => 'Short Order Already Exists'
        //     ]);
        // }
        /*
        |--------------------------------------------------------------------------
        | Update
        |--------------------------------------------------------------------------
        */
        $category->short_order = $request->short_order;
        $category->save();
        return response()->json([
            'status' => true,
            'message' => 'Updated Successfully'
        ]);
    }
}