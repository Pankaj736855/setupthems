<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SeoFilesController extends Controller
{
    public function index()
    {
        $allowedFiles = [
            'robots.txt',
            'llms.txt',
            'ads.txt',
            'security.txt',
            'humans.txt'
        ];

        return view(
            'admin.seo-files.index',
            compact('allowedFiles')
        );
    }

    public function upload(Request $request)
    {
        $request->validate([
            'seo_file' => 'required|file|mimes:txt|max:500'
        ]);

        $allowedFiles = [
            'robots.txt',
            'llms.txt',
            'ads.txt',
            'security.txt',
            'humans.txt'
        ];

        $file = $request->file('seo_file');

        $name = strtolower(
            $file->getClientOriginalName()
        );

        if(!in_array($name,$allowedFiles))
        {
            return response()->json([
                'status' => false,
                'message' => 'Invalid file name.'
            ],422);
        }

        $file->move(
            public_path(),
            $name
        );

        return response()->json([
            'status' => true,
            'message' => $name.' uploaded successfully.'
        ]);
    }

    public function delete(Request $request)
    {
        $allowedFiles = [
            'robots.txt',
            'llms.txt',
            'ads.txt',
            'security.txt',
            'humans.txt'
        ];

        if(
            !in_array(
                $request->file_name,
                $allowedFiles
            )
        )
        {
            return response()->json([
                'status'=>false,
                'message'=>'Invalid File.'
            ],422);
        }

        $path = public_path(
            $request->file_name
        );

        if(file_exists($path))
        {
            unlink($path);

            return response()->json([
                'status'=>true,
                'message'=>'File deleted successfully.'
            ]);
        }

        return response()->json([
            'status'=>false,
            'message'=>'File not found.'
        ],422);
    }
}