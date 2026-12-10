<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Companysettings;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Crypt;

class Companysettingscontroller extends Controller
{
    public function companysettings()
    {
        try {
            $editdata = Companysettings::first();
            return view('admin.company-settings', compact('editdata'));
        } catch (\Exception $e) {
            abort(404);
        }
    }

    public function submitForm(Request $request)
    {
        $editdata = Companysettings::first();
        if(isset($editdata->id)){
            $id = $editdata->id;
        }else{
            $id="";
        }

        /*
        |--------------------------------------------------------------------------
        | Validation
        |--------------------------------------------------------------------------
        */
        $request->validate([
            'company_name' => 'required',
            'display_img' => 'nullable|image|mimes:jpg,webp,jpeg,png,gif|max:800',
            'bc_img' => 'nullable|image|mimes:jpg,jpeg,webp,png,gif|max:800',

        ],[
            'company_name.required' => 'Company name is required',
            'display_img.max' => 'Display image max size 800KB',
            'bc_img.max' => 'Banner image max size 800KB',
        ]);

        if(!empty($id))
        {
            $data = Companysettings::find($id);

            if(!$data)
            {
                return response()->json([
                    'status' => false,
                    'message' => 'Data Not Found'
                ]);
            }
        }
        else
        {
            $data = new Companysettings();
        }

        /*
        |--------------------------------------------------------------------------
        | Logo Upload
        |--------------------------------------------------------------------------
        */

        $display_img = $request->e_display_img;

        if($request->hasFile('display_img'))
        {
            if(!empty($request->e_display_img))
            {
                $oldPath = public_path(
                    'basedir/uploads/companysettings/' .
                    $request->e_display_img
                );

                if(file_exists($oldPath))
                {
                    unlink($oldPath);
                }
            }

            $file = $request->file('display_img');

            $display_img = time().'_logo.'.
                            $file->getClientOriginalExtension();

            $uploadPath = public_path(
                'basedir/uploads/companysettings'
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
        | Favicon Upload
        |--------------------------------------------------------------------------
        */

        $bc_img = $request->e_bc_img;

        if($request->hasFile('bc_img'))
        {
            if(!empty($request->e_bc_img))
            {
                $oldPath = public_path(
                    'basedir/uploads/companysettings/' .
                    $request->e_bc_img
                );

                if(file_exists($oldPath))
                {
                    unlink($oldPath);
                }
            }

            $file = $request->file('bc_img');

            $bc_img = time().'_favicon.'.
                        $file->getClientOriginalExtension();

            $uploadPath = public_path(
                'basedir/uploads/companysettings'
            );

            if(!file_exists($uploadPath))
            {
                mkdir($uploadPath,0777,true);
            }

            $file->move(
                $uploadPath,
                $bc_img
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Save Data
        |--------------------------------------------------------------------------
        */

        $data->company_name = $request->company_name;
        $data->mobiles = $request->mobiles;
        $data->whatsapp_nb = $request->whatsapp_nb;
        $data->emails = $request->emails;

        $data->address_1 = $request->address_1;
        $data->address_1_iframe = $request->address_1_iframe;
        $data->address_1_map_link = $request->address_1_map_link;
        $data->address_1_time = $request->address_1_time;

        $data->address_2 = $request->address_2;
        $data->address_2_iframe = $request->address_2_iframe;
        $data->address_2_map_link = $request->address_2_map_link;
        $data->address_2_time = $request->address_2_time;

        $data->address_3 = $request->address_3;
        $data->address_3_iframe = $request->address_3_iframe;
        $data->address_3_map_link = $request->address_3_map_link;
        $data->address_3_time = $request->address_3_time;

        $data->display_img = $display_img;
        $data->display_img_alt = $request->display_img_alt;

        $data->bc_img = $bc_img;
        $data->bc_img_alt = $request->bc_img_alt;

        $data->save();

        return response()->json([
            'status' => true,
            'is_edit' => !empty($id),
            'message' => !empty($id)
                ? 'Company Settings Updated Successfully'
                : 'Company Settings Added Successfully'
        ]);
    }

    public function deleteImage(Request $request)
    {
        $data = Companysettings::find($request->pid);
        if(!$data){
            return response()->json([
                'status' => false
            ]);
        }
        
        if($request->type == 'display_img'){
            if($data->display_img &&
                file_exists(public_path('basedir/uploads/companysettings/'.$data->display_img))){
                unlink(public_path('basedir/uploads/companysettings/'.$data->display_img));
            }
            $data->display_img = null;
        }

        if($request->type == 'bc_img'){
            if($data->bc_img &&
                file_exists(public_path('basedir/uploads/companysettings/'.$data->bc_img))){
                unlink(public_path('basedir/uploads/companysettings/'.$data->bc_img));
            }
            $data->bc_img = null;
        }

        $data->save();
        return response()->json([
            'status' => true
        ]);
    }
}