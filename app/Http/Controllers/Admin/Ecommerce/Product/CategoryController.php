<?php

namespace App\Http\Controllers\Admin\Ecommerce\Product;

use App\Http\Controllers\Controller;
use App\Models\Ecommerce\Product\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CategoryController extends Controller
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
        $categories = Category::withCount('children')->get();
        $allCategories = Category::where('status', true)->whereNull('category_id')->get();
        return view('admin.ecommerce.product.category.index', [
            'allCategories' => $allCategories,
            'categories' => $categories,
        ]);
    }
    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'category_name' => 'nullable|string|max:255|unique:categories,category_name',
            'product_category_id' => 'nullable|string|unique:categories,product_category_id',
            'category_id' => 'nullable|exists:categories,id',
            'icon' => 'nullable|image|mimes:jpg,jpeg,png',
            'status' => 'nullable|boolean',
        ]);
        $slug = Str::slug($request->category_name);
        $data = [
            'category_name' => $request->category_name,
            'product_category_id' => $request->product_category_id,
            'status' => $request->status,
            'category_id' => $request->category_id,
            'slug' => $slug
        ];
        if ($request->hasFile('icon')) {
            $data['icon']  = $this->handleFileUpload($request->file('icon'), 'growup/product/category/icons');
        }


        Category::create($data);

        return redirect()->back()->with('success', 'Category created successfully!');
    }
    public function update(Request $request, string $id)
    {
        $request->validate([
            'category_name' => 'nullable|string|max:255|unique:categories,category_name,' . $id,
            'product_category_id' => 'nullable|string|unique:categories,product_category_id,' . $id,
            'category_id' => 'nullable|exists:categories,id',
            'icon' => 'nullable|image|mimes:jpg,jpeg,png',
            'status' => 'nullable|boolean',
        ]);


        $category = Category::findOrFail($id);
        $slug = Str::slug($request->category_name);
        $data = [
            'category_name' => $request->category_name,
            'product_category_id' => $request->product_category_id,
            'category_id' => $request->category_id,
            'status' => $request->status,
            'slug' => $slug
        ];
        if ($request->hasFile('icon')) {
            $this->handleFileDelete($category->icon); // delete old icon
            $data['icon'] = $this->handleFileUpload($request->file('icon'), 'growup/product/category/icons');
        }
        $category->update($data);

        return redirect()->back()->with('success', 'Category updated successfully!');
    }
    public function toggleStatus($id)
    {
        $category = Category::findOrFail($id);
        $category->status = !$category->status;
        $category->save();
        return redirect()->back()->with('success', 'Category status updated successfully!');
    }
   public function destroy($id)
{
    $category = Category::findOrFail($id);

    // Check if category has child categories
    if ($category->children()->exists()) {
        return redirect()->back()->with('danger', 'Cannot delete: This category has child categories.');
    }

    // Check if category is used as sub_category in products
    if ($category->subCategoryProducts()->exists()) {
        return redirect()->back()->with('danger', 'Cannot delete: This category is assigned as sub-category in existing products.');
    }

    // Optional: also check if used as main category (if applicable)
    if ($category->products()->exists()) {
        return redirect()->back()->with('danger', 'Cannot delete: This category is associated with existing products.');
    }
    // Proceed with deletion
    $this->handleFileDelete($category->icon);
    $category->delete();

    return redirect()->back()->with('success', 'Category deleted successfully!');
}

}
