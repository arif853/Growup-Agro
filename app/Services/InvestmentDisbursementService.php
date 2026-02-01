<?php

namespace App\Services;

use Carbon\Carbon;
use App\Models\Admin\Investment\WalletTransaction;

class InvestmentDisbursementService
{
    public function getDashboardData(int $selectedYear = null)
    {
        $year = $selectedYear ?? date('Y');

        return [
            'year' => $year,
            'availableYears' => $this->getAvailableYears(),
            'chartData' => $this->getChartData($year),
            'totals' => $this->getTotals($year)
        ];
    }

    protected function getAvailableYears()
    {
        return WalletTransaction::selectRaw('YEAR(created_at) as year')
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year')
            ->toArray();
    }

    protected function getChartData(int $year)
    {
        $data = [
            'investment' => array_fill(0, 12, 0),
            'disbursement' => array_fill(0, 12, 0)
        ];

        // Get investment data
        $investments = WalletTransaction::where('type', 'investment')
            ->whereYear('created_at', $year)
            ->selectRaw('MONTH(created_at) as month, SUM(amount) as total')
            ->groupBy('month')
            ->get();

        foreach ($investments as $item) {
            $data['investment'][$item->month - 1] = $item->total;
        }

        // Get disbursement data
        $disbursements = WalletTransaction::whereIn('type', ['project_roi', 'project_capital_back_to_wallet'])
            ->whereYear('created_at', $year)
            ->selectRaw('MONTH(created_at) as month, SUM(amount) as total')
            ->groupBy('month')
            ->get();

        foreach ($disbursements as $item) {
            $data['disbursement'][$item->month - 1] = $item->total;
        }

        return $data;
    }

    protected function getTotals(int $year)
    {
        return [
            'today_investment' => WalletTransaction::where('type', 'investment')
                ->whereDate('created_at', Carbon::today())
                ->sum('amount'),

            'total_investment' => WalletTransaction::where('type', 'investment')
                ->whereYear('created_at', $year)
                ->sum('amount'),

            'today_disbursement' => WalletTransaction::whereIn('type', ['project_roi', 'project_capital_back_to_wallet'])
                ->whereDate('created_at', Carbon::today())
                ->sum('amount'),

            'total_disbursement' => WalletTransaction::whereIn('type', ['project_roi', 'project_capital_back_to_wallet'])
                ->whereYear('created_at', $year)
                ->sum('amount')
        ];
    }
}
