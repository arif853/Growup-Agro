<?php

namespace App\Http\Controllers\Investor;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;
use App\Models\Admin\Investment\Investor;
use App\Models\Investment\GrowUp\Project;
use App\Models\Admin\Investment\WalletTransaction;
use App\Models\Investment\GrowUp\ProjectInvestment;
use App\Models\Admin\Investment\ProjectInvestorRoiShowing;

class InvestmentHistoryController extends Controller
{

    public function investmentHistory(Request $request)
    {
        $investor = Investor::find(auth()->id());
        $investorId = $investor->id;

        if ($request->ajax()) {
            $investments = ProjectInvestment::with(['project.projectCategory', 'walletTransaction'])
                ->where('investor_id', $investorId)
                ->selectRaw('project_id,
                            MIN(investment_date) as first_investment_date,
                            SUM(amount) as total_investment,
                            COUNT(*) as investment_count')
                ->groupBy('project_id')
                ->orderBy('created_at', 'desc');

            return DataTables::of($investments)
                ->addIndexColumn()
                ->addColumn('project_info', function($row) {
                    $project = $row->project;
                    $progress = $project->calculateProgress();
                    return view('investor.investment-history.partials.project_info', compact('project', 'progress'))->render();
                })
                ->addColumn('investment_details', function($row) {
                    return view('investor.investment-history.partials.investment_details', compact('row'))->render();
                })
                ->addColumn('roi_details', function($row) use ($investor) {
                    $totalROI = WalletTransaction::where('wallet_id', $investor->wallet->id)
                        ->where('project_id', $row->project_id)
                        ->where('type', 'project_roi')
                        ->sum('amount');
                    return view('investor.investment-history.partials.roi_details', [
                        'totalROI' => $totalROI,
                        'projectId' => $row->project_id
                    ])->render();
                })
                ->addColumn('capital_return_details', function($row) use ($investor) {
                    $totalCapitalReturn = WalletTransaction::where('wallet_id', $investor->wallet->id)
                        ->where('project_id', $row->project_id)
                        ->where('type', 'project_capital_back_to_wallet')
                        ->sum('amount');
                    return view('investor.investment-history.partials.capital_return_details', [
                        'totalCapitalReturn' => $totalCapitalReturn,
                        'projectId' => $row->project_id
                    ])->render();
                })
                ->addColumn('status', function($row) {
                    $project = $row->project;
                    $progress = $project->calculateProgress();
                    return view('investor.investment-history.partials.status', compact('project', 'progress'))->render();
                })
                ->addColumn('action', function($row) {
                    return view('investor.investment-history.partials.action', compact('row'))->render();
                })
                ->rawColumns(['project_info', 'investment_details', 'roi_details', 'capital_return_details', 'status', 'action'])
                ->make(true);
        }

        $totalProjects = ProjectInvestment::where('investor_id', $investorId)->distinct('project_id')->count('project_id');
        $totalInvestment = ProjectInvestment::where('investor_id', $investorId)->sum('amount');

        $totalROI = WalletTransaction::where('wallet_id', $investor->wallet->id)->where('type', 'project_roi')->sum('amount');
        $totalCapitalReturn = WalletTransaction::where('wallet_id', $investor->wallet->id)->where('type', 'project_capital_back_to_wallet')->sum('amount');

        return view('investor.investment-history.index', compact(
            'totalProjects',
            'totalInvestment',
            'totalROI',
            'totalCapitalReturn'
        ));
    }


    public function projectWise(Project $project)
    {
        $investor = Investor::find(auth()->id());
        $investorId = $investor->id;

        $investments = ProjectInvestment::where('investor_id', $investorId)
                        ->where('project_id', $project->id)
                        ->get();

        return view('investor.investment-history.projectwise-investment.index', compact(
            'investments',
            'project'
        ));
    }

    public function projectRoiList($projectId)
    {
        $investorId = auth()->id();

        $roiList = ProjectInvestorRoiShowing::where('project_id', $projectId)
            ->where('investor_id', $investorId)
            ->orderBy('counting_date', 'desc')
            ->get();

        $project = Project::findOrFail($projectId);

        return view('investor.investment-history.project-roi-list.index', compact('roiList', 'project'));
    }


}
