<?php

namespace App\Http\Controllers\Admin\Website;

use App\Http\Controllers\Controller;
use App\Models\Gallery\Album;
use App\Models\Gallery\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
class GalleryController extends Controller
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
      public function index()
    {
        $galleries = Gallery::all();
        $albums = Album::where('status', true)->get();

        return view('admin.website.photo-gallery.gallery.index', [
            'galleries' => $galleries,
            'albums' => $albums,
        ]);
    }
    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'album_id' => 'required|exists:albums,id',
            'gallery_image' => 'nullable|image|mimes:jpg,jpeg,png',
            'status' => 'nullable|boolean',
        ]);
        $slug = Str::slug($request->gallery_name);
        $data = [
            'album_id' => $request->album_id,
            'status' => $request->status,
        ];
        if ($request->hasFile('gallery_image')) {
            $data['gallery_image']  = $this->handleFileUpload($request->file('gallery_image'), 'gallery/gallery_images');
        }


        Gallery::create($data);

        return redirect()->back()->with('success', 'Gallery created successfully!');
    }
    public function update(Request $request, string $id)
    {
        $request->validate([
            'album_id' => 'nullable|exists:albums,id',
            'gallery_image' => 'nullable|image|mimes:jpg,jpeg,png',
            'status' => 'nullable|boolean',
        ]);


        $gallery = Gallery::findOrFail($id);
        $data = [
            'album_id' => $request->album_id,
            'status' => $request->status,
        ];
        if ($request->hasFile('gallery_image')) {
            $this->handleFileDelete($gallery->gallery_image); // delete old gallery_image
            $data['gallery_image'] = $this->handleFileUpload($request->file('gallery_image'), 'gallery/gallery_images');
        }
        $gallery->update($data);

        return redirect()->back()->with('success', 'Gallery updated successfully!');
    }
    public function toggleStatus($id)
    {
        $gallery = Gallery::findOrFail($id);
        $gallery->status = !$gallery->status;
        $gallery->save();
        return redirect()->back()->with('success', 'Gallery status updated successfully!');
    }
   public function destroy($id)
{
    $gallery = Gallery::findOrFail($id);

    // Proceed with deletion
    $this->handleFileDelete($gallery->gallery_image);
    $gallery->delete();
    return redirect()->back()->with('success', 'Gallery deleted successfully!');
}
}
