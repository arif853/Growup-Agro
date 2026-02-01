<?php

namespace App\Http\Controllers\Admin\Investment\GrowUpProject;

use Illuminate\Http\Request;
use App\Models\Investment\GrowUp\Package;
use App\Models\Investment\GrowUp\PackageImage;
use App\Models\Investment\GrowUp\PackageMedia;
use App\Http\Controllers\Controller;
use App\Models\GrowUp\Package as GrowUpPackage;
use App\Models\Investment\GrowUp\ProjectCategory;
use Illuminate\Support\Facades\Storage;
use App\Models\Investment\GrowUp\PackageInvestment;

class PackageController extends Controller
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
        $projectCategories = ProjectCategory::all();
        $packages = GrowUpPackage::all();
        return view('admin.grow-up.package.index', compact('projectCategories','packages'));
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $validated = $request->validate([
            'package_code' => 'required|integer|unique:packages,package_code',
            'project_name' => 'required|string|max:255',
            'feature_image' => 'nullable|image|mimes:jpg,jpeg,png',
            'project_category_id' => 'required|exists:project_categories,id',
            'project_type' => 'required|in:shorttime,longtime,shariah',
            'status' => 'required|boolean',
        ]);

        $package = new Package();
        $package->package_code = $request->input('package_code');
        $package->project_name = $request->input('project_name');
        $package->project_category_id = $request->input('project_category_id');
        $package->project_type = $request->input('project_type');
        $package->status = $request->input('status');
        if ($request->hasFile('feature_image')) {
            $package->feature_image = $this->handleFileUpload($request->file('feature_image'), 'growup/package/feature_images');
        }
        $package->save();

        return redirect()->back()->with('success', 'Package created successfully.');
    }


    public function update(Request $request)
    {
        $validated = $request->validate([
            'project_name' => 'required|string|max:255',
            'feature_image' => 'nullable|image|mimes:jpg,jpeg,png',
            'project_category_id' => 'required|exists:project_categories,id',
            'project_type' => 'required|in:shorttime,longtime,shariah',
            'status' => 'required|boolean',
        ]);

        $package = Package::findOrFail($request->input('id'));
        $package->project_name = $request->input('project_name');
        if ($request->hasFile('feature_image')) {
            $this->handleFileDelete($package->feature_image); // delete old feature image
            $package->feature_image = $this->handleFileUpload($request->file('feature_image'), 'growup/package/feature_images');
        }
        $package->project_category_id = $request->input('project_category_id');
        $package->project_type = $request->input('project_type');
        $package->status = $request->input('status');
        $package->save();

        return redirect()->back()->with('success', 'Package updated successfully.');
    }

    public function toggleStatus($id)
    {
        $package = Package::findOrFail($id);
        $package->status = !$package->status;
        $package->save();
        return redirect()->back()->with('success', 'Package status updated successfully!');
    }

    public function investment(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'package_id' => 'required|exists:packages,id',
            'business_type' => 'nullable|string|max:255',
            'investment_goal' => 'nullable|string|max:255',
            'risk_factor' => 'nullable|string|max:255',
            'repayment_year' => 'nullable|string|max:255',
            'annually_roi' => 'nullable|numeric|min:0',
            'investor_to_get_roi' => 'nullable|numeric|min:0',
            'start_date' => 'nullable|date',
            'min_invest_amount' => 'nullable|numeric|min:0',
            'roi_start_date' => 'nullable|date',
            'project_duration_days' => 'nullable|integer|min:0',
            'projected' => 'nullable|string',
            'project_duration' => 'nullable|string',
            'finally_closed' => 'nullable|boolean',
            'days_from_start_date' => 'nullable|integer|min:0',
        ]);

        PackageInvestment::updateOrCreate(
            ['package_id' => $request->package_id],
            $request->only([
                'business_type',
                'investment_goal',
                'risk_factor',
                'repayment_year',
                'annually_roi',
                'investor_to_get_roi',
                'start_date',
                'min_invest_amount',
                'roi_start_date',
                'project_duration_days',
                'projected',
                'project_duration',
                'finally_closed',
                'days_from_start_date',
            ])
        );

        return redirect()->back()->with('success', 'Investment details saved successfully.');
    }


    public function media(Request $request)
    {
        $validate = $request->validate([
            'package_id' => 'required|exists:packages,id',
            'other_image' => 'nullable|array',
            'other_image.*' => 'nullable|file|image|mimes:jpg,jpeg,png',
            'youtube_embed_link' => 'nullable|string',
            'meta_description' => 'nullable|string|max:255',
            'project_description' => 'nullable|string',
        ]);

        if ($request->hasFile('other_image')) {
            foreach ($request->file('other_image') as $imageFile) {
                $path = $this->handleFileUpload($imageFile, 'growup/package/other_images');
                PackageImage::create([
                    'package_id' => $request->package_id,
                    'other_image' => $path,
                ]);
            }
        }

        PackageMedia::updateOrCreate(
            ['package_id' => $request->package_id],
            $request->only([
                'youtube_embed_link',
                'meta_description',
                'project_description',
            ])
        );

        return redirect()->back()->with('success', 'Media details saved successfully.');
    }


    public function destroyImage($id)
    {
        $image = PackageImage::findOrFail($id);

        $this->handleFileDelete($image->other_image);
        $image->delete();

        return response()->json(['success' => true]);
    }
}
