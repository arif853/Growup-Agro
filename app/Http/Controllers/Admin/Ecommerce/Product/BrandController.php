<?php

namespace App\Http\Controllers\Admin\Ecommerce\Product;

use App\Http\Controllers\Controller;
use App\Models\Ecommerce\Product\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BrandController extends Controller
{
    public function index()
    {
        $brands = Brand::all();
        return view('admin.ecommerce.product.brand.index', [
            'brands' => $brands,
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
        // dd($request->all());
        $request->validate([
            'brand_name' => 'nullable|string|max:255|unique:brands,brand_name',
            'brand_id' => 'nullable|string|unique:brands,brand_id',
            'image' => 'nullable|image|mimes:jpg,jpeg,png',
            'status' => 'nullable|boolean',
        ]);
        $slug = Str::slug($request->brand_name);
        $data = [
            'brand_name' => $request->brand_name,
            'brand_id' => $request->brand_id,
            'status' => $request->status,
            'slug' => $slug
        ];
        if ($request->hasFile('image')) {
            $data['image']  = $this->handleFileUpload($request->file('image'), 'growup/product/brand/images');
        }


        Brand::create($data);

        return redirect()->back()->with('success', 'Brand created successfully!');
    }
    public function update(Request $request, string $id)
    {
        $request->validate([
            'brand_name' => 'nullable|string|max:255|unique:brands,brand_name,' . $id,
            'brand_id' => 'nullable|string|unique:brands,brand_id,' . $id,
            'image' => 'nullable|image|mimes:jpg,jpeg,png',
            'status' => 'nullable|boolean',
        ]);


        $brand = Brand::findOrFail($id);
        $slug = Str::slug($request->brand_name);
        $data = [
            'brand_name' => $request->brand_name,
            'brand_id' => $request->brand_id,
            'status' => $request->status,
            'slug' => $slug
        ];
        if ($request->hasFile('image')) {
            $this->handleFileDelete($brand->image); // delete old image
            $data['image'] = $this->handleFileUpload($request->file('image'), 'growup/product/brand/images');
        }
        $brand->update($data);

        return redirect()->back()->with('success', 'Brand updated successfully!');
    }
    public function toggleStatus($id)
    {
        $brand = Brand::findOrFail($id);
        $brand->status = !$brand->status;
        $brand->save();
        return redirect()->back()->with('success', 'Brand status updated successfully!');
    }
    public function destroy($id)
{
    $brand = Brand::findOrFail($id);

    // Check if the brand has any products
    if ($brand->products()->exists()) {
        return redirect()->back()->with('error', 'Brand cannot be deleted because it is associated with existing products.');
    }

    // Proceed with file deletion and brand removal
    $this->handleFileDelete($brand->image);
    $brand->delete();

    return redirect()->back()->with('success', 'Brand deleted successfully!');
}

}
