<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Emailsettings;
use App\Models\Commoncodes;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Crypt;

class Emailsettingscontroller extends Controller
{
    public function emailsettings()
    {
        try {
            $editdata = Emailsettings::first();
            return view('admin.email-settings', compact('editdata'));
        } catch (\Exception $e) {
            abort(404);
        }
    }

    public function submitForm(Request $request)
    {
        $editdata = Emailsettings::first();
        if(isset($editdata->id)){
            $id = $editdata->id;
        }else{
            $id="";
        }

        if(!empty($id))
        {
            $data = Emailsettings::find($id);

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
            $data = new Emailsettings();
        }

        /*
        |--------------------------------------------------------------------------
        | Save Data
        |--------------------------------------------------------------------------
        */

        $data->to_mail = $request->to_mail;
        $data->password = $request->password;
        $data->setup_mail = $request->setup_mail;
        $data->fromname = $request->fromname;
        $data->cc_mail = $request->cc_mail;
        $data->bcc_mail = $request->bcc_mail;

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