<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Admin\Investment\Investor;
use App\Models\Admin\Investment\ProjectInvestorRoiShowing;
use App\Models\Investment\GrowUp\Project;
use App\Models\Investment\GrowUp\ProjectInvestment;
use Illuminate\Http\Request;

class CertificateApiController extends Controller
{
    //
    public function projectCertificates(Request $request)
    {
        // Step 1: Find investor by investor_code
        $investor = Investor::where('investor_code', $request->investor_code)->first();

        if (!$investor) {
            return response()->json([
                'status' => 'error',
                'message' => 'Investor not found'
            ], 404);
        }

        $investor_id = $investor->id;

        // Step 2: Get unique project IDs the investor has invested in
        $projectIds = ProjectInvestment::where('investor_id', $investor_id)
            ->distinct()
            ->pluck('project_id');

        // Step 3: Build the query
        $query = Project::with(['businessType']) // eager load relations
            ->whereIn('id', $projectIds)
            ->whereDate('project_end_date', '<', now()); // ✅ Only past projects

        if ($request->filled('search')) {
            $query->where('project_name', 'like', '%' . $request->search . '%');
        }

        $projects = $query->orderBy('id', 'desc')->get();

        // Step 4: Transform response to include same infos as blade
        $data = $projects->map(function ($project) use ($investor_id) {
            // ✅ Build share links exactly like Blade
            $shareLink = route('project.certificate.show', [
                'project' => $project->id,
                'investor' => $investor_id
            ]);

            $shareText = "Check out my investment certificate for the project '{$project->project_name}'!";

            $whatsappUrl = "https://wa.me/?text=" . urlencode("$shareText $shareLink");
            $facebookUrl = "https://www.facebook.com/sharer/sharer.php?u=" . urlencode($shareLink);

            return [
                'project_id' => $project->id,
                'project_name' => $project->project_name,
                'business_type' => $project->businessType->name ?? 'N/A',
                'investment_amount' => number_format(
                    $project->projectInvestment()
                        ->where('investor_id', $investor_id)
                        ->sum('amount') ?? 0,
                    2
                ) . '/=',
                'start_date' => \Carbon\Carbon::parse($project->project_start_date)->format('d M, Y'),
                'end_date' => \Carbon\Carbon::parse($project->project_end_date)->format('d M, Y'),
                'annual_roi' => $project->annual_roi ?? '0',
                'issued_on' => $project->project_end_date
                    ? \Carbon\Carbon::parse($project->project_end_date)->format('d M, Y')
                    : '',
                'share_link' => $shareLink,
                'whatsapp_url' => $whatsappUrl,
                'facebook_url' => $facebookUrl,
            ];
        });

        // Step 5: Return JSON
        return response()->json([
            'status' => 'success',
            'investor' => [
                'id' => $investor->id,
                'name' => $investor->name,
                'code' => $investor->investor_code,
            ],
            'projects' => $data
        ]);
    }


    public function taxCertificatesApi(Request $request)
    {
       // Step 1: Find investor by investor_code
        $investor = Investor::where('investor_code', $request->investor_code)->first();

        if (!$investor) {
            return response()->json([
                'status' => 'error',
                'message' => 'Investor not found'
            ], 404);
        }

        $investor_id = $investor->id;

        // Get investor's completed projects with ROI
        $completedProjects = ProjectInvestorRoiShowing::with('project')
            ->where('investor_id', $investor_id)
            ->whereHas('project', function ($query) {
                $query->where('project_end_date', '<', now());
            })
            ->get()
            ->groupBy('project_id');

        if ($completedProjects->isEmpty()) {
            return response()->json([
                'status' => 'success',
                'certificates' => []
            ]);
        }

        $certificates = [];

        foreach ($completedProjects as $rois) {
            $project = $rois->first()->project;
            $projectEnd = \Carbon\Carbon::parse($project->project_end_date);

            // Fiscal year from project_end_date
            $fiscalYear = $projectEnd->month < 7 ? $projectEnd->year - 1 : $projectEnd->year;
            $fiscalStart = \Carbon\Carbon::create($fiscalYear, 7, 1)->startOfDay();
            $fiscalEnd = \Carbon\Carbon::create($fiscalYear + 1, 6, 30)->endOfDay();

            $projectRoi = $rois->sum('roi_amount');
            $tax = $projectRoi * 0.15;

            $certificates[$fiscalYear]['fiscal_year'] = [
                'start' => $fiscalStart->toDateString(),
                'end' => $fiscalEnd->toDateString(),
            ];

            $certificates[$fiscalYear]['project_details'][] = [
                'project' => [
                    'id' => $project->id,
                    'name' => $project->project_name,
                    'mature_date' => \Carbon\Carbon::parse($project->project_end_date)->format('d M, Y'),
                ],
                'roi_amount' => round($projectRoi, 2),
                'tax' => round($tax, 2),
                'net_roi' => round($projectRoi - $tax, 2),
            ];

            $certificates[$fiscalYear]['roi_total'] =
                ($certificates[$fiscalYear]['roi_total'] ?? 0) + $projectRoi;

            $certificates[$fiscalYear]['tax'] =
                ($certificates[$fiscalYear]['tax'] ?? 0) + $tax;

            $certificates[$fiscalYear]['net_roi'] =
                $certificates[$fiscalYear]['roi_total'] - $certificates[$fiscalYear]['tax'];

            // ✅ Issue Date logic (like Blade)
            $issueDate = \Carbon\Carbon::parse($certificates[$fiscalYear]['fiscal_year']['end'])->addDay();
            $displayDate = $issueDate->isFuture() ? now() : $issueDate;
            $certificates[$fiscalYear]['issued_on'] = $displayDate->format('d M, Y');

            // ✅ PDF Download link (like Blade)
            $certificates[$fiscalYear]['download_link'] =
                route('tax.certificate.download', [
                    'fiscal_year_start' => $fiscalStart->format('Y-m-d')
                ]);
        }

        // Sort latest first
        krsort($certificates);
        $certificates = array_values($certificates);

        return response()->json([
            'status' => 'success',
            'investor' => [
                'id' => $investor_id,
                'name' => auth()->user()->name,
            ],
            'certificates' => $certificates
        ]);
    }

}
