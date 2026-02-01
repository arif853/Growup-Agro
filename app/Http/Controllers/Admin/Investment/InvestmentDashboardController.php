<?php

namespace App\Http\Controllers\Admin\Investment;

use Carbon\Carbon;
use App\Models\Farmer;
use Illuminate\Http\Request;
use App\Models\LoginActivity;
use App\Http\Controllers\Controller;
use App\Models\Admin\Investment\Investor;
use App\Models\Investment\GrowUp\Project;
use App\Models\Investment\GrowUp\BusinessType;
use App\Models\Admin\Investment\DepositRequest;
use App\Services\InvestmentDisbursementService;
use App\Models\Admin\Investment\WithdrawRequest;
use App\Models\Investment\GrowUp\InvestmentType;
use App\Models\Investment\ChartOfAccount\Expense;
use App\Models\Investment\GrowUp\ProjectCategory;
use App\Models\Admin\Investment\WalletTransaction;
use App\Models\Admin\Investment\ProjectDescSecurInfo;
use App\Models\Admin\SystemConfiguration\ProjectSecurityInformation;

class InvestmentDashboardController extends Controller
{
    // public function dashboard(Request $request)
    // {
    //     // Existing data
    //     $loginActivities = LoginActivity::where('guard', 'admin')->orderBy('date_time', 'desc')->get();
    //     $totalProjects = Project::count();
    //     $activeProjects = Project::where('status', 1)->count();
    //     $inactiveProjects = Project::where('status', 0)->count();
    //     $pendingDeposits = DepositRequest::where('status', 'pending')->count();
    //     $pendingWithdraws = WithdrawRequest::where('status', 'pending')->count();

    //     // pending deposit request
    //     $pendingDepositRequest = WalletTransaction::with('depositRequest')
    //         ->where(function($query) {
    //             $query->whereHas('depositRequest', function($q) {
    //                     $q->where('status', 'pending');
    //                 })
    //                 ->where('type', 'deposit');
    //         })
    //         ->orderBy('created_at', 'desc')
    //         ->get();

    //     // pending withdraw request
    //     $pendingWithdrawRequest = WalletTransaction::with('withdrawRequest')
    //         ->where(function($query) {
    //             $query->whereHas('withdrawRequest', function($q) {
    //                     $q->where('status', 'pending');
    //                 })
    //                 ->where('type', 'withdraw');
    //         })
    //         ->orderBy('created_at', 'desc')
    //         ->get();

    //     // project add modal
    //     $businessTypes = BusinessType::where('status', true)->get();
    //     $investmentTypes = InvestmentType::where('status', true)->get();
    //     $projectCategories = ProjectCategory::where('status', true)->get();
    //     $projects = Project::orderBy('id', 'desc')->get();
    //     $projectSecurityInformations = ProjectSecurityInformation::where('status', true)->get();
    //     $projectDescSecurInfos = ProjectDescSecurInfo::all();

    //     // New investment-disbursement data
    //     $year = $request->input('year', date('Y'));

    //     // Get available years from wallet transactions
    //     $availableYears = WalletTransaction::selectRaw('YEAR(created_at) as year')
    //         ->distinct()
    //         ->orderBy('year', 'desc')
    //         ->pluck('year');

    //     if ($availableYears->isEmpty()) {
    //         $availableYears = collect([date('Y')]);
    //     }

    //     // Initialize chart data
    //     $chartData = [
    //         'investment' => array_fill(0, 12, 0),
    //         'disbursement' => array_fill(0, 12, 0)
    //     ];

    //     // Get investment data
    //     $investments = WalletTransaction::where('type', 'investment')
    //         ->whereYear('created_at', $year)
    //         ->selectRaw('MONTH(created_at) as month, SUM(amount) as total')
    //         ->groupBy('month')
    //         ->get();

    //     foreach ($investments as $item) {
    //         $chartData['investment'][$item->month - 1] = $item->total;
    //     }

    //     // Get disbursement data
    //     $disbursements = WalletTransaction::whereIn('type', ['project_roi', 'project_capital_back_to_wallet'])
    //         ->whereYear('created_at', $year)
    //         ->selectRaw('MONTH(created_at) as month, SUM(amount) as total')
    //         ->groupBy('month')
    //         ->get();

