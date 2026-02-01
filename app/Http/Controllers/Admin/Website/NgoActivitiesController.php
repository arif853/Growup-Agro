<?php

namespace App\Http\Controllers\Admin\Website;

use App\Http\Controllers\Controller;
use App\Models\Website\Ngo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class NgoActivitiesController extends Controller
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

    public function index() {
        $ngos = Ngo::all();

        return view('admin.website.ngo-activities.index',[
            'ngos' => $ngos,
        ]);
    }
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'tags' => 'nullable|string|max:255',
            'title' => 'nullable|string|max:255',
            'date' => 'nullable|date',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $ngo = new Ngo();
        $ngo->title = $request->title;
        $slug = Str::slug($request->title);
        // Check if the slug exists and make it unique
        $originalSlug = $slug;
        $counter = 1;
        while (Ngo::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }
        $ngo->slug = $slug;
        $ngo->location = $request->location;
        $ngo->tags = $request->tags;
        $ngo->description = $request->description;
        $ngo->date = $request->date;
        // Handle image upload
        if ($request->hasFile('image')) {
            $ngo->image = $this->handleFileUpload($request->file('image'), 'ngo/images');
        }
        $ngo->save();
        return redirect()->route('ngo.index')->with('success', 'Ngo created successfully.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'date' => 'nullable|date',
            'location' => 'nullable|string|max:255',
            'tags' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        // Find the ngo by ID
        $ngo = Ngo::findOrFail($id);
        $ngo->title = $request->title;
        $slug = Str::slug($request->title);
        $originalSlug = $slug;
        $counter = 1;
        while (Ngo::where('slug', $slug)->where('id', '!=', $ngo->id)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }
        $ngo->slug = $slug;
        $ngo->date = $request->date;
        $ngo->description = $request->description;
        $ngo->location = $request->location;
        $ngo->tags = $request->tags;
        if ($request->hasFile('image')) {
            $this->handleFileDelete($ngo->image);
            $ngo->image = $this->handleFileUpload($request->file('image'), 'ngo/images');
        }

        // Save the updated ngo
        $ngo->save();

        return redirect()->route('ngo.index')->with('success', 'Ngo updated successfully.');
    }

    public function toggleStatus($id)
    {
        $ngo = Ngo::findOrFail($id);
        $ngo->status = !$ngo->status;
        $ngo->save();
        return redirect()->route('ngo.index')->with('success', 'Ngo status updated successfully.');
    }

    public function destroy($id)
    {
        $ngo = Ngo::findOrFail($id);
        $this->handleFileDelete($ngo->image);
        $ngo->delete();
        return redirect()->route('ngo.index')->with('success', 'Ngo deleted successfully.');
    }
}
