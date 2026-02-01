<?php

namespace App\Http\Controllers\Admin\Property;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\PropertyPackage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PropertyPackageController extends Controller
{
    public function orderProperty() {
        return view('admin.property.order-property');
    }
    public function index() {
        $packages = PropertyPackage::with('property')->get();
        $allProperty =Property::all();
        $properties =Property::with('package')
        ->where('status', true)
        ->get();
        return view('admin.property.package.index',[
            'packages' => $packages,
            'allProperty' => $allProperty,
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
    public function store(Request $request)
    {
        $request->validate([
            'package_name' => 'nullable|string|max:255',
            'property_id' => 'nullable|exists:properties,id',
            'serial_no' => 'nullable|integer|min:1|max:1000',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $package = new PropertyPackage();
        $package->package_name = $request->package_name;
        $slug = Str::slug($request->package_name);
        // Check if the slug exists and make it unique
        $originalSlug = $slug;
        $counter = 1;
        while (PropertyPackage::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }
        $package->slug = $slug;
        $package->description = $request->description;
        $package->serial_no = $request->serial_no;
        $package->property_id = $request->property_id;
        // Handle image upload
        if ($request->hasFile('image')) {
            $package->image = $this->handleFileUpload($request->file('image'), 'property/packages');
        }
        $package->save();
        return redirect()->route('property-info.index')->with('success', 'PropertyPackage created successfully.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'package_name' => 'nullable|string|max:255',
            'property_id' => 'nullable|exists:properties,id',
            'serial_no' => 'nullable|integer|min:1|max:1000',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        // Find the property by ID
        $package = PropertyPackage::findOrFail($id);
        $package->package_name = $request->package_name;
        $slug = Str::slug($request->package_name);
        $originalSlug = $slug;
        $counter = 1;
        while (PropertyPackage::where('slug', $slug)->where('id', '!=', $package->id)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }
        $package->slug = $slug;
        $package->serial_no = $request->serial_no;
        $package->description = $request->description;
        $package->property_id = $request->property_id;
        if ($request->hasFile('image')) {
            $this->handleFileDelete($package->image);
            $package->image = $this->handleFileUpload($request->file('image'), 'property/packages');
        }

        // Save the updated property
        $package->save();

        return redirect()->route('property-info.index')->with('success', 'PropertyPackage updated successfully.');
    }

    public function toggleStatus($id)
    {
        $package = PropertyPackage::findOrFail($id);
        $package->status = !$package->status;
        $package->save();
        return redirect()->route('property-info.index')->with('success', 'PropertyPackage status updated successfully.');
    }

    public function destroy($id)
    {
        $package = PropertyPackage::findOrFail($id);
        $this->handleFileDelete($package->image);
        $package->delete();
        return redirect()->route('property-info.index')->with('success', 'PropertyPackage deleted successfully.');
    }
}
