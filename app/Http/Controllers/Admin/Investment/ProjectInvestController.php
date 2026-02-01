<?php

namespace App\Http\Controllers\Admin\Investment;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;
use App\Models\Investment\GrowUp\Project;
use App\Models\Admin\Investment\WalletTransaction;
use App\Models\Investment\GrowUp\ProjectInvestment;
use App\Models\Admin\Investment\ProjectInvestorRoiShowing;

class ProjectInvestController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:View ProjectInvest',['only'=>['projectInvest']]);
    }

    public function projectInvest(Request $request)
    {
        if ($request->ajax()) {
            $query = Project::with([
                    'projectInvestment' => function($query) {
                        $query->select('project_id', DB::raw('SUM(amount) as total_investment'))
                            ->groupBy('project_id');
                    },
                    'projectCategory'
                ])
                ->whereHas('projectInvestment')
                ->orderBy('id', 'desc');

            return DataTables::of($query)
                ->addColumn('id', function($row) {
                    return $row->id;
                })
                ->addColumn('project_info', function($row) {
                    $progress = $row->calculateProgress();
                    return view('admin.investment.transaction.project-invest.partials.project_info', compact('row', 'progress'))->render();
                })
                ->addColumn('project_date', function($row) {
                    return view('admin.investment.transaction.project-invest.partials.project_date', compact('row'))->render();
                })
                ->addColumn('investment_info', function($row) {
                    $totalInvestment = $row->projectInvestment->sum('total_investment');
                    return view('admin.investment.transaction.project-invest.partials.investment_info', compact('row', 'totalInvestment'))->render();
                })
                ->addColumn('roi_info', function($row) {
                    $totalROI = WalletTransaction::where('project_id', $row->id)
                        ->where('type', 'project_roi')
                        ->sum('amount');
                    return view('admin.investment.transaction.project-invest.partials.roi_info', [
                        'totalROI' => $totalROI,
                        'row' => $row
                    ])->render();
                })
                ->addColumn('capital_return_info', function($row) {
                    $totalCapitalReturn = WalletTransaction::where('project_id', $row->id)
                        ->where('type', 'project_capital_back_to_wallet')
                        ->sum('amount');
                    return view('admin.investment.transaction.project-invest.partials.capital_return_info', [
                        'totalCapitalReturn' => $totalCapitalReturn,
                        'row' => $row
                    ])->render();
                })
                ->addColumn('status', function($row) {
                    $progress = $row->calculateProgress();
                    return view('admin.investment.transaction.project-invest.partials.status', compact('row', 'progress'))->render();
                })
                ->rawColumns(['project_info','project_date','investment_info', 'roi_info', 'capital_return_info', 'status'])
                ->make(true);
        }

        $totalProjects = Project::whereHas('projectInvestment')->count();
        $totalInvestment = ProjectInvestment::sum('amount');
        $totalROI = WalletTransaction::where('type', 'project_roi')->sum('amount');
        $totalCapitalReturn = WalletTransaction::where('type', 'project_capital_back_to_wallet')->sum('amount');

        return view('admin.investment.transaction.project-invest.index', compact(
            'totalProjects', 'totalInvestment', 'totalROI', 'totalCapitalReturn'
        ));
    }

    public function projectInvestDetails(Project $project)
    {
        $investments = $project->projectInvestment()->with('investor')->get();
        return view('admin.investment.transaction.project-invest.investment-details.index', [
            'project' => $project,
            'investments' => $investments,
        ]);
    }
    public function projectRoiDetails(Project $project)
    {
        $roiDetails = ProjectInvestorRoiShowing::with(['investor'])->where('project_id', $project->id)->get()->groupBy('investor_id');
        $investments = ProjectInvestment::where('project_id', $project->id)->with('investor')->get()->groupBy('investor_id');
        $investorSummaries = [];
        foreach ($roiDetails as $investorId => $roiRecords) {
            $investor = $roiRecords->first()->investor;
            $totalInvestment = $investments->has($investorId) ? $investments[$investorId]->sum('amount') : 0;
            $investorSummaries[] = [
                'investor' => $investor,
                'total_investment' => $totalInvestment,
                'total_roi' => $roiRecords->sum('roi_amount'),
                'roi_count' => $roiRecords->count(),
                'roi_details' => $roiRecords,
                'investment_details' => $investments->has($investorId) ? $investments[$investorId] : collect(),
            ];
        }
        return view('admin.investment.transaction.project-invest.roi-details.index', [
            'project' => $project,
            'investorSummaries' => $investorSummaries
        ]);
    }
    public function projectCapitalReturnDetails(Project $project)
    {
        // Get aggregated capital returns grouped by investor
        $capitalReturns = WalletTransaction::with(['wallet.investor'])
            ->where('project_id', $project->id)
            ->where('type', 'project_capital_back_to_wallet')
            ->get()
            ->groupBy('wallet.investor_id')
            ->map(function ($transactions, $investorId) {
                return (object) [
                    'investor_id' => $investorId,
                    'total_amount' => $transactions->sum('amount'),
                    'investor' => $transactions->first()->wallet->investor
                ];
            });
        $investments = ProjectInvestment::with(['investor'])->where('project_id', $project->id)->get()->groupBy('investor_id');
        return view('admin.investment.transaction.project-invest.capital-return-details.index', [
            'project' => $project,
            'capitalReturns' => $capitalReturns,
            'investments' => $investments
        ]);
    }

    public function projectRoiList($projectId, $investorId)
    {

        $roiList = ProjectInvestorRoiShowing::where('project_id', $projectId)
            ->where('investor_id', $investorId)
            ->orderBy('counting_date', 'desc')
            ->get();

        $project = Project::findOrFail($projectId);

        return view('admin.investment.transaction.project-invest.project-roi-list.index', compact('roiList', 'project'));
    }
}
