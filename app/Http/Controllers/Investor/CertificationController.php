<?php

namespace App\Http\Controllers\Investor;

use Carbon\Carbon;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Website\Setting;
use App\Http\Controllers\Controller;
use App\Models\LoyaltyPointsRecords;
use App\Models\Admin\Investment\Investor;
use App\Models\Investment\GrowUp\Project;
use App\Models\Investment\GrowUp\ProjectInvestment;
use Mccarlosen\LaravelMpdf\Facades\LaravelMpdf as PDF;
use App\Models\Admin\Investment\ProjectInvestorRoiShowing;

class CertificationController extends Controller
{
    //
public function projectCertificates(Request $request)
{
    $investor_id = auth()->id();

    // Step 1: Get unique project IDs the investor has invested in
    $projectIds = ProjectInvestment::where('investor_id', $investor_id)
        ->distinct()
        ->pluck('project_id');

    // Step 2: Build the query
    $query = Project::whereIn('id', $projectIds)
        ->whereDate('project_end_date', '<', now()); // ✅ Only past projects

    if ($request->has('search') && $request->search != '') {
        $query->where('project_name', 'like', '%' . $request->search . '%');
    }

    // Order and paginate (4 per page here)
    $projects = $query->orderBy('id', 'desc')->paginate(4);

    return view('investor.certificates.project-certificates', compact('projects'));
}



public function projectCertificateLoyaltyPoints(Request $request)
{
    $request->validate([
        'project_id' => 'required|exists:projects,id',
    ]);

    $investor_id = auth()->id(); // make sure user is logged in
    $project_id = $request->project_id;

    // Log loyalty points or perform your action
    // Example:
    LoyaltyPointsRecords::firstOrCreate(
        [
            'investor_id' => $investor_id,
            'source_id' => $project_id,
            'source_type'=> 'sharecertificate',
        ],
        [
            'points' => 10,
        ]
    );

    return response()->json([
        'status' => 'success',
        'message' => 'Loyalty points updated'
    ]);
}



public function taxCertificates(Request $request)
{
    $investor_id = auth()->id();

    // Get investor's completed projects
    $completedProjects = ProjectInvestorRoiShowing::with('project')
        ->where('investor_id', $investor_id)
        ->whereHas('project', function ($query) {
            $query->where('project_end_date', '<=', now());
        })
        ->get()
        ->groupBy('project_id');

    if ($completedProjects->isEmpty()) {
        return view('investor.certificates.tax-certificates', ['certificates' => []]);
    }

    $certificates = [];

    foreach ($completedProjects as $rois) {
        $project = $rois->first()->project;
        $projectEnd = Carbon::parse($project->project_end_date);

        $totalInvestment = ProjectInvestment::where('investor_id', $investor_id)
            ->where('project_id', $project->id)
            ->sum('amount');
        $invoice_no = ProjectInvestment::where('investor_id', $investor_id)
            ->where('project_id', $project->id)
            ->value('invoice_no');
        // Fiscal year comes from project_end_date
        $fiscalYear = $projectEnd->month < 7 ? $projectEnd->year - 1 : $projectEnd->year;
        $fiscalStart = Carbon::create($fiscalYear, 7, 1)->startOfDay();
        $fiscalEnd   = Carbon::create($fiscalYear + 1, 6, 30)->endOfDay();

        $projectRoi = $rois->sum('roi_amount');
        $tax = $projectRoi * 0.15;

        $certificates[$fiscalYear]['fiscal_year'] = [
            'start' => $fiscalStart,
            'end'   => $fiscalEnd,
        ];

        $certificates[$fiscalYear]['project_details'][] = [
            'project'    => $project,
            'roi_amount' => $projectRoi,
            'vat'        => $tax,
            'total_investment' => $totalInvestment,
            'invoice_no' => $invoice_no,
        ];

        $certificates[$fiscalYear]['roi_total'] =
            ($certificates[$fiscalYear]['roi_total'] ?? 0) + $projectRoi;

        $certificates[$fiscalYear]['tax'] =
            ($certificates[$fiscalYear]['tax'] ?? 0) + $tax;

        $certificates[$fiscalYear]['net_roi'] =
            $certificates[$fiscalYear]['roi_total'] - $certificates[$fiscalYear]['tax'];
    }

    // Sort latest first
    krsort($certificates);
    $certificates = array_values($certificates);

    return view('investor.certificates.tax-certificates', compact('certificates'));
}

public function downloadTaxCertificate(Request $request, $fiscal_year_start)
{
    $investor_id = auth()->id();
    $investor = auth()->user();

    // Recalculate fiscal year using same logic as taxCertificates()
    $parsedStart = Carbon::parse($fiscal_year_start);
    $fiscalYear = $parsedStart->month < 7 ? $parsedStart->year - 1 : $parsedStart->year;

    $fiscalStart = Carbon::create($fiscalYear, 7, 1)->startOfDay();
    $fiscalEnd   = Carbon::create($fiscalYear + 1, 6, 30)->endOfDay();

    // Get projects that ended within fiscal year and belong to this investor
    $projects = ProjectInvestorRoiShowing::with('project')
        ->where('investor_id', $investor_id)
        ->whereHas('project', function ($query) use ($fiscalStart, $fiscalEnd) {
            $query->whereBetween('project_end_date', [$fiscalStart, $fiscalEnd]);
        })
        ->get()
        ->groupBy('project_id');

    if ($projects->isEmpty()) {
        return redirect()->back()->with('error', 'No project found for the selected fiscal year.');
    }

    $project_details = $projects->map(function ($rois) use ($investor_id) {
        $projectRoi = $rois->sum('roi_amount');
        $totalInvestment = ProjectInvestment::where('investor_id', $investor_id)
            ->where('project_id', $rois->first()->project->id)
            ->sum('amount');
        $invoice_no = ProjectInvestment::where('investor_id', $investor_id)
            ->where('project_id', $rois->first()->project->id)
            ->value('invoice_no');

        return [
            'project'          => $rois->first()->project,
            'roi_amount'       => $projectRoi,
            'vat'              => $projectRoi * 0.15,
            'total_investment' => $totalInvestment,
            'invoice_no'       => $invoice_no,
        ];
    })->values();

    $totalRoi = $project_details->sum('roi_amount');
    $totalVat = $project_details->sum('vat');
    $setting = Setting::first();

    // Configure mPDF watermark with logo
    config([
        'pdf.watermark_image_path'   => public_path('storage/' . ($setting?->favicon ?? 'default-logo.png')),
        'pdf.show_watermark_image'   => true,
        'pdf.watermark_image_alpha'  => 0.1,
        'pdf.watermark_image_size'   => 'F',
        'pdf.watermark_image_position' => 'P',
    ]);

    $data = [
        'investor'        => $investor,
        'fiscal_year'     => ['start' => $fiscalStart, 'end' => $fiscalEnd],
        'roi_total'       => $totalRoi,
        'tax'             => $totalVat,
        'net_roi'         => $totalRoi - $totalVat,
        'project_details' => $project_details,
        'setting'         => $setting,
    ];

    $pdf = PDF::loadView('investor.certificates.tax-certificate-pdf', $data);
    $filename = 'tax-certificate-' . $fiscalStart->format('Y') . '-' . $fiscalEnd->format('Y') . '.pdf';

    return $pdf->stream($filename);
}



public function showProjectCertificate(Project $project, Investor $investor)
{
    // Optional: Add a check to ensure the investor actually invested in this project.
    $investmentExists = $project->projectInvestment()->where('investor_id', $investor->id)->exists();

    if (!$investmentExists) {
        abort(404, 'No investment record found for this user and project.');
    }

    $setting = Setting::first();

    return view('investor.certificates.project-certificate-public', compact(
        'project',
        'investor',
        'setting'
    ));
}
}
