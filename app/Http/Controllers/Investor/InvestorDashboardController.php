<?php

namespace App\Http\Controllers\Investor;

use Carbon\Carbon;
use App\Models\Invoice;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin\Investment\Investor;
use App\Models\Investment\GrowUp\Project;
use App\Models\Admin\Investment\WalletTransaction;
use App\Models\Investment\GrowUp\ProjectInvestment;
use App\Models\Admin\Investment\ProjectInvestorRoiShowing;

class InvestorDashboardController extends Controller
{
    public function dashboard()
    {
       $projectInvestments = ProjectInvestment::where('investor_id', auth()->id())
        ->with('project')
        ->get();
        $active = $projectInvestments->where('project.status', 1);
        $completed = $projectInvestments->where('project.status', 0);

        $data = [
            'active_investment_count' => $active->count(),
            'total_active_invested'   => $active->sum('amount'),
            'completed_investment_count' => $completed->count(),
            'total_completed_invested'   => $completed->sum('amount'),
            'investment_count_total'   => ($active->count()+$completed->count()),
        ];
        $investments = ProjectInvestment::where('investor_id', auth()->id())->orderBy('created_at', 'desc')->limit(10)->get();
        $transactions = WalletTransaction::with('wallet')->whereHas('wallet', function ($query) {$query->where('investor_id', Auth::id()); })
        ->orderBy('created_at', 'desc')->limit(10)->get();

        // Latest approved deposit for the authenticated user
        $latestDeposit = WalletTransaction::where('type', 'deposit')
            ->whereHas('wallet', function ($query) {
                $query->where('investor_id', Auth::id());
            })
            ->whereHas('depositRequest', function ($q) {
                $q->where('status', 'approved');
            })
            ->latest()
            ->first();

        // Latest approved withdraw for the authenticated user
        $latestWithdraw = WalletTransaction::where('type', 'withdraw')
            ->whereHas('wallet', function ($query) {
                $query->where('investor_id', Auth::id());
            })
            ->whereHas('withdrawRequest', function ($q) {
                $q->where('status', 'approved');
            })
            ->latest()
            ->first();

        // Total pending (deposit or withdraw) for the authenticated user
        $totalPending = WalletTransaction::whereHas('wallet', function ($query) {
                $query->where('investor_id', Auth::id());
            })
            ->where(function ($query) {
                $query->where(function ($q) {
                    $q->where('type', 'deposit')
                        ->whereHas('depositRequest', function ($q2) {
                            $q2->where('status', 'pending');
                        });
                })->orWhere(function ($q) {
                    $q->where('type', 'withdraw')
                        ->whereHas('withdrawRequest', function ($q2) {
                            $q2->where('status', 'pending');
                        });
                });
            })
            ->count();

           $labels = [];
        $netData = [];

        $currentDate = Carbon::now();

        $investorId = auth('investor')->id();
        // dd($investorId);

        // The total amount of money the user has ever invested.
        // This query was already correct.
        $data['totalInvestment'] = ProjectInvestment::where('investor_id', $investorId)->sum('amount');
        // dd($data['totalInvestment']);

        // Calculates total income by summing up invoices of type 'Project ROI'.
        // type 3 = Project ROI
        $data['totalIncome'] = Invoice::where('investor_id', $investorId)
                                        ->where('type', 3)
                                        ->sum('amount');

        // Calculates income for today from the dedicated ROI tracking table.
        $data['todayIncome'] = ProjectInvestorRoiShowing::where('investor_id', $investorId)
                                                        ->whereDate('counting_date', Carbon::today())
                                                        ->sum('roi_amount');

        // Calculates total withdrawals by summing up invoices of type 'withdraw'.
        // type 2 = withdraw
        $data['totalWithdraw'] = Invoice::where('investor_id', $investorId)
                                        ->where('type', 2)
                                        ->sum('amount');

        // Counts the number of unique projects the user has invested in.
        $data['investedProjectsCount'] = ProjectInvestment::where('investor_id', $investorId)
                                                            ->distinct()
                                                            ->count('project_id');
        $investor = Investor::find(auth()->id());
        $projectIds = ProjectInvestment::where('investor_id', $investorId)
            ->distinct()
            ->pluck('project_id');

        $projects = Project::whereIn('id', $projectIds)->orderBy('id', 'desc')->get();

        return view('investor.dashboard',compact('investments', 'projects', 'investor',
            'transactions','data','latestDeposit','latestWithdraw','totalPending',
            'labels','netData'
        ));
    }
}
