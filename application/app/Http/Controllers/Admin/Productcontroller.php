<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductCategory;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Crypt;
use App\Exports\ProductExport;
use App\Imports\ProductImport;
use Maatwebsite\Excel\Facades\Excel;

class Productcontroller extends Controller
{
    public function exportProducts()
    {
        return Excel::download(
            new ProductExport,
            'products.xlsx'
        );
    }

    public function importProducts(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv'
        ],[
            'file.required' => 'Please select an Excel file.',
            'file.mimes' => 'Only Excel (.xlsx, .xls) or CSV (.csv) files are allowed.',
        ]);

        try {

            Excel::import(
                new ProductImport(),
                $request->file('file')
            );

            return redirect()->back()->with(
                'success',
                'Products Imported Successfully.'
            );

        } catch (\Throwable $e) {

            return redirect()->back()->with(
                'error',
                'Invalid or corrupted Excel file. Please use the exported sample file and ensure required fields like Title and Slug are filled.'
            );
        }
    }

    public function product()
    {
        $categories = Category::get();
        return view('admin.product', compact('categories'));
    }

    public function productspage()
    {
        return view('admin.products');
    }

    public function editproduct($id)
    {
        try {
            $categories = Category::get();
            $id = Crypt::decryptString($id);
            $editdata = Product::findOrFail($id);
            $selectedCategories = ProductCategory::where('product_id', $editdata->id)
            ->pluck('category_id')
            ->toArray();
            return view('admin.product', compact('editdata','categories','selectedCategories'));
        } catch (\Exception $e) {
            abort(404);
        }
    }

    public function productsData(Request $request)
    {
        $products = Product::with([
                'productImages',
                'categories'
            ])
            ->orderBy('id', 'DESC')
            ->get();

        $data = [];

        foreach($products as $product)
        {
            $data[] = [

                'title' => '
                    <div class="d-flex align-items-center gap-2">

                        <input
                            class="short_order listingshort_order"
                            value="'.$product->short_order.'"
                            data-item_id="'.$product->id.'"
                        >

                        <span
                            class="wordlimit"
                            data-bs-toggle="tooltip"
                            data-bs-placement="top"
                            title="'.$product->title.'"
                        >
                            '.$product->title.'
                        </span>

                    </div>
                ',

                /*
                |--------------------------------------------------------------------------
                | Categories
                |--------------------------------------------------------------------------
                */

                'categories' => $product->categories->count()

                    ? $product->categories->map(function($cat){

                        return '
                            <p class="mb-1 product-cat-assigned">
                                '.$cat->title.'
                            </p>
                        ';

                    })->implode('')

                    : '<span class="text-ccc">
                            Uncategorized
                    </span>',

                /*
                |--------------------------------------------------------------------------
                | Images
                |--------------------------------------------------------------------------
                */

                'image' => '
                    <div class="d-flex align-items-center gap-1 flex-wrap">

                        <!-- Display Image -->

                        '.(

                            $product->display_img

                            ? '<img
                                    src="'.asset('basedir/uploads/products/'.$product->display_img).'"
                                    width="40"
                                    height="40"
                                    data-bs-toggle="tooltip"
                                    data-bs-placement="top"
                                    title="'.$product->display_img_alt.'"
                                    style="object-fit:cover;border-radius:5px;border: 1px solid #ddd;"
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

                            $product->bc_img

                            ? '<img
                                    src="'.asset('basedir/uploads/products/'.$product->bc_img).'"
                                    width="40"
                                    data-bs-toggle="tooltip"
                                    data-bs-placement="top"
                                    title="'.$product->bc_img_alt.'"
                                    style="object-fit:cover;border-radius:5px;border: 1px solid #ddd;"
                                >'

                            : '<img
                                    src="'.asset('basedir/webpanel/img/no-img.png').'"
                                    width="40"
                                    height="40"
                                    style="object-fit:cover;border-radius:5px;"
                                >'

                        ).'

                        <!-- Multiple Images -->

                        '.(

                            $product->productImages->count()

                            ? $product->productImages->take(4)->map(function($img){

                                return '
                                    <img
                                        src="'.asset('basedir/uploads/products/'.$img->image).'"
                                        width="30"
                                        height="30"
                                        style="
                                            object-fit:cover;
                                            border-radius:5px;
                                            border:1px solid #ddd;
                                        "
                                    >
                                ';

                            })->implode('')

                            : ''

                        ).'

                    </div>
                ',

                /*
                |--------------------------------------------------------------------------
                | Created Date
                |--------------------------------------------------------------------------
                */

                'created_at' => date(
                    'd M Y',
                    strtotime($product->created_at)
                ),

                /*
                |--------------------------------------------------------------------------
                | Status Tags
                |--------------------------------------------------------------------------
                */

                'status_tags' => collect(
                    explode(',', $product->status_tags)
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
                | Status
                |--------------------------------------------------------------------------
                */

                'status' => '

                    <div class="d-flex flex-column gap-1">

                        '.(

                            $product->cat_status == 1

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
                                        config('constants.admin_prefix').'/product/edit/'.
                                        Crypt::encryptString($product->id)
                                    ).'"
                                >
                                    Edit
                                </a>

                            </li>

                            <li>

                                <a
                                    class="dropdown-item text-danger deleteProduct"
                                    href="javascript:void(0)"
                                    data-id="'.$product->id.'"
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
                'categories',
                'image',
                'status_tags',
                'status',
                'action'
            ])

            ->make(true);
    }

    public function submitForm(Request $request)
    {
        $id = !empty($request->e_id)
                ? base64_decode($request->e_id)
                : '';

        $request->validate([
            'title' => 'required',
            'slug' => 'required|unique:products,slug,'.($id ?? ''),
            'short_order' => 'nullable|unique:products,short_order,'.($id ?? ''),
            'display_img' => 'nullable|image|mimes:jpg,webp,jpeg,png,gif|max:800',
            'bc_img' => 'nullable|image|mimes:jpg,jpeg,webp,png,gif|max:800',
            'product_images.*' => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:1000',
        ],[
            'title.required' => 'Title is required',
            'slug.required' => 'Slug is required',
            'slug.unique' => 'Slug already exists',
            'short_order.unique' => 'Short Order already exists',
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
            $product = Product::find($id);
            if(!$product)
            {
                return response()->json([
                    'status' => false,
                    'message' => 'Product Not Found'
                ]);
            }
        }else{

            $product = new Product();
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
                    'basedir/uploads/products/'.$request->e_display_img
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
                'basedir/uploads/products'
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
                    'basedir/uploads/products/'.$request->e_bc_img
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
                'basedir/uploads/products'
            );

            if(!file_exists($uploadPath))
            {
                mkdir($uploadPath, 0777, true);
            }

            $file->move($uploadPath, $bc_img);
        }

        /*
        |--------------------------------------------------------------------------
        | Save Product
        |--------------------------------------------------------------------------
        */

        $product->title = $request->title;
        $product->slug = Str::slug($request->slug);
        $product->display_img = $display_img;
        $product->packing_size = $request->packing_size;
        $product->type_case_lot = $request->type_case_lot;
        $product->display_img_alt = $request->display_img_alt;
        $product->bc_img = $bc_img;
        $product->bc_img_alt = $request->bc_img_alt;
        $product->cat_status = $request->cat_status;
        $product->status_tags = isset($request->status_tags)
                                    ? implode(',', $request->status_tags)
                                    : '';
        $product->short_order = $request->short_order;
        $product->short_content = $request->short_content;
        $product->long_content = $request->long_content;
        $product->meta_title = $request->meta_title;
        $product->meta_keyword = $request->meta_keyword;
        $product->meta_desc = $request->meta_desc;
        $product->head_codes = $request->head_codes;
        $product->body_codes = $request->body_codes;
        $product->redirect_url = $request->redirect_url;
        $product->redirect_type = $request->redirect_type;
        $product->save();

        /*
        |--------------------------------------------------------------------------
        | Save Product Categories
        |--------------------------------------------------------------------------
        */

        // Delete Old Categories (Edit Case)
        ProductCategory::where(
            'product_id',
            $product->id
        )->delete();

        // Insert New
        if(!empty($request->parent_id))
        {
            foreach($request->parent_id as $category_id)
            {
                // Skip Empty Value
                if(empty($category_id))
                {
                    continue;
                }
                ProductCategory::create([
                    'product_id' => $product->id,
                    'category_id' => $category_id
                ]);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Multiple Images Upload + Order Manage
        |--------------------------------------------------------------------------
        */

        $newUploadedImages = [];

        if($request->hasFile('product_images'))
        {
            $uploadPath = public_path(
                'basedir/uploads/products'
            );

            if(!file_exists($uploadPath))
            {
                mkdir($uploadPath, 0777, true);
            }

            foreach($request->file('product_images') as $key => $image)
            {
                $imageName = time().'_'.$key.'.'.
                            $image->getClientOriginalExtension();

                $image->move(
                    $uploadPath,
                    $imageName
                );

                // Save temp array
                $newUploadedImages[] = $imageName;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Update Image Orders
        |--------------------------------------------------------------------------
        */

        if(!empty($request->image_orders))
        {
            $orders = json_decode(
                $request->image_orders,
                true
            );

            $newImageIndex = 0;

            foreach($orders as $key => $order)
            {
                /*
                |--------------------------------------------------------------------------
                | OLD IMAGE ORDER UPDATE
                |--------------------------------------------------------------------------
                */

                if($order['type'] == 'old')
                {
                    ProductImage::where(
                        'id',
                        $order['id']
                    )->update([
                        'short_order' => $key
                    ]);
                }

                /*
                |--------------------------------------------------------------------------
                | NEW IMAGE SAVE WITH ORDER
                |--------------------------------------------------------------------------
                */

                if($order['type'] == 'new')
                {
                    if(isset($newUploadedImages[$newImageIndex]))
                    {
                        ProductImage::create([

                            'product_id' => $product->id,

                            'image' => $newUploadedImages[$newImageIndex],

                            'short_order' => $key

                        ]);

                        $newImageIndex++;
                    }
                }
            }
        }
        else{

            /*
            |--------------------------------------------------------------------------
            | SIMPLE ADD CASE
            |--------------------------------------------------------------------------
            */

            foreach($newUploadedImages as $key => $imageName)
            {
                ProductImage::create([

                    'product_id' => $product->id,

                    'image' => $imageName,

                    'short_order' => $key

                ]);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Update Image Orders
        |--------------------------------------------------------------------------
        */

        if(!empty($request->image_orders))
        {
            $orders = json_decode(
                $request->image_orders,
                true
            );

            $newImageIndex = 0;

            foreach($orders as $key => $order)
            {
                // OLD IMAGE
                if($order['type'] == 'old')
                {
                    ProductImage::where(
                        'id',
                        $order['id']
                    )->update([
                        'short_order' => $key
                    ]);
                }
            }
        }

        return response()->json([
            'status' => true,
            'is_edit' => !empty($id) ? true : false,
            'message' => !empty($id)
                            ? 'Product Updated Successfully'
                            : 'Product Added Successfully'

        ]);
    }

    public function deleteProductImage($id)
    {
        $image = ProductImage::find($id);
        if(!$image)
        {
            return response()->json([
                'status' => false,
                'message' => 'Image Not Found'
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Delete Image From Folder
        |--------------------------------------------------------------------------
        */

        $imagePath = public_path(
            'basedir/uploads/products/'.$image->image
        );

        if(file_exists($imagePath))
        {
            unlink($imagePath);
        }

        /*
        |--------------------------------------------------------------------------
        | Delete Record
        |--------------------------------------------------------------------------
        */

        $image->delete();
        return response()->json([
            'status' => true,
            'message' => 'Image Deleted Successfully'

        ]);
    }

    public function deleteproduct($id)
    {
        $product = Product::find($id);
        if(!$product)
        {
            return response()->json([
                'status' => false,
                'message' => 'Product Not Found'

            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Delete Display Image
        |--------------------------------------------------------------------------
        */

        if(!empty($product->display_img))
        {
            $displayPath = public_path(
                "basedir/uploads/products/".$product->display_img
            );

            if(file_exists($displayPath))
            {
                unlink($displayPath);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Delete Banner Image
        |--------------------------------------------------------------------------
        */

        if(!empty($product->bc_img))
        {
            $bcPath = public_path(
                "basedir/uploads/products/".$product->bc_img
            );

            if(file_exists($bcPath))
            {
                unlink($bcPath);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Delete Multiple Images
        |--------------------------------------------------------------------------
        */

        $ProductImages = ProductImage::where(
            'product_id',
            $product->id
        )->get();

        foreach($ProductImages as $productimage)
        {
            if(!empty($productimage->image))
            {
                $productimgPath = public_path(
                    "basedir/uploads/products/".$productimage->image
                );

                if(file_exists($productimgPath))
                {
                    unlink($productimgPath);
                }
            }

            // Delete Image Record
            $productimage->delete();
        }

        /*
        |--------------------------------------------------------------------------
        | Delete Product Categories
        |--------------------------------------------------------------------------
        */

        ProductCategory::where(
            'product_id',
            $product->id
        )->delete();

        /*
        |--------------------------------------------------------------------------
        | Delete Product
        |--------------------------------------------------------------------------
        */

        $product->delete();

        return response()->json([

            'status' => true,

            'message' => 'Product Deleted Successfully'

        ]);
    }

    public function updateShortOrder(Request $request)
    {
        $product = Product::find($request->id);
        if(!$product)
        {
            return response()->json([
                'status' => false,
                'message' => 'Product Not Found'
            ]);
        }
        /*
        |--------------------------------------------------------------------------
        | Check Duplicate Short Order
        |--------------------------------------------------------------------------
        */
        $exists = Product::where(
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
        $product->short_order = $request->short_order;
        $product->save();
        return response()->json([
            'status' => true,
            'message' => 'Updated Successfully'
        ]);
    }

    public function deleteImage(Request $request)
    {
        $product = Product::find($request->pid);
        if(!$product){
            return response()->json([
                'status' => false
            ]);
        }
        
        if($request->type == 'display_img'){
            if($product->display_img &&
                file_exists(public_path('basedir/uploads/products/'.$product->display_img))){
                unlink(public_path('basedir/uploads/products/'.$product->display_img));
            }
            $product->display_img = null;
        }

        if($request->type == 'bc_img'){
            if($product->bc_img &&
                file_exists(public_path('basedir/uploads/products/'.$product->bc_img))){
                unlink(public_path('basedir/uploads/products/'.$product->bc_img));
            }
            $product->bc_img = null;
        }

        $product->save();
        return response()->json([
            'status' => true
        ]);
    }
}