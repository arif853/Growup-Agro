<?php

namespace App\Http\Controllers\Admin\Website;

use App\Http\Controllers\Controller;
use App\Models\Website\About;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AboutUsController extends Controller
{
    public function index() {
        $abouts = About::all();

        return view('admin.website.about-us.index',[
            'abouts' => $abouts,
        ]);
    }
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

    public function toggleStatus($id)
    {
        $about = About::findOrFail($id);
        $about->status = !$about->status;
        $about->save();
        return redirect()->route('about-us')->with('success', 'About status updated successfully.');
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'sub_title' => 'nullable|string|max:255',
            'quotes' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'year_of_experience' => 'nullable|integer',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        $about = About::findOrFail($id);
        $about->title = $request->title;
        $about->sub_title = $request->sub_title;
        $about->quotes = $request->quotes;
        $about->description = $request->description;
        $about->year_of_experience = $request->year_of_experience;
        // Handle Image Upload
        if ($request->hasFile('image')) {
            $this->handleFileDelete($about->image);
            $about->image = $this->handleFileUpload($request->file('image'), 'about-image');
        }
        $about->save();
        return redirect()->route('about-us')->with('success', 'About Us updated successfully.');
    }
}
