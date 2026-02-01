<?php

namespace App\Http\Controllers\Admin\Investment\GrowUpProject;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Services\PrefixService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;
use App\Models\Admin\Investment\Investor;
use App\Models\Investment\GrowUp\Project;
use App\Models\Admin\Investment\ProjectMedia;
use App\Models\Admin\Investment\ProjectDetail;
use App\Models\Investment\GrowUp\BusinessType;
use App\Models\Admin\SystemConfiguration\Prefix;
use App\Models\Investment\GrowUp\InvestmentType;
use App\Models\Investment\GrowUp\ProjectCategory;
use App\Models\Investment\GrowUp\ProjectKeyPoint;
use App\Models\Investment\GrowUp\ProjectInvestment;
use App\Models\Admin\Investment\ProjectDescSecurInfo;
use App\Models\Admin\SystemConfiguration\ProjectSecurityInformation;
use Carbon\Carbon;
use Mccarlosen\LaravelMpdf\Facades\LaravelMpdf as PDF;

class ProjectController extends Controller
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
        // These are likely used in your "create" or "edit" modals, so we keep them.
        $businessTypes = BusinessType::where('status', true)->get();
        $investmentTypes = InvestmentType::where('status', true)->get();
        $projectCategories = ProjectCategory::where('status', true)->get();
        $projectSecurityInformations = ProjectSecurityInformation::where('status', true)->get();
        $projectDescSecurInfos = ProjectDescSecurInfo::all();
        $projects = Project::where('status', true)->get();

        return view('admin.investment.growup-projects.project.index', compact(
            'businessTypes',
            'investmentTypes',
            'projectCategories',
            'projectSecurityInformations',
            'projectDescSecurInfos',
            'projects'
        ));
    }

    /**
     * Process datatables ajax request.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getProjectsData(Request $request)
    {
        if ($request->ajax()) {
            // Eager load relationships to prevent N+1 query issues
            $projects = Project::where('status', true)->get();
            $businessTypes = BusinessType::where('status', true)->get();
            $investmentTypes = InvestmentType::where('status', true)->get();
            $projectCategories = ProjectCategory::where('status', true)->get();

            $query = Project::with(['projectCategory', 'projectInvestment', 'projectDetail'])->orderBy('id', 'desc');

            // Add filtering here
            if ($request->filled('project_category_id')) {
                $query->where('project_category_id', $request->project_category_id);
            }

            if ($request->filled('project_name')) {
                $query->where('project_name', 'like', '%' . $request->project_name . '%');
            }

            if ($request->filled('project_id')) {
                $query->where('project_code', $request->project_id); // or 'like' if partial match needed
            }

            // === SOLUTION: Fetch the collections ONCE here ===
            $projectSecurityInformations = ProjectSecurityInformation::where('status', true)->get();
            $projectDescSecurInfos = ProjectDescSecurInfo::all();

            return DataTables::of($query)
                ->addColumn('id', function($row) {
                    return $row->id;
                })

                ->addColumn('project_name_col', function($row) {
                    return view('admin.investment.growup-projects.project.partial.project-name', compact('row'))->render();
                })
                ->addColumn('project_date', function($row) {
                    return view('admin.investment.growup-projects.project.partial.project_date', compact('row'))->render();
                })
                ->addColumn('total_investment', function($row) {
                    return view('admin.investment.growup-projects.project.partial.total-investment', compact('row'))->render();
                })
                ->addColumn('assigned_farmer', function($row) {
                    return view('admin.investment.growup-projects.project.partial.assigned-farmer', compact('row'))->render();
                })
                // === SOLUTION: Use the `use` keyword to pass the collections into the closure's scope ===
                ->addColumn('options', function($row) use ($projectSecurityInformations, $projectDescSecurInfos) {
                    // Now, pass these collections to the partial view
                    return view('admin.investment.growup-projects.project.partial.options', compact('row', 'projectSecurityInformations', 'projectDescSecurInfos'))->render();
                })
                ->addColumn('action', function($row) use ($projects, $businessTypes, $investmentTypes, $projectCategories) {
                    return view('admin.investment.growup-projects.project.partial.action', compact('row','projects'
                    ,'businessTypes','investmentTypes','projectCategories'))->render();
                })
                ->rawColumns(['id', 'project_name_col', 'project_date', 'total_investment', 'assigned_farmer', 'options', 'action'])
                ->make(true);
        }
    }

    public function store(Request $request)
    {
        $request->merge([
            'can_invest' => $request->has('can_invest') ? 1 : 0,
        ]);

        $validated = $request->validate([
            'project_name' => 'nullable|string|max:255',
            'project_short_name' => 'nullable|string|max:100',
            'project_code' => 'nullable|string|max:100|unique:projects,project_code',
            'project_area' => 'nullable|string|max:255',
            'projected' => 'nullable|string|max:255',
            'project_duration_actual' => 'nullable|integer|min:1',
            'project_duration_viewer' => 'nullable',
            'project_category_id' => 'nullable|exists:project_categories,id',
            'project_id' => 'nullable|exists:projects,id',
            'business_type_id' => 'nullable|exists:business_types,id',
            'project_type' => 'nullable|string|max:255',
            'can_invest' => 'nullable',
            'investment_type_id' => 'nullable|exists:investment_types,id',
            'image' => 'nullable|image|max:2048',
            'investment_goal' => 'nullable|numeric',
            'min_investment_amount' => 'nullable|numeric',
            'risk_factor' => 'nullable|numeric',
            'repayment_per_year' => 'nullable|integer',
            'annual_roi' => 'nullable|numeric',
            'project_start_date' => 'nullable|date',
            'roi_start_date' => 'nullable|date',
            'investment_opportunity_days' => 'nullable|integer',
            'status' => 'nullable|boolean',
            'is_long_term' => 'nullable|boolean',
            'roi_cycle' => 'nullable',
        ]);

        $baseSlug = Str::slug($validated['project_name']);
        $slug = $baseSlug;
        $counter = 1;

        // Loop to ensure uniqueness
        while (Project::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter++;
        }

        $validated['slug'] = $slug;
        DB::beginTransaction();

        try {
            // Get latest project ID (default to 0 if none)
            $prefix = Prefix::where('prefix_name', 'project')->first();
            $latestProjectId = Project::latest('id')->first()?->id ?? 0;
            $prefixService = app(PrefixService::class);
            $projectCode = $prefixService->generatePrefixDynamic($prefix, $latestProjectId);
            $projectDuration = $request->input('project_duration_actual');
            $projectEndDate = Carbon::parse($request->input('project_start_date'))->addDays($projectDuration-1);

            // Calculate investor ROI
            $duration = $request->input('project_duration_actual');
            $annualROI = $request->input('annual_roi');
            $investorROI = null;
            if ($duration && $annualROI) {
                $investorROI = round(($annualROI / 365) * $duration, 2);
            }

            $project = new Project($validated);
            $project->project_code = $projectCode;
            $project->can_invest = $request->has('can_invest') ? 1 : 0;
            $project->is_long_term = $request->has('is_long_term') ? 1 : 0;
            $project->roi_cycle = $request->roi_cycle;
            $project->investor_roi = $investorROI;
            $project->project_end_date = $projectEndDate;

            if ($request->hasFile('image')) {
                $project->image = $this->handleFileUpload($request->file('image'), 'growup/project/images');
            }

            $project->save();

            DB::commit();
            return redirect()->back()->with('success', 'Project created successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Failed to create project: ' . $e->getMessage());
        }
    }

    public function update(Request $request, string $id)
    {
        // dd($request->all());
    $project = Project::findOrFail($id);

    // Effective ROI date: prefer request value if provided, else current DB value
    $roiDateStr = $request->filled('roi_start_date')
        ? $request->input('roi_start_date')
        : $project->roi_start_date;

    if ($roiDateStr) {
        try {
            $roi = Carbon::parse($roiDateStr)->startOfDay();
            $today = now()->startOfDay();
            if ($roi->lessThanOrEqualTo($today)) {
                return back()
                    ->withErrors([
                        'roi_start_date' => 'Updates are blocked because ROI start date ('.$roi->toDateString().') has passed.',
                    ])
                    ->withInput();
            }
        } catch (\Throwable $e) {
            // Optional: treat unparsable date as invalid
            return back()->withErrors(['roi_start_date' => 'Invalid ROI start date.'])->withInput();
        }
    }
        $request->merge([
            'can_invest' => $request->has('can_invest') ? 1 : 0,
        ]);

        $validated = $request->validate([
            'project_name' => 'nullable|string|max:255',
            'project_short_name' => 'nullable|string|max:100',
            'project_area' => 'nullable|string|max:255',
            'projected' => 'nullable|string|max:255',
            'project_duration_actual' => 'nullable|integer|min:1',
            'project_duration_viewer' => 'nullable',
            'project_category_id' => 'nullable|exists:project_categories,id',
            'project_id' => 'nullable|exists:projects,id',
            'business_type_id' => 'nullable|exists:business_types,id',
            'project_type' => 'nullable|string|max:255',
            'can_invest' => 'nullable',
            'investment_type_id' => 'nullable|exists:investment_types,id',
            'image' => 'nullable|image|max:2048',
            'investment_goal' => 'nullable|numeric',
            'min_investment_amount' => 'nullable|numeric',
            'risk_factor' => 'nullable|numeric',
            'repayment_per_year' => 'nullable|integer',
            'annual_roi' => 'nullable|numeric',
            'project_start_date' => 'nullable|date',
            'roi_start_date' => 'nullable|date',
            'investment_opportunity_days' => 'nullable|integer',
            'status' => 'nullable|boolean',
            'is_long_term' => 'nullable',
            'roi_cycle' => 'nullable',
        ]);

        $baseSlug = Str::slug($validated['project_name']);
        $slug = $baseSlug;
        $counter = 1;

        // Loop to ensure uniqueness
        while (Project::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter++;
        }

        $validated['slug'] = $slug;
        DB::beginTransaction();

        try {
            $projectEndDate = Carbon::parse($request->input('project_start_date'))->addDays($request->input('project_duration_actual'));

            $project = Project::findOrFail($id);
            $project->can_invest = $request->has('can_invest') ? 1 : 0;

            // Recalculate investor ROI
            $duration = $validated['project_duration_actual'] ?? 0;
            $annualROI = $validated['annual_roi'] ?? 0;
            $investorROI = $duration && $annualROI ? round(($annualROI / 365) * $duration, 2) : null;

            if ($project->project_end_date == null) {
                $project->project_end_date = $projectEndDate;
            }

            $project->fill($validated);
            $project->investor_roi = $investorROI;
            $project->is_long_term = $request->has('is_long_term') ? 1 : 0;
            if($request->has('is_long_term')){
                $project->roi_cycle = $request->roi_cycle;
            }else{
                $project->roi_cycle = null;
            }
            // Handle image upload if present
            if ($request->hasFile('image')) {
                $this->handleFileDelete($project->image);
                $project->image = $this->handleFileUpload($request->file('image'), 'growup/project/images');
            }

            $project->save();

            DB::commit();

            return redirect()->back()->with('success', 'Project updated successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Failed to update project. ' . $e->getMessage());
        }
    }

    public function toggleStatus($id)
    {
        $project = Project::findOrFail($id);
        $project->status = !$project->status;
        $project->save();
        return redirect()->back()->with('success', 'Project status updated successfully!');
    }
    public function destroy($id)
    {
        $project = Project::findOrFail($id);
        if ($project->children()->exists()) {
            return redirect()->back()->with('danger', 'Cannot delete: This project has child projects.');
        }
        $this->handleFileDelete($project->image);
        $project->delete();

        return redirect()->back()->with('success', 'Project deleted successfully!');
    }




    public function storeProjectMedia(Request $request)
    {
        // dd($request->all());
        $data = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'youtube_embed_link' => 'nullable|string',
            'meta_description' => 'nullable|string',
            'thumbnil_image' => 'nullable|image',
            'status' => 'required|boolean',
        ]);


        if (!empty($data['youtube_embed_link'])) {
            // Ensure width
            $data['youtube_embed_link'] = preg_match('/width="/i', $data['youtube_embed_link'])
                ? preg_replace('/width="\d+%?"/i', 'width="100%"', $data['youtube_embed_link'])
                : preg_replace('/<iframe/i', '<iframe width="100%"', $data['youtube_embed_link']);

            // Ensure height
            $data['youtube_embed_link'] = preg_match('/height="/i', $data['youtube_embed_link'])
                ? preg_replace('/height="\d+%?"/i', 'height="100%"', $data['youtube_embed_link'])
                : preg_replace('/<iframe[^>]*width="100%"/i', '<iframe width="100%" height="100%"', $data['youtube_embed_link']);
        }


        DB::beginTransaction();

        try {
            if ($request->hasFile('thumbnil_image')) {
                $data['thumbnil_image'] = uploadFile($request->file('thumbnil_image'), 'project/media/image');
            }

            ProjectMedia::create($data);

            DB::commit();
            return redirect()->back()->with('success', 'Project media created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Project media store failed: ' . $e->getMessage());

            return redirect()->back()->with('error', 'Something went wrong while creating project media.');
        }
    }

    public function updateProjectMedia(Request $request)
    {
        $data = $request->validate([
            'project_id' => 'required|string',
            'youtube_embed_link' => 'nullable|string',
            'meta_description' => 'nullable|string',
            'thumbnil_image' => 'nullable|image',
            'status' => 'required|boolean',
        ]);

        if (!empty($data['youtube_embed_link'])) {
            // Ensure width
            $data['youtube_embed_link'] = preg_match('/width="/i', $data['youtube_embed_link'])
                ? preg_replace('/width="\d+%?"/i', 'width="100%"', $data['youtube_embed_link'])
                : preg_replace('/<iframe/i', '<iframe width="100%"', $data['youtube_embed_link']);

            // Ensure height
            $data['youtube_embed_link'] = preg_match('/height="/i', $data['youtube_embed_link'])
                ? preg_replace('/height="\d+%?"/i', 'height="100%"', $data['youtube_embed_link'])
                : preg_replace('/<iframe[^>]*width="100%"/i', '<iframe width="100%" height="100%"', $data['youtube_embed_link']);
        }


        DB::beginTransaction();

        try {
            $media = ProjectMedia::where('project_id', $request->project_id)->firstOrFail();

            if ($request->hasFile('thumbnil_image')) {
                if ($media->thumbnil_image) {
                    deleteFile($media->thumbnil_image);
                }
                $data['thumbnil_image'] = uploadFile($request->file('thumbnil_image'), 'project/media/image');
            }

            $media->update($data);

            DB::commit();
            return redirect()->back()->with('success', 'Project media updating successfully.');
        } catch (\Exception $e) {
            DB::rollBack();

            // Optional: Log the error
            Log::error('Project media update failed: ' . $e->getMessage());

            return redirect()->back()->with('error', 'Something went wrong while updating project media.');
        }
    }

    public function storeProjectDescription(Request $request)
    {
        $request->validate([
            'project_id' => 'required|exists:projects,id',
            'project_overview' => 'nullable|string',
            'project_overview_check' => 'nullable|in:on',
            'project_security_informations_id' => 'array',
        ]);

        DB::beginTransaction();

        try {
            $project = Project::findOrFail($request->project_id);
            $description = ProjectDetail::updateOrCreate(
                ['project_id' => $request->project_id],
                [
                    'project_overview' => $request->project_overview,
                    'project_overview_check' => $request->has('project_overview_check'),
                ]
            );

            // --- 2. Process the Project Key Points ---
            $submitted_ids = [];

            if ($request->has('key_title')) {
                foreach ($request->key_title as $index => $title) {
                    $id = $request->key_point_id[$index] ?? null;

                    $keyPoint = ProjectKeyPoint::updateOrCreate(
                        [
                            'id' => $id, // If ID is null, it's a create. If it has a value, it's an update.
                            'project_id' => $project->id,
                        ],
                        [
                            'title' => $title,
                            'description' => $request->key_description[$index] ?? null,
                        ]
                    );

                    // Keep track of the IDs we've processed (created or updated)
                    $submitted_ids[] = $keyPoint->id;
                }
            }

            // --- 3. Delete any key points that were removed from the form ---
            // Get all existing IDs for the project and delete the ones that were NOT submitted.
            $project->keyPoints()->whereNotIn('id', $submitted_ids)->delete();

            // Delete existing related records
            ProjectDescSecurInfo::where('project_description_id', $description->id)->delete();

            // Re-create new records
            if ($request->project_security_informations_id) {
                foreach ($request->project_security_informations_id as $securityId) {
                    ProjectDescSecurInfo::create([
                        'project_description_id' => $description->id,
                        'project_security_information_id' => $securityId,
                    ]);
                }
            }

            DB::commit();

            return back()->with('success', 'Project description and security information saved successfully.');
        } catch (\Exception $e) {
            DB::rollBack();

            // Optional: Log the error for debugging
            Log::error('Failed to store project description: ' . $e->getMessage(), [
                'request' => $request->all(),
                'exception' => $e
            ]);

            return back()->with('error', 'An error occurred while saving. Please try again.');
        }
    }



    // public function projectSecurityInformationQuickAdd(Request $request){
    //     $request->validate([
    //         'name' => 'required|string|max:255',
    //     ]);
    //     $project_security_information = new ProjectSecurityInformation();
    //     $project_security_information->name = $request->name;
    //     $project_security_information->save();

    //     return response()->json([
    //         'success' => true,
    //         'data' => $project_security_information
    //     ]);

    // }


    public function projectDetails($projectId)
    {
        $project = Project::findorFail($projectId);

        $investors = ProjectInvestment::with('investor')->where('project_id', $projectId)->get();
        return view('admin.investment.growup-projects.project.project-details', compact('project','investors'));
    }

    public function downloadInvestorListPDF(Project $project)
    {
        // Eager load the relationships to prevent N+1 issues
        $project->load('projectInvestment.investor');

        // Prepare the data for the view
        $data = [
            'project' => $project,
        ];

        // Load the view and generate the PDF
        $pdf = PDF::loadView('admin.investment.growup-projects.project.project-investor-list', $data, [], [
            'mode' => 'utf-8',
            'format' => 'A4',
            'orientation' => 'portrait',
            'default_font' => 'dejavusans',
            'margin_left' => 15,
            'margin_right' => 15,
            'margin_top' => 20,
            'margin_bottom' => 20,
            'margin_header' => 10,
            'margin_footer' => 10
        ]);

        // Create a dynamic filename
        $fileName = 'investor-list-' . \Illuminate\Support\Str::slug($project->project_name) . '.pdf';

        // Stream the PDF to the browser for download
        return $pdf->stream($fileName);
    }

   public function investorList($projectId)
    {
        $investments = ProjectInvestment::with('investor')
            ->where('project_id', $projectId)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $investments
        ]);
    }

    public function CompletedProjects()
    {
        // These are likely used in your "create" or "edit" modals, so we keep them.
        $businessTypes = BusinessType::where('status', true)->get();
        $investmentTypes = InvestmentType::where('status', true)->get();
        $projectCategories = ProjectCategory::where('status', true)->get();
        $projectSecurityInformations = ProjectSecurityInformation::where('status', true)->get();
        $projectDescSecurInfos = ProjectDescSecurInfo::all();
        $projects = Project::where('status', true)->get();

        return view('admin.investment.growup-projects.completed-project.index', compact(
            'businessTypes',
            'investmentTypes',
            'projectCategories',
            'projectSecurityInformations',
            'projectDescSecurInfos',
            'projects'
        ));
    }


    public function getCompeletedProjectsData(Request $request)
    {
        if ($request->ajax()) {
            // Eager load relationships to prevent N+1 query issues
            $projects = Project::where('status', true)->get();
            $businessTypes = BusinessType::where('status', true)->get();
            $investmentTypes = InvestmentType::where('status', true)->get();
            $projectCategories = ProjectCategory::where('status', true)->get();

            $query = Project::where('status', false)->with(['projectCategory', 'projectInvestment', 'projectDetail'])->orderBy('id', 'desc');

            // Add filtering here
            if ($request->filled('project_category_id')) {
                $query->where('project_category_id', $request->project_category_id);
            }

            if ($request->filled('project_name')) {
                $query->where('project_name', 'like', '%' . $request->project_name . '%');
            }

            if ($request->filled('project_id')) {
                $query->where('project_code', $request->project_id); // or 'like' if partial match needed
            }

            // === SOLUTION: Fetch the collections ONCE here ===
            $projectSecurityInformations = ProjectSecurityInformation::where('status', true)->get();
            $projectDescSecurInfos = ProjectDescSecurInfo::all();

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('project_name_col', function($row) {
                    return view('admin.investment.growup-projects.completed-project.partial.project-name', compact('row'))->render();
                })
                ->addColumn('project_date', function($row) {
                    return view('admin.investment.growup-projects.completed-project.partial.project_date', compact('row'))->render();
                })
                ->addColumn('total_investment', function($row) {
                    return view('admin.investment.growup-projects.completed-project.partial.total-investment', compact('row'))->render();
                })
                ->addColumn('assigned_farmer', function($row) {
                    return view('admin.investment.growup-projects.completed-project.partial.assigned-farmer', compact('row'))->render();
                })
                // === SOLUTION: Use the `use` keyword to pass the collections into the closure's scope ===
                ->addColumn('options', function($row) use ($projectSecurityInformations, $projectDescSecurInfos) {
                    // Now, pass these collections to the partial view
                    return view('admin.investment.growup-projects.completed-project.partial.options', compact('row', 'projectSecurityInformations', 'projectDescSecurInfos'))->render();
                })
                ->addColumn('action', function($row) use ($projects, $businessTypes, $investmentTypes, $projectCategories) {
                    return view('admin.investment.growup-projects.completed-project.partial.action', compact('row','projects'
                    ,'businessTypes','investmentTypes','projectCategories'))->render();
                })
                ->rawColumns(['id', 'project_name_col', 'project_date', 'total_investment', 'assigned_farmer', 'options', 'action'])
                ->make(true);
        }
    }

}
