<?php

namespace App\Http\Controllers\Admin\Website;

use App\Http\Controllers\Controller;
use App\Models\Website\News;
use App\Models\Website\NewsCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
class NewsArticleController extends Controller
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
        $allNews = News::with('newsCategory')->get();
        $newsCategory =NewsCategory::all();
        $newsCategories =NewsCategory::with('news')
        ->where('status', true)
        ->get();
        return view('admin.website.news-article.index',[
            'allNews' => $allNews,
            'newsCategory' => $newsCategory,
            'newsCategories' => $newsCategories,

        ]);
    }
    public function storeCategory(Request $request) {

        $request->validate([
            'name' => 'required|string|max:255|unique:news_categories,name',
        ]);

        $category = new NewsCategory();
        $category->name = $request->name;
        $category->save();
        return redirect()->route('news.index')->with('success', 'News Category created successfully.');
    }
    public function updateCategory(Request $request, $id) {

        $request->validate([
            'name' => 'required|string|max:255|unique:news_categories,name',
        ]);
        $category = NewsCategory::findOrFail($id);
        $category->name = $request->name;
        $category->save();
        return redirect()->route('news.index')->with('success', 'News Category updated successfully.');
    }
    public function toggleCategoryStatus($id)
    {
        $category = NewsCategory::findOrFail($id);
        $category->status = !$category->status;
        $category->save();
        return redirect()->route('news.index')->with('success', 'News Category status updated successfully.');
    }

    public function destroyCategory($id)
    {
        $category = NewsCategory::findOrFail($id);
        if ($category->news()->exists()) {
            return redirect()->route('news.index')->with('danger', 'Cannot delete category as it is associated with news.');
        }
        $category->delete();
        return redirect()->route('news.index')->with('success', 'News Category deleted successfully.');
    }
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'news_category_id' => 'nullable|exists:news_categories,id',
            'date' => 'nullable|date',
            'author' => 'nullable|string|max:255',
            'tags' => 'nullable|string',
            'content_type' => 'required|in:description,url',
            'description' => 'required_if:content_type,description',
            'news_url' => 'required_if:content_type,url|nullable|url',
            'image' => 'nullable|image|mimes:jpg,png,jpeg,webp',
        ]);

        $news = new News();
        $news->title = $request->title;
        $slug = Str::slug($request->title);
        // Check if the slug exists and make it unique
        $originalSlug = $slug;
        $counter = 1;
        while (News::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }
        $news->slug = $slug;
        $news->description = $request->description;
        $news->date = $request->date;
        $news->news_url = $request->news_url;
        $news->author = $request->author;
        $news->tags = $request->tags;
        $news->news_category_id = $request->news_category_id;
        // Handle image upload
        if ($request->hasFile('image')) {
            $news->image = $this->handleFileUpload($request->file('image'), 'news/images');
        }
        $news->save();
        return redirect()->route('news.index')->with('success', 'News created successfully.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string',
            'news_category_id' => 'nullable|exists:news_categories,id',
            'date' => 'nullable|date',
            'author' => 'nullable|string|max:255',
            'tags' => 'nullable|string',
            'news_url' => 'nullable|string',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,png,jpeg,webp',
        ]);

        // Find the news by ID
        $news = News::findOrFail($id);
        $news->title = $request->title;
        $slug = Str::slug($request->title);
        $originalSlug = $slug;
        $counter = 1;
        while (News::where('slug', $slug)->where('id', '!=', $news->id)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }
        $news->slug = $slug;
        $news->date = $request->date;
        $news->author = $request->author;
        $news->news_url = $request->news_url;
        $news->description = $request->description;

        $news->tags = $request->tags;
        $news->news_category_id = $request->news_category_id;
        if ($request->hasFile('image')) {
            $this->handleFileDelete($news->image);
            $news->image = $this->handleFileUpload($request->file('image'), 'news/images');
        }

        // Save the updated news
        $news->save();

        return redirect()->route('news.index')->with('success', 'News updated successfully.');
    }

    public function toggleStatus($id)
    {
        $news = News::findOrFail($id);
        $news->status = !$news->status;
        $news->save();
        return redirect()->route('news.index')->with('success', 'News status updated successfully.');
    }

    public function destroy($id)
    {
        $news = News::findOrFail($id);
        $this->handleFileDelete($news->image);
        $news->delete();
        return redirect()->route('news.index')->with('success', 'News deleted successfully.');
    }
}
