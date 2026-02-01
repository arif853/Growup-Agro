<?php

namespace App\Http\Controllers\Admin\Website;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Website\AllCoverImage;
use Illuminate\Support\Facades\Storage;

class AllCoverImageController extends Controller
{
    private function handleFileUpload($file, $path)
    {
        $fileName = uniqid() . '.' . $file->getClientOriginalExtension();
        return $file->storeAs('uploads/' . $path, $fileName, 'public');
    }

    private function handleFileDelete($filePath)
    {
        if ($filePath && Storage::exists('public/' . $filePath)) {
            Storage::delete('public/' . $filePath);
        }
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = AllCoverImage::query();

            return datatables()->of($data)
                ->addIndexColumn()
                ->addColumn('name', function ($row) {
                    return \Illuminate\Support\Str::title(str_replace('_', ' ', $row->name));
                })
                ->addColumn('cover_image', function ($row) {
                    $url = asset('storage/' . $row->cover_image);
                   return '<img src="' . $url . '" width="100%" height="90px" class="border border-1 border-black rounded" style="object-fit: cover;">';
                })
               ->addColumn('status', function ($row) {
                    $statusClass = $row->status == 1 ? 'badge-success' : 'badge-danger';
                    $statusText = $row->status == 1 ? 'Active' : 'Inactive';

                    return '
                        <div class="text-center">
                            <a href="javascript:void(0)" class="badge ' . $statusClass . ' toggle-status" data-id="' . $row->id . '">' . $statusText . '</a>
                        </div>
                    ';
                })
               ->addColumn('action', function ($row) {

                    return '
                       <div class="text-center">
                            <a href="javascript:void(0)" class="btn btn-info btn-sm btn-edit" data-id="' . $row->id . '" title="Edit">
                                <i class="bx bxs-edit"></i>
                            </a>
                       </div>
                    ';
                })
                ->rawColumns(['cover_image','status','action'])
                ->make(true);
        }

        return view('admin.website.all-cover-image.index');
    }


    public function edit($id)
    {
        $allCoverImage = AllCoverImage::findOrFail($id);
        return view('admin.website.all-cover-image.edit-modal', compact('allCoverImage'));
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'cover_image' => 'nullable|image|max:2048', // 2MB max
        ]);

        $coverImage = AllCoverImage::findOrFail($id);

        if ($request->hasFile('cover_image')) {
            if ($coverImage->cover_image) {
                $this->handleFileDelete($coverImage->cover_image);
            }

            $uploadedPath = $this->handleFileUpload($request->file('cover_image'), 'cover_images');
            $coverImage->cover_image = $uploadedPath;
        }

        $coverImage->save();

        return response()->json([
            'success' => true,
            'message' => 'Cover image updated successfully!',
        ]);
    }


    public function toggleStatus($id)
    {
        $coverImage = AllCoverImage::findOrFail($id);

        $coverImage->status = $coverImage->status == 1 ? 0 : 1;
        $coverImage->save();

        return response()->json([
            'success' => true,
            'status' => $coverImage->status,
            'message' => 'Status changed successfully!',
        ]);
    }



}
