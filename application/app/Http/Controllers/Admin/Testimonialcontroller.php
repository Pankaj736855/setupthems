<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Testimonial;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Crypt;

class Testimonialcontroller extends Controller
{
    public function testimonial()
    {
        return view('admin.testimonial');
    }

    public function edittestimonial($id)
    {
        try {
            $id = Crypt::decryptString($id);
            $editdata = Testimonial::findOrFail($id);
            return view('admin.testimonial', compact('editdata'));
        } catch (\Exception $e) {
            abort(404);
        }
    }

    public function testimonialsData(Request $request)
    {
        $testimonials = Testimonial::orderBy(
            'id',
            'DESC'
        )->get();

        $data = [];

        foreach($testimonials as $row)
        {
            $data[] = [

                'title' => '
                    <div class="d-flex align-items-center gap-2">

                        <input
                            class="short_order listingshort_order"
                            value="'.$row->short_order.'"
                            data-item_id="'.$row->id.'"
                        >

                        <span>
                            '.$row->title.'
                        </span>

                    </div>
                ',

                'image' => '

                    '.(

                        $row->display_img

                        ? '<img
                                src="'.asset('basedir/uploads/testimonials/'.$row->display_img).'"
                                width="50"
                                height="50"
                                style="
                                    object-fit:cover;
                                    border-radius:50%;
                                "
                            >'

                        : '<img
                                src="'.asset('basedir/webpanel/img/no-img.png').'"
                                width="50"
                                height="50"
                                style="
                                    object-fit:cover;
                                    border-radius:50%;
                                "
                            >'

                    ).'

                ',

                'rating' => '
                    <span class="badge bg-warning text-dark">
                        '.$row->rating.' ★
                    </span>
                ',

                'created_at' => date(
                    'd M Y',
                    strtotime($row->created_at)
                ),

                'status' =>

                    $row->status == 1

                    ? '<span class="badge bg-success">
                            Active
                        </span>'

                    : '<span class="badge bg-danger">
                            Inactive
                        </span>',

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
                                        config('constants.admin_prefix')
                                        .'/testimonial/edit/'.
                                        Crypt::encryptString($row->id)
                                    ).'"
                                >
                                    Edit
                                </a>

                            </li>

                            <li>

                                <a
                                    class="dropdown-item text-danger deleteTestimonial"
                                    href="javascript:void(0)"
                                    data-id="'.$row->id.'"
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
                'rating',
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
            'display_img' => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:800',
        ],[
            'title.required' => 'Name is required',
        ]);

        if(!empty($id))
        {
            $data = Testimonial::find($id);

            if(!$data)
            {
                return response()->json([
                    'status' => false,
                    'message' => 'Testimonial Not Found'
                ]);
            }
        }
        else
        {
            $data = new Testimonial();
        }

        /*
        |--------------------------------------------------------------------------
        | Image Upload
        |--------------------------------------------------------------------------
        */

        $display_img = $request->e_display_img;

        if($request->hasFile('display_img'))
        {
            if(!empty($request->e_display_img))
            {
                $oldPath = public_path(
                    'basedir/uploads/testimonials/' .
                    $request->e_display_img
                );

                if(file_exists($oldPath))
                {
                    unlink($oldPath);
                }
            }

            $file = $request->file('display_img');

            $display_img = time().'_'.$file->getClientOriginalName();

            $uploadPath = public_path(
                'basedir/uploads/testimonials'
            );

            if(!file_exists($uploadPath))
            {
                mkdir($uploadPath,0777,true);
            }

            $file->move(
                $uploadPath,
                $display_img
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Save Data
        |--------------------------------------------------------------------------
        */

        $data->title = $request->title;
        $data->designation = $request->designation;
        $data->display_img = $display_img;
        $data->display_img_alt = $request->display_img_alt;
        $data->rating = $request->rating;
        $data->review = $request->review;
        $data->status = $request->status;
        $data->save();

        return response()->json([
            'status' => true,
            'is_edit' => !empty($id),
            'message' => !empty($id)
                ? 'Testimonial Updated Successfully'
                : 'Testimonial Added Successfully'
        ]);
    }

    public function deletetestimonial($id)
    {
        $data = Testimonial::find($id);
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
                "basedir/uploads/testimonials/".$data->display_img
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
                "basedir/uploads/testimonials/".$data->bc_img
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
        $data = Testimonial::find($request->pid);
        if(!$data){
            return response()->json([
                'status' => false
            ]);
        }
        
        if($request->type == 'display_img'){
            if($data->display_img &&
                file_exists(public_path('basedir/uploads/testimonials/'.$data->display_img))){
                unlink(public_path('basedir/uploads/testimonials/'.$data->display_img));
            }
            $data->display_img = null;
        }

        if($request->type == 'bc_img'){
            if($data->bc_img &&
                file_exists(public_path('basedir/uploads/testimonials/'.$data->bc_img))){
                unlink(public_path('basedir/uploads/testimonials/'.$data->bc_img));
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
        $data = Testimonial::find($request->id);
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
        $exists = Testimonial::where(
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