    //     foreach ($disbursements as $item) {
    //         $chartData['disbursement'][$item->month - 1] = $item->total;
    //     }

    //     // Get totals
    //     $totals = [
    //         'today_investment' => WalletTransaction::where('type', 'investment')
    //             ->whereDate('created_at', Carbon::today())
    //             ->sum('amount'),

    //         'total_investment' => WalletTransaction::where('type', 'investment')
    //             ->whereYear('created_at', $year)
    //             ->sum('amount'),

    //         'today_disbursement' => WalletTransaction::whereIn('type', ['project_roi', 'project_capital_back_to_wallet'])
    //             ->whereDate('created_at', Carbon::today())
    //             ->sum('amount'),

    //         'total_disbursement' => WalletTransaction::whereIn('type', ['project_roi', 'project_capital_back_to_wallet'])
    //             ->whereYear('created_at', $year)
    //             ->sum('amount')
    //     ];

    //     return view('admin.investment.dashboard', compact(
    //         'loginActivities', 'totalProjects', 'activeProjects', 'inactiveProjects',
    //         'pendingDeposits', 'pendingDepositRequest', 'pendingWithdrawRequest',
    //         'businessTypes', 'investmentTypes', 'projectCategories', 'projects',
    //         'projectSecurityInformations', 'projectDescSecurInfos', 'pendingWithdraws',
    //         'chartData', 'totals', 'availableYears', 'year'
    //     ));
    // }

    protected $disbursementService;

    public function __construct(InvestmentDisbursementService $disbursementService)
    {
        $this->disbursementService = $disbursementService;
    }

    public function dashboard(Request $request)
    {
        // Existing data
        $loginActivities = LoginActivity::where('guard', 'admin')->orderBy('date_time', 'desc')->take(15)->get();
        $totalProjects = Project::count();
        $activeProjects = Project::where('status', 1)->count();
        $inactiveProjects = Project::where('status', 0)->count();
        $pendingDeposits = DepositRequest::where('status', 'pending')->count();
        $pendingWithdraws = WithdrawRequest::where('status', 'pending')->count();
        $totalExpense = Expense::sum('expense_amount');
        $todayExpense = Expense::whereDate('transaction_date', today())->sum('expense_amount');
        $totalInvestors = Investor::count();
        $totalFarmers = Farmer::count();
        $totalDeposit = DepositRequest::where('status', 'approved')->sum('amount');

        // pending deposit request
        $pendingDepositRequest = WalletTransaction::with('depositRequest')
            ->where(function($query) {
                $query->whereHas('depositRequest', function($q) {
                        $q->where('status', 'pending');
                    })
                    ->where('type', 'deposit');
            })
            ->orderBy('created_at', 'desc')
            ->get();

        // pending withdraw request
        $pendingWithdrawRequest = WalletTransaction::with('withdrawRequest')
            ->where(function($query) {
                $query->whereHas('withdrawRequest', function($q) {
                        $q->where('status', 'pending');
                    })
                    ->where('type', 'withdraw');
            })
            ->orderBy('created_at', 'desc')
            ->get();

        // project add modal
        $businessTypes = BusinessType::where('status', true)->get();
        $investmentTypes = InvestmentType::where('status', true)->get();
        $projectCategories = ProjectCategory::where('status', true)->get();
        $projects = Project::orderBy('id', 'desc')->get();
        $projectSecurityInformations = ProjectSecurityInformation::where('status', true)->get();
        $projectDescSecurInfos = ProjectDescSecurInfo::all();

        // Get investment-disbursement data from service
        $disbursementData = $this->disbursementService->getDashboardData($request->input('year'));

        $runningProjects = Project::where('status', 1)->get();

        return view('admin.investment.dashboard', array_merge(
            compact(
                'loginActivities', 'totalProjects', 'activeProjects', 'inactiveProjects',
                'pendingDeposits', 'pendingDepositRequest', 'pendingWithdrawRequest',
                'businessTypes', 'investmentTypes', 'projectCategories', 'projects',
                'projectSecurityInformations', 'projectDescSecurInfos', 'pendingWithdraws',
                'totalExpense','todayExpense','totalProjects','totalInvestors','totalFarmers','totalDeposit',
                'runningProjects'
            ),
            $disbursementData
        ));
    }


}
