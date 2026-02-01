<?php

namespace App\Http\Controllers\Admin\Website;

use App\Http\Controllers\Controller;
use App\Models\Website\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TestimonialController extends Controller
{

    public function index() {
        $testimonials = Testimonial::all();
        return view('admin.website.testimonial.index',[
            'testimonials' => $testimonials,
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
    public function store(Request $request) {

        $request->validate([
            'customer_name' => 'nullable|string|max:255',
            'customer_organization' => 'nullable|string|max:255',
            'customer_designation' => 'nullable|string|max:255',
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $testimonial = new Testimonial();
        $testimonial->customer_name = $request->customer_name;
        $testimonial->customer_organization = $request->customer_organization;
        $testimonial->customer_designation = $request->customer_designation;
        $testimonial->title = $request->title;
        $testimonial->description = $request->description;
        if ($request->hasFile('image')) {
            $testimonial->image = $this->handleFileUpload($request->file('image'), 'testimonial-image');
        }


        $testimonial->save();
        return redirect()->route('testimonial')->with('success', 'Testimonial created successfully.');
    }

    public function toggleStatus($id)
    {
        $testimonial = Testimonial::findOrFail($id);
        $testimonial->status = !$testimonial->status;
        $testimonial->save();
        return redirect()->route('testimonial')->with('success', 'Testimonial status updated successfully.');
    }

    public function update(Request $request, $id)
    {

        $request->validate([
            'customer_name' => 'nullable|string|max:255',
            'customer_organization' => 'nullable|string|max:255',
            'customer_designation' => 'nullable|string|max:255',
            'title' => 'nullable|string|max:255',
           'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        $testimonial = Testimonial::findOrFail($id);
        $testimonial->customer_name = $request->customer_name;
        $testimonial->customer_organization = $request->customer_organization;
        $testimonial->customer_designation = $request->customer_designation;
        $testimonial->title = $request->title;
        $testimonial->description = $request->description;

        // Handle Image Upload
        if ($request->hasFile('image')) {
            $this->handleFileDelete($testimonial->image);
            $testimonial->image = $this->handleFileUpload($request->file('image'), 'testimonial-image');
        }
        $testimonial->save();
        return redirect()->route('testimonial')->with('success', 'Testimonial updated successfully.');
    }

    public function destroy($id)
    {
        $testimonial = Testimonial::findOrFail($id);
        $this->handleFileDelete($testimonial->image);
        $testimonial->delete();
        return redirect()->route('testimonial')->with('success', 'Testimonial deleted successfully.');
    }
}
