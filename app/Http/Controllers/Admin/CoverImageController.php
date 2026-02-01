<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CoverImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CoverImageController extends Controller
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
   public function update(Request $request, $id = null)
{
    // If $id exists and a record is found, use it; otherwise create a new instance
    $coverImage = CoverImage::find($id) ?? new CoverImage();

    // Validation
    $request->validate([
        'plastic_cover' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'ngo_cover' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    // Handle file uploads
    if ($request->hasFile('plastic_cover')) {
        // Delete previous file if updating
        if ($coverImage->exists) {
            $this->handleFileDelete($coverImage->plastic_cover);
        }

        $coverImage->plastic_cover = $this->handleFileUpload($request->file('plastic_cover'), 'cover-image');
    }
    if ($request->hasFile('ngo_cover')) {
        // Delete previous file if updating
        if ($coverImage->exists) {
            $this->handleFileDelete($coverImage->ngo_cover);
        }

        $coverImage->ngo_cover = $this->handleFileUpload($request->file('ngo_cover'), 'cover-image');
    }

    $coverImage->save();

    return redirect()->back()->with('success', 'Cover Image saved successfully.');
}
}
