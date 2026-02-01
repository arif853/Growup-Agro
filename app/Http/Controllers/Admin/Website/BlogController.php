<?php

namespace App\Http\Controllers\Admin\Website;

use App\Http\Controllers\Controller;
use App\Models\Website\Blog;
use App\Models\Website\BlogCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BlogController extends Controller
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
        $allBlog = Blog::with('blogCategory')->get();
        $blogCategory =BlogCategory::all();
        $blogCategories =BlogCategory::with('blog')
        ->where('status', true)
        ->get();
        return view('admin.website.blog.index',[
            'allBlog' => $allBlog,
            'blogCategory' => $blogCategory,
            'blogCategories' => $blogCategories,

        ]);
    }
    public function storeCategory(Request $request) {

        $request->validate([
            'name' => 'required|string|max:255|unique:blog_categories,name',
        ]);

        $category = new BlogCategory();
        $category->name = $request->name;
        $category->save();
        return redirect()->route('blog.index')->with('success', 'Blog Category created successfully.');
    }
    public function updateCategory(Request $request, $id) {

        $request->validate([
            'name' => 'required|string|max:255|unique:blog_categories,name',
        ]);
        $category = BlogCategory::findOrFail($id);
        $category->name = $request->name;
        $category->save();
        return redirect()->route('blog.index')->with('success', 'Blog Category updated successfully.');
    }
    public function toggleCategoryStatus($id)
    {
        $category = BlogCategory::findOrFail($id);
        $category->status = !$category->status;
        $category->save();
        return redirect()->route('blog.index')->with('success', 'Blog Category status updated successfully.');
    }

    public function destroyCategory($id)
    {
        $category = BlogCategory::findOrFail($id);
        if ($category->blog()->exists()) {
            return redirect()->route('blog.index')->with('danger', 'Cannot delete category as it is associated with blog.');
        }
        $category->delete();
        return redirect()->route('blog.index')->with('success', 'Blog Category deleted successfully.');
    }
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'blog_category_id' => 'nullable|exists:blog_categories,id',
            'date' => 'nullable|date',
            'author' => 'nullable|string|max:255',
            'blog_url' => 'nullable|string|max:255',
            'tags' => 'nullable|string',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $blog = new Blog();
        $blog->title = $request->title;
        $slug = Str::slug($request->title);
        // Check if the slug exists and make it unique
        $originalSlug = $slug;
        $counter = 1;
        while (Blog::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }
        $blog->slug = $slug;
        $blog->description = $request->description;
        $blog->date = $request->date;
        $blog->blog_url = $request->blog_url;
        $blog->author = $request->author;
        $blog->tags = $request->tags;
        $blog->blog_category_id = $request->blog_category_id;
        // Handle image upload
        if ($request->hasFile('image')) {
            $blog->image = $this->handleFileUpload($request->file('image'), 'blog/images');
        }
        $blog->save();
        return redirect()->route('blog.index')->with('success', 'Blog created successfully.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'blog_category_id' => 'nullable|exists:blog_categories,id',
            'date' => 'nullable|date',
            'blog_url' => 'nullable|string|max:255',
            'author' => 'nullable|string|max:255',
            'tags' => 'nullable|string',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        // Find the blog by ID
        $blog = Blog::findOrFail($id);
        $blog->title = $request->title;
        $slug = Str::slug($request->title);
        $originalSlug = $slug;
        $counter = 1;
        while (Blog::where('slug', $slug)->where('id', '!=', $blog->id)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }
        $blog->slug = $slug;
        $blog->date = $request->date;
        $blog->author = $request->author;
        $blog->blog_url = $request->blog_url;
        $blog->description = $request->description;

        $blog->tags = $request->tags;
        $blog->blog_category_id = $request->blog_category_id;
        if ($request->hasFile('image')) {
            $this->handleFileDelete($blog->image);
            $blog->image = $this->handleFileUpload($request->file('image'), 'blog/images');
        }

        // Save the updated blog
        $blog->save();

        return redirect()->route('blog.index')->with('success', 'Blog updated successfully.');
    }

    public function toggleStatus($id)
    {
        $blog = Blog::findOrFail($id);
        $blog->status = !$blog->status;
        $blog->save();
        return redirect()->route('blog.index')->with('success', 'Blog status updated successfully.');
    }

    public function destroy($id)
    {
        $blog = Blog::findOrFail($id);
        $this->handleFileDelete($blog->image);
        $blog->delete();
        return redirect()->route('blog.index')->with('success', 'Blog deleted successfully.');
    }
}
