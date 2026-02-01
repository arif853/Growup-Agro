<?php

namespace App\Http\Controllers\Api;

use Carbon\Carbon;
use App\Models\Upazila;
use App\Models\District;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\Admin\Investment\Investor;
use App\Models\Investment\GrowUp\Project;
use App\Models\Admin\Investment\InvestorBank;
use App\Models\Admin\Investment\InvestorNominee;
use App\Models\Admin\Investment\WithdrawRequest;
use App\Models\Admin\SystemConfiguration\Relation;
use App\Models\Investment\GrowUp\ProjectInvestment;
use App\Models\Admin\Investment\ProjectInvestorRoiShowing;
use App\Models\Website\Slider;

class ApiInvestorController extends Controller
{
    public function profile()
    {
        $relations = Relation::where('status', 1)->get();
        $districts = District::all();
        $upazilas = Upazila::all();
        $bankinginformation = InvestorBank::where('investor_id', auth()->id())->first();
        $nomineeinformation = InvestorNominee::where('investor_id', auth()->id())->first();
        $investor = Investor::find(auth()->id());

        return response()->json([
            'bankinginformation' => $bankinginformation,
            'nomineeinformation' => $nomineeinformation,
            'relations' => $relations,
            'districts' => $districts,
            'investor' => $investor,
            'upazilas' => $upazilas,
        ]);
    }

public function projectList(Request $request)
{
    $investor = Investor::findOrFail($request->id);

    $projectIds = ProjectInvestment::where('investor_id', $investor->id)
        ->distinct()
        ->pluck('project_id');

    $projects = Project::whereIn('id', $projectIds)
        ->where('can_invest', 1)
        ->withSum('projectInvestment as raised', 'amount')
        ->orderBy('project_start_date', 'desc')
        ->get()
        ->map(function ($project) {
            // image url (keep as requested)
            $project->image_url = $project->image
                ? asset('storage/' . $project->image)
                : null;

            // remaining opportunity days: ref -> roi_start_date (inclusive)
            if (!empty($project->roi_start_date)) {
                $roi   = Carbon::parse($project->roi_start_date)->endOfDay();
                $today = Carbon::today();

                if (!empty($project->project_start_date)) {
                    $start = Carbon::parse($project->project_start_date)->startOfDay();
                    $ref   = $today->lt($start) ? $start : $today;
                } else {
                    $ref = $today;
                }

                $remaining = $ref->diffInDays($roi, false) + 1; // start→roi, or today→roi if today > start
                $project->investment_opportunity_days = (int) max(0, $remaining);

            } else {
                $project->investment_opportunity_days = 0;
            }

            // raised & remaining goal
            $project->raised = (float) $project->raised;
            $goal = (float) $project->investment_goal;
            $project->remaining_goal = max(0, $goal - $project->raised);

            return $project;
        })
        ->values();

    return response()->json([
        'success' => true,
        'data' => $projects,
        'message' => 'Projects retrieved successfully',
    ]);
}

    public function storeOrUpdateInformation(Request $request)
    {
        $request->validate([
            'phone' => 'nullable|string|max:15',
            'email' => 'nullable|email|max:255',
            'district_id' => 'nullable|exists:districts,id',
            'upazila_id' => 'nullable|exists:upazilas,id',
            'nid' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',

        ]);

        $investor = Investor::find(auth()->id());

        if (!$investor) {
            return response()->json(['message' => 'Investor not found'], 404);
        }

        $investor->update($request->only(['phone', 'email', 'district_id', 'upazila_id', 'nid', 'address']));

        return response()->json(['message' => 'Information saved successfully', 'investor' => $investor]);
    }

    public function storeOrUpdateBankingInformation(Request $request)
    {
        $request->validate([
            'bank_account_name' => 'nullable|string',
            'bank_name'         => 'nullable|string',
            'branch_name'       => 'nullable|string',
            'account_number'    => 'nullable|string',
            'routing_no'        => 'nullable|string',
            'bkash_number'      => 'nullable|string',
            'rocket_number'     => 'nullable|string',
            'nagad_number'      => 'nullable|string',
        ]);

        $bankInfo = InvestorBank::updateOrCreate(
            ['investor_id' => auth()->id()],
            $request->only(['bank_account_name', 'bank_name', 'branch_name', 'account_number', 'routing_no', 'bkash_number', 'rocket_number', 'nagad_number'])
        );

        return response()->json(['message' => 'Banking information saved successfully', 'banking' => $bankInfo]);
    }

