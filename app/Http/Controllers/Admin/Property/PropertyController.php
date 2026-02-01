<?php

namespace App\Http\Controllers\Admin\Property;

use App\Http\Controllers\Controller;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
class PropertyController extends Controller
{

    public function index() {
        $properties = Property::all();
        return view('admin.property.properties.index',[
            'properties' => $properties,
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
            'property_name' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpg,svg,jpeg,png,jpg,gif|max:2048',
            'logo' => 'nullable|image|mimes:jpg,svg,jpeg,png,jpg,gif|max:2048',
            'serial_no' => 'nullable|integer|min:1|max:1000',
        ]);

        $property = new Property();
        $property->property_name = $request->property_name;
         $slug = Str::slug($request->property_name);
        // Check if the slug exists and make it unique
        $originalSlug = $slug;
        $counter = 1;
        while (Property::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }
        $property->slug = $slug;
        $property->location = $request->location;
        $property->serial_no = $request->serial_no;

        if ($request->hasFile('image')) {
            $property->image = $this->handleFileUpload($request->file('image'), 'property/image');
        }
        if ($request->hasFile('logo')) {
            $property->logo = $this->handleFileUpload($request->file('logo'), 'property/logo');
        }


        $property->save();
        return redirect()->route('property.index')->with('success', 'Property created successfully.');
    }

    public function toggleStatus($id)
    {
        $property = Property::findOrFail($id);
        $property->status = !$property->status;
        $property->save();
        return redirect()->route('property.index')->with('success', 'Property status updated successfully.');
    }
    public function update(Request $request, $id)
    {

        $request->validate([
            'property_name' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpg,svg,jpeg,png,jpg,gif|max:2048',
            'logo' => 'nullable|image|mimes:jpg,svg,jpeg,png,jpg,gif|max:2048',
            'serial_no' => 'nullable|integer|min:1|max:1000',
        ]);

        $property = Property::findOrFail($id);
        $property->property_name = $request->property_name;
          $slug = Str::slug($request->property_name);
        $originalSlug = $slug;
        $counter = 1;
        while (Property::where('slug', $slug)->where('id', '!=', $property->id)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }
        $property->slug = $slug;
        $property->location = $request->location;
        $property->serial_no = $request->serial_no;

        // Handle Image Upload
        if ($request->hasFile('image')) {
            $this->handleFileDelete($property->image);
            $property->image = $this->handleFileUpload($request->file('image'), 'property/image');
        }
        if ($request->hasFile('logo')) {
            $this->handleFileDelete($property->logo);
            $property->logo = $this->handleFileUpload($request->file('logo'), 'property/logo');
        }
        $property->save();
        return redirect()->route('property.index')->with('success', 'Property updated successfully.');
    }

    public function destroy($id)
    {
        $property = Property::findOrFail($id);
        $this->handleFileDelete($property->logo);
        $this->handleFileDelete($property->image);
        $property->delete();
        return redirect()->route('property.index')->with('success', 'Property deleted successfully.');
    }
}
