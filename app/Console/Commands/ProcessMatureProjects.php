<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use App\Models\Invoice;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\Admin\Investment\Wallet;
use App\Models\Investment\GrowUp\Project;
use Illuminate\Support\Facades\Mail;
use App\Models\Admin\Investment\WalletTransaction;
use App\Models\Investment\GrowUp\ProjectInvestment;
use App\Models\Admin\Investment\ProjectInvestorRoiShowing;
use App\Notifications\ProjectCapitalRoiReturnNotification;
use Illuminate\Support\Facades\Log;

class ProcessMatureProjects extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'projects:process-mature {--debug} {--force} {--project-id=}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Process mature projects and cyclical ROI for long-term projects.';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $today = Carbon::today()->timezone(config('app.timezone'));
        $debug = $this->option('debug');
        $force = $this->option('force');
        $projectId = $this->option('project-id');

        if ($debug) {
            $this->info("=== Mature & Long-term Projects Processor ===");
            $this->info("Today: " . $today->toDateString());
            $this->info("Timezone: " . config('app.timezone'));
            $this->info("Force mode: " . ($force ? 'ON' : 'OFF'));
            $this->info("Specific project ID: " . ($projectId ?: 'ALL'));
        }

        $query = Project::query();

        if ($projectId) {
            $query->where('id', $projectId);
        } elseif (!$force) {
            $query->where('status', true);
        }

        $projects = $query->get();

        if ($debug) {
            $this->info("\nFound " . $projects->count() . " active or specified projects to check.");
        }

        if ($projects->isEmpty()) {
            $this->info("No projects found for processing.");
            return 0;
        }

        foreach ($projects as $project) {
            if ($project->is_long_term) {
                $this->processLongTermProject($project, $today, $debug, $force);
            } else {
                $this->processStandardProject($project, $today, $debug, $force);
            }
        }

        $this->info("\nProjects processing completed successfully.");
        Log::info("Projects processing completed successfully.");
        return 0;
    }

    /**
     * Process standard projects that mature on a specific date.
     */
    protected function processStandardProject(Project $project, Carbon $today, bool $debug, bool $force)
    {
        $endDate = Carbon::parse($project->project_end_date);

        // --- LOGIC CORRECTION ---
        // A project is considered mature for payout ON its end date.
        // This assumes the daily ROI for this date has already been calculated by `roi:calculate-daily`.
        $isMatureToday = $endDate->isSameDay($today);

        if ($debug) {
            $this->info("\n[Standard Project] Checking Project ID: {$project->id} ({$project->project_name})");
            $this->info("End Date: {$endDate->toDateString()}");
            $this->info("Is mature today? " . ($isMatureToday ? 'YES' : 'NO'));
        }

        if ($isMatureToday || $force) {
            $this->processMatureProject($project, $today, $debug, $force);
        }
    }

    /**
     * Process long-term projects based on their ROI cycle.
     */
    protected function processLongTermProject(Project $project, Carbon $today, bool $debug, bool $force)
    {
        $startDate = Carbon::parse($project->project_start_date);
        $endDate = Carbon::parse($project->project_end_date);

        if ($debug) {
            $this->info("\n[Long-term Project] Checking Project ID: {$project->id} ({$project->project_name})");
            $this->info("ROI Cycle: {$project->roi_cycle} months. Start: {$startDate->toDateString()}, End: {$endDate->toDateString()}");
        }

        // --- LOGIC CORRECTION ---
        // Check if the project is fully mature today (its official end date).
        if ($endDate->isSameDay($today) || ($force && !$project->status)) {
            if ($debug) $this->info("Project is fully mature. Processing final capital and ROI return.");
            $this->processMatureProject($project, $today, $debug, $force, true); // Final run
            return;
        }

        // Check for cyclical ROI disbursement (this logic remains correct).
        $monthsSinceStart = $startDate->diffInMonths($today);
        if (
            $monthsSinceStart > 0 &&
            $monthsSinceStart % $project->roi_cycle === 0 &&
            $startDate->day === $today->day
        ) {
            if ($debug) $this->info("ROI cycle hit. Processing cyclical ROI for month {$monthsSinceStart}.");
            $this->processCyclicalRoi($project, $today, $debug, $force);
        } elseif ($debug) {
            $this->info("Not an ROI disbursement day. Months since start: {$monthsSinceStart}.");
        }
    }

    /**
     * Handles the processing of a fully matured project (standard or long-term final run).
     */
    protected function processMatureProject(Project $project, Carbon $today, bool $debug, bool $force, bool $isFinalRun = false)
    {
        $investors = ProjectInvestment::where('project_id', $project->id)
            ->when($force, function ($query) {
                return $query->where('roi_disbursement', false);
            })
            ->selectRaw('investor_id, SUM(amount) as total_investment, GROUP_CONCAT(id) as investment_ids')
            ->groupBy('investor_id')
            ->get();

        if ($debug) {
            $this->info("\nProcessing Full Maturity: {$project->project_name} (ID: {$project->id})");
            $this->info("Found {$investors->count()} investors to process for final payout.");
        }

        if ($investors->isEmpty()) {
            $this->info("No investments requiring final processing found for project {$project->id}");
        }

        foreach ($investors as $investor) {
            try {
                DB::transaction(function () use ($investor, $project, $debug) {
                    $wallet = Wallet::where('investor_id', $investor->investor_id)->firstOrFail();
                    if ($debug) {
                        $this->info("\nProcessing Investor ID: {$investor->investor_id} | Total Investment: {$investor->total_investment}");
                    }

                    $this->returnCapitalToInvestor($wallet, $investor, $project, $debug);
                    $this->returnRoiToInvestor($wallet, $investor, $project, $debug, true);

                    $investmentIds = explode(',', $investor->investment_ids);
                    ProjectInvestment::whereIn('id', $investmentIds)->update([
                        'roi_disbursement' => true,
                        'run_roi_calc' => false,
                        'updated_at' => now(),
                    ]);
                    $this->info("Successfully processed final return for investor {$investor->investor_id}");
                    Log::info("Successfully processed final return for investor {$investor->investor_id}");
                });
            } catch (\Exception $e) {
                $this->error("Failed to process investor {$investor->investor_id} for final return: " . $e->getMessage());
                Log::error("Failed to process investor {$investor->investor_id} for final return: " . $e->getMessage(), ['exception' => $e]);
            }
        }

        $project->update(['status' => false, 'updated_at' => now()]);
        if ($debug) $this->info("Marked project {$project->id} as completed.");
    }

    /**
     * Process cyclical ROI for long-term projects.
     */
    protected function processCyclicalRoi(Project $project, Carbon $today, bool $debug, bool $force)
    {
        $investors = ProjectInvestment::where('project_id', $project->id)
            ->where('run_roi_calc', true)
            ->selectRaw('investor_id')
            ->groupBy('investor_id')
            ->get();

        if ($debug) {
            $this->info("\nProcessing Cyclical ROI for {$project->project_name} (ID: {$project->id})");
            $this->info("Found {$investors->count()} investors for cyclical ROI payout.");
        }

        foreach ($investors as $investor) {
            try {
                DB::transaction(function () use ($investor, $project, $debug) {
                    $wallet = Wallet::where('investor_id', $investor->investor_id)->firstOrFail();
                    $this->returnRoiToInvestor($wallet, $investor, $project, $debug, false);
                });
            } catch (\Exception $e) {
                $this->error("Failed to process cyclical ROI for investor {$investor->investor_id}: " . $e->getMessage());
                Log::error("Failed to process cyclical ROI for investor {$investor->investor_id}: " . $e->getMessage(), ['exception' => $e]);
            }
        }
    }

    /**
     * Helper function to return capital to an investor's wallet.
     */
    protected function returnCapitalToInvestor(Wallet $wallet, $investor, Project $project, bool $debug)
    {
        if ($investor->total_investment <= 0) return;

        $capitalInvoice = Invoice::create([
            'invoice_no' => Invoice::max('invoice_no') + 1 ?? 1,
            'type' => 8, // capital back
            'amount' => $investor->total_investment,
            'investor_id' => $investor->investor_id,
            'project_id' => $project->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $wallet->balance += $investor->total_investment;
        $wallet->save();

        $capitalTransaction = $this->createWalletTransaction($wallet, $project, $capitalInvoice, 'project_capital_back_to_wallet', $investor->total_investment, "Capital return from project {$project->project_name}");

        if ($debug) {
            $this->info("Capital returned: {$investor->total_investment} | New Wallet Balance: {$wallet->balance}");
        }

        $investorUser = $wallet->investor;
        if ($investorUser && $investorUser->email) {
            // $investorUser->notify(new ProjectCapitalRoiReturnNotification($investorUser, null, null, null, $capitalTransaction, 'capital_return'));
        }

    }

    /**
     * Helper function to calculate and return ROI.
     */
    protected function returnRoiToInvestor(Wallet $wallet, $investor, Project $project, bool $debug, bool $isFinalOrStandard)
    {
        $roiQuery = ProjectInvestorRoiShowing::where('project_id', $project->id)
            ->where('investor_id', $investor->investor_id)
            ->whereNull('paid_at');

        $roiUpdateQuery = clone $roiQuery;

        $totalRoi = $roiQuery->sum('roi_amount');

        if ($totalRoi <= 0) {
            if ($debug) $this->info("No new ROI to disburse for investor {$investor->investor_id}.");
            return;
        }

        if ($debug) $this->info("Total new ROI to be paid: {$totalRoi}");

        $rand3 = str_pad((string) random_int(0, 999), 3, '0', STR_PAD_LEFT);
        $month = date('m');
        $year = date('y');
        $invoiceNo = 'WR-' . $year . $month . '-' . $rand3;

        $existingInvoice = Invoice::where('invoice_no', $invoiceNo)->first();
        if ($existingInvoice) {
            $rand3 = str_pad((string) random_int(0, 999), 3, '0', STR_PAD_LEFT);
            $invoiceNo = 'WR-' . $year . $month . '-' . $rand3;
        }

        $roiInvoice = Invoice::create([
            'invoice_no' => Invoice::max('invoice_no') + 1 ?? 1,
            'type' => 3, // roi
            'amount' => $totalRoi,
            'investor_id' => $investor->investor_id,
            'project_id' => $project->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $wallet->balance += $totalRoi;
        $wallet->save();

        $roiTransaction = $this->createWalletTransaction($wallet, $project, $roiInvoice, 'project_roi', $totalRoi, "ROI from project {$project->project_name}");

        $roiUpdateQuery->update(['paid_at' => now()]);

        if ($debug) {
            $this->info("ROI added: {$totalRoi} | Final Wallet Balance: {$wallet->balance}");
        }

        $investorUser = $wallet->investor;
        if ($investorUser && $investorUser->email) {
            // $investorUser->notify(new ProjectCapitalRoiReturnNotification($investorUser, null, null, null, $roiTransaction, 'roi_return'));
        }
    }

    /**
     * Helper to create a wallet transaction to reduce code duplication.
     */
    protected function createWalletTransaction(Wallet $wallet, Project $project, Invoice $invoice, string $type, float $amount, string $note): WalletTransaction
    {
        $latestId = WalletTransaction::max('id') ?? 0;
        $year = date('Y');
        $month = date('m');
        $trxId = 'TXN'.$year . $month . str_pad($latestId + 1, 7, '0', STR_PAD_LEFT);

        return WalletTransaction::create([
            'invoice_no' => $invoice->invoice_no,
            'wallet_id' => $wallet->id,
            'trx_id' => $trxId,
            'project_id' => $project->id,
            'invoice_id' => $invoice->id,
            'type' => $type,
            'amount' => $amount,
            'direction' => 'in',
            'debit_account_id' => 1,
            'credit_account_id' => 2,
            'note' => $note,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
