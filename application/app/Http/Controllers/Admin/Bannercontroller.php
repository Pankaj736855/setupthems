<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class Bannercontroller extends Controller
{
    private $uploadPath = 'basedir/uploads/banners';

    // Add page
    public function banner()
    {
        return view('admin.banners');
    }

    // Edit page
    public function editbanner($id)
    {
        $editdata = Banner::findOrFail($id);
        return view('admin.banners', compact('editdata'));
    }

    // Add / Update
    public function submitForm(Request $request)
    {
        $id = $request->e_id ? base64_decode($request->e_id) : null;
        $banner = $id ? Banner::findOrFail($id) : new Banner();

        $imageRule = ($id && !empty($banner->banner_img)) ? 'nullable' : 'required';

        $validator = Validator::make($request->all(), [
            'title'          => 'required|string|max:255',
            'sub_title'      => 'nullable|string|max:255',
            'link'           => 'nullable|string|max:500',
            'banner_img'     => $imageRule . '|image|mimes:jpg,jpeg,png,webp,gif|max:2048',
            'banner_img_alt' => 'nullable|string|max:255',
            'sort_order'     => 'nullable|integer|min:0',
            'status'         => 'required|in:1,2',
        ], [
            'title.required'      => 'Title is required.',
            'banner_img.required' => 'Banner image is required.',
            'banner_img.max'      => 'Image size must be less than 2MB.',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $banner->title          = $request->title;
        $banner->sub_title      = $request->sub_title;
        $banner->link           = $request->link;
        $banner->banner_img_alt = $request->banner_img_alt;
        $banner->sort_order     = $request->sort_order ?? 0;
        $banner->status         = $request->status;

        if ($request->hasFile('banner_img')) {
            $file = $request->file('banner_img');
            $name = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

            if (!File::exists(public_path($this->uploadPath))) {
                File::makeDirectory(public_path($this->uploadPath), 0755, true);
            }
            $file->move(public_path($this->uploadPath), $name);

            // purani image delete
            if ($id && !empty($banner->banner_img)) {
                $old = public_path($this->uploadPath . '/' . $banner->banner_img);
                if (File::exists($old)) {
                    File::delete($old);
                }
            }
            $banner->banner_img = $name;
        }

        $banner->save();

        return response()->json([
            'status'  => true,
            'is_edit' => $id ? true : false,
            'message' => $id ? 'Banner updated successfully' : 'Banner added successfully',
        ]);
    }

    // DataTable
    public function bannersData()
    {
        $data = Banner::orderBy('sort_order', 'asc')->orderBy('id', 'desc');

        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('image', function ($row) {
                if (!empty($row->banner_img)) {
                    $src = url($this->uploadPath . '/' . $row->banner_img);
                    return '<img src="' . $src . '" style="height:45px;width:40px;object-fit:cover;" class="rounded" alt="' . e($row->banner_img_alt) . '">';
                }
                return '-';
            })
            ->editColumn('created_at', function ($row) {
                return $row->created_at ? $row->created_at->format('d M Y') : '';
            })
            ->addColumn('status', function ($row) {
                return $row->status == 1
                    ? '<span class="badge bg-success">Publish</span>'
                    : '<span class="badge bg-danger">Unpublish</span>';
            })
            ->addColumn('action', function ($row) {
                $editUrl = url(config('constants.admin_prefix') . '/banners/edit/' . $row->id);
                return '
                    <a href="' . $editUrl . '" class="btn btn-sm btn-primary"><i class="ti ti-edit"></i></a>
                    <a href="javascript:void(0);" class="btn btn-sm btn-danger deletebanner" data-id="' . $row->id . '"><i class="ti ti-trash"></i></a>
                ';
            })
            ->rawColumns(['image', 'status', 'action'])
            ->make(true);
    }

    // Delete row
    public function deletebanner($id)
    {
        $banner = Banner::findOrFail($id);

        if (!empty($banner->banner_img)) {
            $path = public_path($this->uploadPath . '/' . $banner->banner_img);
            if (File::exists($path)) {
                File::delete($path);
            }
        }
        $banner->delete();

        return response()->json([
            'status'  => true,
            'message' => 'Banner deleted successfully',
        ]);
    }

    // Delete only image (edit mode)
    public function deleteImage(Request $request)
    {
        $banner = Banner::findOrFail($request->pid);

        if (!empty($banner->banner_img)) {
            $path = public_path($this->uploadPath . '/' . $banner->banner_img);
            if (File::exists($path)) {
                File::delete($path);
            }
            $banner->banner_img = null;
            $banner->save();
        }

        return response()->json(['status' => true]);
    }
}