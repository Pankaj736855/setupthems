<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LinkBrochure;
use App\Models\LinkCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class Linkbrochurecontroller extends Controller
{
    private $uploadPath = 'basedir/uploads/brochures';

    /* ---------------- Pages ---------------- */

    public function linkbrochure()
    {
        return view('admin.links-brochure');
    }

    public function editlinkbrochure($id)
    {
        $editdata = LinkBrochure::findOrFail($id);
        return view('admin.links-brochure', compact('editdata'));
    }

    /* ---------------- Categories ---------------- */

    public function categoriesList()
    {
        return response()->json(
            LinkCategory::orderBy('title')->get(['id', 'title'])
        );
    }

    public function categorySubmit(Request $request)
    {
        $id = $request->id ?: null;

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:150|unique:link_categories,title,' . ($id ?: 'NULL') . ',id',
        ], [
            'title.required' => 'Category title is required.',
            'title.unique' => 'This category already exists.',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $cat = $id ? LinkCategory::findOrFail($id) : new LinkCategory();
        $cat->title = $request->title;
        $cat->save();

        return response()->json([
            'status' => true,
            'message' => $id ? 'Category updated successfully' : 'Category added successfully',
            'id' => $cat->id,
        ]);
    }

    public function deleteCategory($id)
    {
        if (LinkBrochure::where('category_id', $id)->exists()) {
            return response()->json([
                'status' => false,
                'message' => 'This category has links/brochures. Delete them first.',
            ]);
        }

        LinkCategory::where('id', $id)->delete();

        return response()->json([
            'status' => true,
            'message' => 'Category deleted successfully',
        ]);
    }

    /* ---------------- Links / Brochure ---------------- */

    public function submitForm(Request $request)
    {
        $id = $request->e_id ? base64_decode($request->e_id) : null;
        $row = $id ? LinkBrochure::findOrFail($id) : new LinkBrochure();

        $validator = Validator::make($request->all(), [
            'title' => 'nullable|string|max:255',
            'category_id' => 'required|exists:link_categories,id',
            'link' => 'nullable|url|max:500',
            'brochure' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png,webp|max:10240',
        ], [
            'category_id.required' => 'Please select a category.',
            'category_id.exists' => 'Selected category is not valid.',
            'link.url' => 'Please enter a valid link (starting with https://).',
            'brochure.max' => 'Brochure size must be less than 10MB.',
            'brochure.mimes' => 'Brochure must be PDF, DOC, DOCX, JPG, PNG or WEBP.',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Link ya Brochure, kam se kam ek zaroori
        if (empty($request->link) && !$request->hasFile('brochure') && empty($row->brochure)) {
            return response()->json([
                'errors' => ['link' => ['Please enter a link or upload a brochure.']],
            ], 422);
        }

        $row->title = $request->title;
        $row->category_id = $request->category_id;
        $row->link = $request->link;

        if ($request->hasFile('brochure')) {
            $file = $request->file('brochure');
            $name = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

            if (!File::exists(public_path($this->uploadPath))) {
                File::makeDirectory(public_path($this->uploadPath), 0755, true);
            }
            $file->move(public_path($this->uploadPath), $name);

            // purani file delete
            if ($id && !empty($row->brochure)) {
                $old = public_path($this->uploadPath . '/' . $row->brochure);
                if (File::exists($old)) {
                    File::delete($old);
                }
            }
            $row->brochure = $name;
        }

        $row->save();

        return response()->json([
            'status' => true,
            'is_edit' => $id ? true : false,
            'message' => $id ? 'Updated successfully' : 'Added successfully',
        ]);
    }
    public function linkbrochureData()
    {
        $data = LinkBrochure::leftJoin('link_categories', 'link_categories.id', '=', 'link_brochures.category_id')
            ->select('link_brochures.*', 'link_categories.title as category_title')
            ->orderBy('link_brochures.id', 'desc');

        return DataTables::of($data)
            ->addIndexColumn()
            ->editColumn('link', function ($row) {
                if (empty($row->link)) {
                    return '<span class="badge bg-light text-dark border">No Link</span>';
                }
                $url = e($row->link);
                $vid = $this->youtubeId($row->link);
                if ($vid) {
                    return '<a href="' . $url . '" target="_blank">
                                <img src="https://img.youtube.com/vi/' . $vid . '/mqdefault.jpg"
                                     style="width:120px;height:68px;object-fit:cover;" class="rounded" alt="Video">
                            </a>';
                }
                return '<a href="' . $url . '" target="_blank">Open link</a>';
            })
            ->editColumn('brochure', function ($row) {
                if (empty($row->brochure)) {
                    return '<span class="badge bg-light text-dark border">No Brochure</span>';
                }
                $url = url($this->uploadPath . '/' . $row->brochure);
                return '<a href="' . $url . '" target="_blank" class="btn btn-sm btn-outline-primary"><i class="ti ti-file-text"></i> View</a>';
            })
            ->addColumn('action', function ($row) {
                $editUrl = url(config('constants.admin_prefix') . '/links-brochure/edit/' . $row->id);
                return '
                    <a href="' . $editUrl . '" class="btn btn-sm btn-secondary"><i class="ti ti-edit"></i></a>
                    <a href="javascript:void(0);" class="btn btn-sm btn-danger deletelink" data-id="' . $row->id . '"><i class="ti ti-trash"></i></a>
                ';
            })
            ->rawColumns(['link', 'brochure', 'action'])
            ->make(true);
    }
    public function deletelinkbrochure($id)
    {
        $row = LinkBrochure::findOrFail($id);

        if (!empty($row->brochure)) {
            $path = public_path($this->uploadPath . '/' . $row->brochure);
            if (File::exists($path)) {
                File::delete($path);
            }
        }
        $row->delete();

        return response()->json([
            'status' => true,
            'message' => 'Deleted successfully',
        ]);
    }

    // Sirf brochure file delete (edit mode)
    public function deleteFile(Request $request)
    {
        $row = LinkBrochure::findOrFail($request->pid);

        if (!empty($row->brochure)) {
            $path = public_path($this->uploadPath . '/' . $row->brochure);
            if (File::exists($path)) {
                File::delete($path);
            }
            $row->brochure = null;
            $row->save();
        }

        return response()->json(['status' => true]);
    }

    /* ---------------- Helper ---------------- */

    private function youtubeId($url)
    {
        if (preg_match('~(?:youtu\.be/|youtube\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/))([A-Za-z0-9_-]{11})~', $url, $m)) {
            return $m[1];
        }
        return null;
    }
}