<?php

namespace App\Http\Controllers\Admin\Website;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Website\PlasticAlbum;
use Illuminate\Support\Facades\Storage;
use App\Models\Plastic\PlasticPlasticAlbum;
use Illuminate\Support\Str;

class PlasticAlbumController extends Controller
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
        $albums = PlasticAlbum::all();
        return view('admin.website.plastic-gallery.album.index', [
            'albums' => $albums,
        ]);
    }
    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'album_name' => 'nullable|string|max:255',
            'album_image' => 'nullable|image|mimes:jpg,jpeg,png',
            'status' => 'nullable|boolean',
        ]);
        $slug = Str::slug($request->album_name);
        $data = [
            'album_name' => $request->album_name,
            'status' => $request->status,
            'slug' => $slug
        ];
        if ($request->hasFile('album_image')) {
            $data['album_image']  = $this->handleFileUpload($request->file('album_image'), 'gallery/album_images');
        }


        PlasticAlbum::create($data);

        return redirect()->back()->with('success', 'PlasticAlbum created successfully!');
    }
    public function update(Request $request, string $id)
    {
        $request->validate([
            'album_name' => 'nullable|string|max:255',
            'album_image' => 'nullable|image|mimes:jpg,jpeg,png',
            'status' => 'nullable|boolean',
        ]);


        $album = PlasticAlbum::findOrFail($id);
        $slug = Str::slug($request->album_name);
        $data = [
            'album_name' => $request->album_name,
            'status' => $request->status,
            'slug' => $slug
        ];
        if ($request->hasFile('album_image')) {
            $this->handleFileDelete($album->album_image); // delete old album_image
            $data['album_image'] = $this->handleFileUpload($request->file('album_image'), 'gallery/album_images');
        }
        $album->update($data);

        return redirect()->back()->with('success', 'PlasticAlbum updated successfully!');
    }
    public function toggleStatus($id)
    {
        $album = PlasticAlbum::findOrFail($id);
        $album->status = !$album->status;
        $album->save();
        return redirect()->back()->with('success', 'PlasticAlbum status updated successfully!');
    }
    public function destroy($id)
    {
        $album = PlasticAlbum::findOrFail($id);

        // Optional: also check if used as main album (if applicable)
        if ($album->gallery()->exists()) {
            return redirect()->back()->with('danger', 'Cannot delete: This PlasticAlbum is associated with existing products.');
        }
        // Proceed with deletion
        $this->handleFileDelete($album->album_image);
        $album->delete();
        return redirect()->back()->with('success', 'PlasticAlbum deleted successfully!');
    }
}