    public function storeOrNomineeInformation(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'contact' => 'required|string|max:15',
            'nid' => 'required|string|max:50',
            'relation' => 'nullable|exists:relations,id',
            'address' => 'nullable|string|max:500',
        ]);

        $investor = Investor::where('investor_code', $request->investor_code)->first();
        if (!$investor) {
            return response()->json(['message' => 'Investor not found'], 404);
        }
        $nominee = InvestorNominee::create(
            ['investor_id' => $investor->id,

                'name' => $request->name,
                'contact' => $request->contact,
                'nid' => $request->nid,
                'relation_id' => $request->relation,
                'address' => $request->address,
            ]
        );

        return response()->json(['message' => 'Nominee information saved successfully', 'nominee' => $nominee]);
    }

    public function apiUpdatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|confirmed|min:6',
        ]);

        $investor = auth()->user();

        if (!Hash::check($request->current_password, $investor->password)) {
            return response()->json(['message' => 'Current password is incorrect'], 422);
        }

        $investor->update([
            'password' => Hash::make($request->new_password),
        ]);

        return response()->json(['message' => 'Password updated successfully']);
    }

    public function getUpazilasByDistrict($districtId)
    {
        $upazilas = Upazila::where('district_id', $districtId)->get();
        return response()->json($upazilas);
    }

    public function widraw_history(Request $request)
    {
        $investor = Investor::where('investor_code', $request->investor_code)->first();
        $withdraws = WithdrawRequest::with('walletTransaction')->where('investor_id', $investor->id)->orderBy('created_at', 'desc')->get();
        foreach ($withdraws as $withdraw) {
            $withdraw->invoice_no = optional($withdraw->walletTransaction)->invoice_no;
        }
        return response()->json([
            'success' => true,
            'data' => $withdraws,
            'message' => 'Withdraw history retrieved successfully'
        ]);
    }


    public function projectRoiList(Request $request)
    {
        $investorId = Investor::where('investor_code', $request->investor_code)->value('id');

         $roiList = ProjectInvestorRoiShowing::where('project_id', $request->project_id)
            ->where('investor_id', $investorId)
            ->orderBy('counting_date', 'desc')
            ->get();

        $project = Project::findOrFail($request->project_id);

        // return view('investor.investment-history.project-roi-list.index', compact('roiList', 'project'));
        return response()->json([
            'success' => true,
            'data' => $roiList,
            'project' => $project,
            'message' => 'Project ROI list retrieved successfully'
        ]);
    }




    public function projectDetails(Request $request)
    {
        $baseUrl = url('/'); // Gets the base URL, like http://yourdomain.com

        $project = Project::where('id', $request->project_id)->firstOrFail();

        $investor = Investor::where('investor_code', $request->investor_code)->first();
        $investmentbtn = 0;

        $amountStatus = 0;
        $startDateForBtn = \Carbon\Carbon::parse($project->project_start_date);
        $endDateForBtn = $startDateForBtn->copy()->addDays($project->investment_opportunity_days);
        if (
            $project->min_investment_amount <= $investor?->wallet?->balance &&
            $project->can_invest == 1 && $investor?->wallet?->balance > 0 &&
            now()->lte($endDateForBtn) && (($project->investment_goal ?? 0) - ($project->projectInvestment?->sum('amount') ?? 0) >= ($project->min_investment_amount ?? 0))
        ) {
            $investmentbtn = 1;
        }

        if ($project->min_investment_amount > $investor?->wallet?->balance) {
            $amountStatus = 1;
        }

        $securityInformationData = $project->projectDetail->projectDescSecurInfo->map(function ($item) {
            return [
                'id' => $item->id,
                'security_info_id' => $item->project_security_information_id,
                'name' => $item->projectSecurityInformation?->name,
            ];
        });

        // Transform key points
        $keyPointsData = $project->keyPoints->map(function ($item) {
            return [
                'id' => $item->id,
                'title' => $item->title,
                'description' => $item->description,
            ];
        });

        // --- START: UPDATED INVESTMENT TIME CALCULATION ---
        $investment_time = 0; // Default value
        if ($project->project_start_date && $project->investment_opportunity_days) {
            // Define and normalize dates to the beginning of the day
            $startDate = Carbon::parse($project->project_start_date)->startOfDay();
            $today = Carbon::now()->startOfDay();
            $opportunityDays = (int) $project->investment_opportunity_days;

            // Calculate the end date
            $endDate = $startDate->copy()->addDays($opportunityDays);

            if ($today->lt($startDate)) {
                // Case 1: The investment period hasn't started yet.
                $daysUntilStart = $today->diffInDays($startDate);
                $investment_time = $daysUntilStart + $opportunityDays;
            } else if ($today->gte($endDate)) {
                // Case 2: The investment period has ended.
                $investment_time = 0;
            } else {
                // Case 3: We are within the investment period.
                $investment_time = $today->diffInDays($endDate);
            }
        }
        // --- END: UPDATED INVESTMENT TIME CALCULATION ---

        return response()->json([
            'success' => true,
            'project' => $project,
            'investmentbtn' => $investmentbtn,
            'amountStatus' => $amountStatus,
            'overview' => $project->projectDetail->project_overview,
            'collect_amount' => $project?->projectInvestment?->sum('amount') ?? '0',
            'keyPointsData' => $keyPointsData,
            'security_information' => $securityInformationData,
            'thumbnail_url' => $project->projectMedia?->thumbnil_image
                ? url(Storage::url($project->projectMedia->thumbnil_image))
                : null,
            'investment_time' => $investment_time,
            'rasied' => number_format((float)($project?->projectInvestment?->sum('amount') ?? 0), 2),
            'in_waiting' => number_format((float)($project?->investment_goal ?? 0) - (float)($project?->projectInvestment?->sum('amount') ?? 0), 2),
            'image_url' => $baseUrl . '/storage/' . $project->image,
            'message' => 'Project details retrieved successfully'
        ]);
    }

    public function slider(Request $request)
    {
        try {
            $investor = Investor::find(auth()->id());

            if (!$investor) {
                return response()->json(['message' => 'Investor not found'], 404);
            }

            $sliders = Slider::where('status', 1)->get()->map(function ($slider) {
                $slider->image_url = $slider->image ? asset('storage/' . $slider->image) : null;
                return $slider;
            });

            return response()->json([
                'message' => 'List of active sliders',
                'sliders' => $sliders,
            ]);
        } catch (\Exception $e) {
            \Log::error('Slider retrieval error: ' . $e->getMessage());
            return response()->json([
                'message' => 'Server error',
                'error' => $e->getMessage()
            ], 500);
        }
    }



}
