<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Commoncodes;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Crypt;

class Commoncodescontroller extends Controller
{
    public function commoncodes()
    {
        try {
            $editdata = Commoncodes::first();
            return view('admin.common-codes', compact('editdata'));
        } catch (\Exception $e) {
            abort(404);
        }
    }

    public function submitForm(Request $request)
    {
        $editdata = Commoncodes::first();
        if(isset($editdata->id)){
            $id = $editdata->id;
        }else{
            $id="";
        }

        if(!empty($id))
        {
            $data = Commoncodes::find($id);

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
            $data = new Commoncodes();
        }

        /*
        |--------------------------------------------------------------------------
        | Save Data
        |--------------------------------------------------------------------------
        */

        $data->head_codes = $request->head_codes;
        $data->body_codes = $request->body_codes;
        $data->copyright = $request->copyright;
        $data->footer_tag_line = $request->footer_tag_line;

        $data->save();

        return response()->json([
            'status' => true,
            'is_edit' => !empty($id),
            'message' => !empty($id)
                ? 'Mail Setup Updated Successfully'
                : 'Mail Setup Added Successfully'
        ]);
    }
}