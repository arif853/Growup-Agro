<?php

namespace App\Http\Controllers\Admin\Investment\GrowUpProject;


use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Investment\GrowUp\Project;
use App\Models\Investment\GrowUp\ProjectCategory;
use Illuminate\Support\Facades\Storage;

class ProjectCategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:View ProjectCategory',['only'=>['index']]);
        $this->middleware('permission:Create ProjectCategory',['only'=>['store']]);
        $this->middleware('permission:Update ProjectCategory',['only'=>['update']]);
        $this->middleware('permission:Delete ProjectCategory',['only'=>['destroy']]);

        $this->middleware('permission:Toggle ProjectCategory',['only'=>['toggleStatus']]);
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


    public function index() {
        $projectCategories = ProjectCategory::orderBy('created_at', 'desc')->get();
        return view('admin.investment.growup-projects.project-category.index', compact('projectCategories'));
    }


    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'project_category_name' => 'nullable|string|max:255',
            'project_category_id' => 'nullable|string|unique:project_categories,project_category_id',
            'create_date' => 'nullable|date',
            'thumbnail_image' => 'nullable|image|mimes:jpg,jpeg,png',
            'status' => 'nullable|boolean',
        ]);
        $data = [
            'project_category_name' => $request->project_category_name,
            'project_category_id' => $request->project_category_id,
            'create_date' => $request->create_date,
            'status' => $request->status,
        ];
        if ($request->hasFile('thumbnail_image')) {
            $data['thumbnail_image']  = $this->handleFileUpload($request->file('thumbnail_image'), 'growup/project_category/images');
        }


        projectCategory::create($data);

        return redirect()->back()->with('success', 'Project Category created successfully!');
    }
    public function update(Request $request, string $id )
    {
        $request->validate([
            'project_category_name' => 'nullable|string|max:255',
            'project_category_id' => 'nullable|string',
            'create_date' => 'nullable|date',
            'thumbnail_image' => 'nullable|image|mimes:jpg,jpeg,png',
            'icon' => 'nullable|image|mimes:jpg,jpeg,png',
            'status' => 'nullable|boolean',
        ]);

        $projectCategory = ProjectCategory::findOrFail($id);
        $data = [
            'project_category_name' => $request->project_category_name,
            'project_category_id' => $request->project_category_id,
            'create_date' => $request->create_date,
            'status' => $request->status,
        ];
        if ($request->hasFile('thumbnail_image')) {
            $this->handleFileDelete($projectCategory->thumbnail_image); // delete old image
           $data['thumbnail_image'] = $this->handleFileUpload($request->file('thumbnail_image'), 'growup/project_category/images');
        }
        $projectCategory->update($data);

        return redirect()->back()->with('success', 'Project Category updated successfully!');
    }
    public function toggleStatus($id)
    {
        $projectCategory = ProjectCategory::findOrFail($id);
        $projectCategory->status = !$projectCategory->status;
        $projectCategory->save();
        return redirect()->back()->with('success', 'Project Category status updated successfully!');
    }
    public function destroy($id)
    {
        $projectCategory = ProjectCategory::findOrFail($id);
        $this->handleFileDelete($projectCategory->thumbnail_image);
        $projectCategory->delete();

        return redirect()->back()->with('success', 'Project Delete successfully!');

    }


    public function projectList($projeCtcategoryId)
    {
        $projects = Project::where('project_category_id', $projeCtcategoryId)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $projects
        ]);
    }
}
