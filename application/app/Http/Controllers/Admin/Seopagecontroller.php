<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Seopage;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Crypt;

class Seopagecontroller extends Controller
{
    public function seopage()
    {
        return view('admin.seo-page');
    }

    public function editseopage($id)
    {
        try {
            $id = Crypt::decryptString($id);
            $editdata = Seopage::findOrFail($id);
            return view('admin.seo-page', compact('editdata'));
        } catch (\Exception $e) {
            abort(404);
        }
    }

    public function seoPagesData(Request $request)
    {
        $rows = Seopage::orderBy('id', 'DESC')->get();

        $data = [];

        foreach($rows as $row)
        {
            $data[] = [

                'title' => $row->title,

                'slug' => '
                    <span class="">
                        '.$row->slug.'
                    </span>
                ',

                'meta_title' => '
                    <span
                        data-bs-toggle="tooltip"
                        title="'.$row->meta_title.'"
                    >
                        '.Str::limit($row->meta_title, 30).'
                    </span>
                ',

                'created_at' => date(
                    'd M Y',
                    strtotime($row->created_at)
                ),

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
                                        .'/seo-page/edit/'.
                                        Crypt::encryptString($row->id)
                                    ).'"
                                >
                                    Edit
                                </a>
                            </li>

                            <li>
                                <a
                                    class="dropdown-item text-danger deleteSeoPage"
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
                'slug',
                'meta_title',
                'action'
            ])
            ->make(true);
    }
    
    public function submitForm(Request $request)
    {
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
            'slug' => 'required|unique:seopages,slug,'.($id ?? ''),
        ],[
            'title.required' => 'Page Name is required',
            'slug.required' => 'Slug is required',
            'slug.unique' => 'Slug already exists',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Edit Or Add
        |--------------------------------------------------------------------------
        */

        if(!empty($id))
        {
            $data = Seopage::find($id);

            if(!$data)
            {
                return response()->json([
                    'status' => false,
                    'message' => 'SEO Page Not Found'
                ]);
            }
        }
        else
        {
            $data = new Seopage();
        }

        /*
        |--------------------------------------------------------------------------
        | Save Data
        |--------------------------------------------------------------------------
        */

        $data->title = $request->title;
        $data->slug = Str::slug($request->slug);
        $data->meta_title = $request->meta_title;
        $data->meta_keyword = $request->meta_keyword;
        $data->meta_desc = $request->meta_desc;
        $data->head_code = $request->head_code;
        $data->body_code = $request->body_code;
        $data->save();

        /*
        |--------------------------------------------------------------------------
        | Response
        |--------------------------------------------------------------------------
        */

        return response()->json([
            'status' => true,
            'is_edit' => !empty($id),
            'message' => !empty($id)
                ? 'SEO Page Updated Successfully'
                : 'SEO Page Added Successfully'
        ]);
    }

    public function deleteseopage($id)
    {
        $data = Seopage::find($id);
        if(!$data)
        {
            return response()->json([
                'status' => false,
                'message' => 'Data Not Found'
            ]);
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
 
}