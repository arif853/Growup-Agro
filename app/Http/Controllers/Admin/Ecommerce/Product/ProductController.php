<?php

namespace App\Http\Controllers\Admin\Ecommerce\Product;

use App\Http\Controllers\Controller;
use App\Models\Ecommerce\Product\Brand;
use App\Models\Ecommerce\Product\Category;
use App\Models\Ecommerce\Product\Product;
use App\Models\Ecommerce\Product\ProductMedia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        $brands = Brand::where('status', true)->get();
        $categories = Category::where('status', true)->whereNull('category_id')->get();
        return view('admin.ecommerce.product.product.index', [
            'categories' => $categories ?? null,
            'brands' => $brands,
            'products' => $products
        ]);
    }
    public function create()
    {
        $brands = Brand::where('status', true)->get();
        $categories = Category::where('status', true)
            ->whereNull('category_id') // parent categories
            ->whereHas('children')     // only those with subcategories
            ->get();
        return view('admin.ecommerce.product.product.create', [

            'brands' => $brands,
            'categories' => $categories

        ]);
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_name' => 'required|string|max:255',
            'product_code' => 'nullable|string|unique:products,product_code',
            'brand_id' => 'nullable|exists:brands,id',
            'category_id' => 'nullable|exists:categories,id',
            'sub_category_id' => 'nullable|exists:categories,id',
            'sku' => 'nullable|string|max:255',
            'status' => 'nullable|in:1,0',
            'purchase_price' => 'nullable|numeric',
            'selling_price' => 'nullable|numeric',
            'min_quantity' => 'nullable|numeric',
            'max_quantity' => 'nullable|numeric',
            'stock_quantity' => 'nullable|numeric',
            'unit' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'meta_description' => 'nullable|string',
            'tags' => 'nullable|string|max:255',
            'video_url' => 'nullable|string',
            'image.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
        ]);

        if (!empty($validated['product_name'])) {
            $baseSlug = Str::slug($validated['product_name']);
            $slug = $baseSlug;
            $counter = 1;

            // Loop to ensure uniqueness
            while (Product::where('slug', $slug)->exists()) {
                $slug = $baseSlug . '-' . $counter++;
            }
            $validated['slug'] = $slug;
        }
        // Save the product first
        $product = Product::create($validated);
        // Save images to product_media table
        if ($request->hasFile('image')) {
            foreach ($request->file('image') as $img) {
                $product->images()->create([
                    'image' => uploadFile($img, 'growup/product/images'),
                ]);
            }
        }

        return redirect()->route('ecommerce.product.index')->with('success', 'Product created successfully.');
    }
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $brands = Brand::where('status', true)->get();
        $categories = Category::where('status', true)
            ->whereNull('category_id') // parent categories
            ->whereHas('children')     // only those with subcategories
            ->get();
        return view('admin.ecommerce.product.product.edit', [

            'product' => $product,
            'brands' => $brands,
            'categories' => $categories

        ]);
    }

    public function update(Request $request, $id)
    {

        // Find the product or fail
        $product = Product::findOrFail($id);

        // Validate request data
        $validated = $request->validate([
            'product_name' => 'nullable|string|max:255',
            'product_code' => 'nullable|string',
            'brand_id' => 'nullable|exists:brands,id',
            'category_id' => 'nullable|exists:categories,id',
            'sub_category_id' => 'nullable|exists:categories,id',
            'sku' => 'nullable|string|max:255',
            'status' => 'nullable|in:1,0',
            'purchase_price' => 'nullable|numeric',
            'selling_price' => 'nullable|numeric',
            'min_quantity' => 'nullable|numeric',
            'max_quantity' => 'nullable|numeric',
            'stock_quantity' => 'nullable|numeric',
            'unit' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'meta_description' => 'nullable|string',
            'tags' => 'nullable|string|max:255',
            'video_url' => 'nullable|string',
            'image' => 'nullable|array',
            'image.*' => 'image|mimes:jpeg,png,jpg,webp|max:10240',
            'delete_images' => 'nullable|array',
            'delete_images.*' => 'exists:product_media,id',
        ]);

        // Generate slug only if product_name is present
        if (!empty($validated['product_name'])) {
            $baseSlug = Str::slug($validated['product_name']);
            $slug = $baseSlug;
            $counter = 1;

            // Loop to ensure uniqueness
            while (Product::where('slug', $slug)->exists()) {
                $slug = $baseSlug . '-' . $counter++;
            }
            $validated['slug'] = $slug;
        }
        // Update product
        $product->update($validated);
        // Handle new image uploads
        if ($request->hasFile('image')) {
            foreach ($request->file('image') as $image) {
                $imagePath = uploadFile($image, 'growup/product/images'); // Custom helper
                $product->images()->create([
                    'image' => $imagePath,
                ]);
            }
        }
        return redirect()->route('ecommerce.product.index')
            ->with('success', 'Product updated successfully.');
    }

    public function deleteImage($id)
    {
        $image = ProductMedia::find($id);

        if (!$image) {
            return response()->json(['success' => false, 'message' => 'Image not found.'], 404);
        }

        if ($image->image && Storage::disk('public')->exists($image->image)) {
            Storage::disk('public')->delete($image->image);
        }

        $image->delete();

        return response()->json(['success' => true, 'message' => 'Image deleted successfully.']);
    }

    public function toggleStatus($id)
    {
        $product = Product::findOrFail($id);
        $product->status = !$product->status;
        $product->save();
        return redirect()->back()->with('success', 'Product status updated successfully!');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->back()->with('success', 'Project deleted successfully!');
    }


    public function getSubcategories($id)
    {
        $subcategories = Category::where('category_id', $id)->get(['id', 'category_name']);
        return response()->json($subcategories);
    }
}
