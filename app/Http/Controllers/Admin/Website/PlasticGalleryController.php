<?php

namespace App\Http\Controllers\Admin\Website;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Website\PlasticAlbum;
use App\Models\Website\PlasticGallery;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PlasticGalleryController extends Controller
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
        $galleries = PlasticGallery::all();
        $albums = PlasticAlbum::where('status', true)->get();
        return view('admin.website.plastic-gallery.gallery.index', [
            'galleries' => $galleries,
            'albums' => $albums,
        ]);
    }
    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'plastic_album_id' => 'required|exists:plastic_albums,id',
            'gallery_image' => 'nullable|image|mimes:jpg,jpeg,png',
            'status' => 'nullable|boolean',
        ]);
        $slug = Str::slug($request->gallery_name);
        $data = [
            'plastic_album_id' => $request->plastic_album_id,
            'status' => $request->status,
        ];
        if ($request->hasFile('gallery_image')) {
            $data['gallery_image']  = $this->handleFileUpload($request->file('gallery_image'), 'gallery/gallery_images');
        }


        PlasticGallery::create($data);

        return redirect()->back()->with('success', 'PlasticGallery created successfully!');
    }
    public function update(Request $request, string $id)
    {
        $request->validate([
            'plastic_album_id' => 'nullable|exists:plastic_albums,id',
            'gallery_image' => 'nullable|image|mimes:jpg,jpeg,png',
            'status' => 'nullable|boolean',
        ]);


        $gallery = PlasticGallery::findOrFail($id);
        $data = [
            'plastic_album_id' => $request->plastic_album_id,
            'status' => $request->status,
        ];
        if ($request->hasFile('gallery_image')) {
            $this->handleFileDelete($gallery->gallery_image); // delete old gallery_image
            $data['gallery_image'] = $this->handleFileUpload($request->file('gallery_image'), 'gallery/gallery_images');
        }
        $gallery->update($data);

        return redirect()->back()->with('success', 'PlasticGallery updated successfully!');
    }
    public function toggleStatus($id)
    {
        $gallery = PlasticGallery::findOrFail($id);
        $gallery->status = !$gallery->status;
        $gallery->save();
        return redirect()->back()->with('success', 'PlasticGallery status updated successfully!');
    }
    public function destroy($id)
    {
        $gallery = PlasticGallery::findOrFail($id);

        // Proceed with deletion
        $this->handleFileDelete($gallery->gallery_image);
        $gallery->delete();
        return redirect()->back()->with('success', 'PlasticGallery deleted successfully!');
    }
}
