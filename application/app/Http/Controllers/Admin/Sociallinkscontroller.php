<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Sociallinks;
use App\Models\Companysettings;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Crypt;

class Sociallinkscontroller extends Controller
{
    public function sociallinks()
    {
        try {
            $editdata = Sociallinks::first();
            return view('admin.social-links', compact('editdata'));
        } catch (\Exception $e) {
            abort(404);
        }
    }

    public function submitForm(Request $request)
    {
        $editdata = Sociallinks::first();
        if(isset($editdata->id)){
            $id = $editdata->id;
        }else{
            $id="";
        }

        if(!empty($id))
        {
            $data = Sociallinks::find($id);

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
            $data = new Sociallinks();
        }

        /*
        |--------------------------------------------------------------------------
        | Save Data
        |--------------------------------------------------------------------------
        */

        $data->facebook = $request->facebook;
        $data->instagram = $request->instagram;
        $data->twitter = $request->twitter;
        $data->youtube = $request->youtube;
        $data->linkedin = $request->linkedin;
        $data->pinterest = $request->pinterest;
        $data->whatsapp = $request->whatsapp;

        $data->save();

        return response()->json([
            'status' => true,
            'is_edit' => !empty($id),
            'message' => !empty($id)
                ? 'Social Links Updated Successfully'
                : 'Social Links Added Successfully'
        ]);
    }
}