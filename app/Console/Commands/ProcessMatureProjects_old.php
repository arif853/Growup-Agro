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

class ProcessMatureProjectssssssss extends Command
{
    protected $signature = 'projects:process-mature {--debug} {--force} {--project-id=}';
    protected $description = 'Process mature projects by returning capital and total ROI to investors';

    public function handle()
    {
        $today = Carbon::today()->timezone(config('app.timezone'));
        $debug = $this->option('debug');
        $force = $this->option('force');
        $projectId = $this->option('project-id');

        if ($debug) {
            $this->info("=== Mature Projects Processor ===");
            $this->info("Today: " . $today->toDateString());
            $this->info("Timezone: " . config('app.timezone'));
            $this->info("Force mode: " . ($force ? 'ON' : 'OFF'));
            $this->info("Specific project ID: " . ($projectId ?: 'ALL'));
        }

        // Base query
        $query = Project::query();

        if ($projectId) {
            $query->where('id', $projectId);
        } elseif (!$force) {
            $query->where('status', true);
        }

        // Get projects that should be mature today
        $projects = $query->get()
            ->filter(function ($project) use ($today, $debug, $force) {
                $endDate = Carbon::parse($project->project_start_date)
                    ->addDays($project->project_duration_actual);

                $isMature = $endDate->toDateString() === $today->toDateString();

                if ($debug) {
                    $this->info("\nProject ID: {$project->id}");
                    $this->info("Name: {$project->project_name}");
                    $this->info("Start Date: {$project->project_start_date}");
                    $this->info("Duration: {$project->project_duration_actual} days");
                    $this->info("Calculated End Date: {$endDate->toDateString()}");
                    $this->info("Status: " . ($project->status ? 'Active' : 'Inactive'));
                    $this->info("Is mature today? " . ($isMature ? 'YES' : 'NO'));
                }

                return $isMature || $force;
            });

        if ($debug) {
            $this->info("\nFound " . $projects->count() . " mature projects");
        }

        if ($projects->isEmpty()) {
            $this->info("No mature projects found for processing.");
            return 0;
        }

        foreach ($projects as $project) {
            $this->processMatureProject($project, $today, $debug, $force);
        }

        $this->info("\nMature projects processing completed successfully.");
        return 0;
    }

    protected function processMatureProject(Project $project, Carbon $today, bool $debug = false, bool $force = false)
    {
        // Get all investments grouped by investor with sum of amounts
        $investors = ProjectInvestment::where('project_id', $project->id)
            ->when(!$force, function ($query) {
                return $query->where('roi_disbursement', false);
            })
            ->selectRaw('investor_id, SUM(amount) as total_investment, GROUP_CONCAT(id) as investment_ids')
            ->groupBy('investor_id')
            ->get();

        if ($debug) {
            $this->info("\nProcessing Project: {$project->project_name} (ID: {$project->id})");
            $this->info("Found {$investors->count()} investors to process");
        }

        if ($investors->isEmpty()) {
            $this->info("No investments found for project {$project->id}");
            return;
        }

        foreach ($investors as $investor) {
            try {
                DB::transaction(function () use ($investor, $project, $debug) {
                    $wallet = Wallet::where('investor_id', $investor->investor_id)->first();

                    if (!$wallet) {
                        Log::error("Wallet not found for investor {$investor->investor_id}");
                        $this->error("Wallet not found for investor {$investor->investor_id}");
                        return;
                    }

                    if ($debug) {
                        Log::info("Wallet for investor {$investor->investor_id}: {$wallet->balance}");
                        $this->info("\nProcessing Investor ID: {$investor->investor_id}");
                        $this->info("Total Investment: {$investor->total_investment}");
                        $this->info("Current Wallet Balance: {$wallet->balance}");
                    }

                    // Calculate total ROI (already properly calculated in daily ROI)
                    $totalRoi = ProjectInvestorRoiShowing::where('project_id', $project->id)
                        ->where('investor_id', $investor->investor_id)
                        ->sum('roi_amount');

                    if ($debug) {
                        $this->info("Total ROI Calculated: {$totalRoi}");
                    }

                    // Create capital return invoice
                    $capitalInvoice = Invoice::create([
                        'invoice_no' => Invoice::max('invoice_no') + 1 ?? 1,
                        'type' => 8, // capital back
                        'amount' => $investor->total_investment,
                        'investor_id' => $investor->investor_id,
                        'project_id' => $project->id,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    // Return capital (single transaction for total investment)
                    $wallet->balance += $investor->total_investment;
                    $wallet->save();

                    $latestId = WalletTransaction::max('id') ?? 0;
                    $year = date('Y');
                    $month = date('m');
                    $trxId = 'TXN'.$year . $month . str_pad($latestId + 1, 7, '0', STR_PAD_LEFT);

                    $capitalTransaction = WalletTransaction::create([
                        'invoice_no' => $capitalInvoice->invoice_no,
                        'wallet_id' => $wallet->id,
                        'trx_id' => $trxId,
                        'project_id' => $project->id,
                        'invoice_id' => $capitalInvoice->id,
                        'type' => 'project_capital_back_to_wallet',
                        'amount' => $investor->total_investment,
                        'direction' => 'in',
                        'debit_account_id' => 1,
                        'credit_account_id' => 2,
                        'note' => "Capital return from project {$project->project_name}",
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    if ($debug) {
                        $this->info("Capital returned: {$investor->total_investment}");
                        $this->info("New Wallet Balance: {$wallet->balance}");
                        $this->info("Capital Invoice created: #{$capitalInvoice->invoice_no}");
                    }

                    // Send capital return email
                    $investorUser = $wallet->investor;
                    if ($investorUser && $investorUser->email) {
                        $investorUser->notify(new ProjectCapitalRoiReturnNotification(
                            $wallet->investor,
                            null,
                            null,
                            null,
                            $capitalTransaction,
                            'capital_return'
                        ));
                    }

                    // Add ROI if exists (single transaction)
                    if ($totalRoi > 0) {
                        // Create ROI invoice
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

                        $latestId = WalletTransaction::max('id') ?? 0;
                        $year = date('Y');
                        $month = date('m');
                        $trxId = 'TXN'.$year . $month . str_pad($latestId + 1, 7, '0', STR_PAD_LEFT);

                        $roiTransaction = WalletTransaction::create([
                            'invoice_no' => $roiInvoice->invoice_no,
                            'wallet_id' => $wallet->id,
                            'trx_id' => $trxId,
                            'project_id' => $project->id,
                            'invoice_id' => $roiInvoice->id,
                            'type' => 'project_roi',
                            'amount' => $totalRoi,
                            'direction' => 'in',
                            'debit_account_id' => 1,
                            'credit_account_id' => 2,
                            'note' => "Total ROI from project {$project->project_name}",
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);

                        if ($debug) {
                            $this->info("ROI added: {$totalRoi}");
                            $this->info("Final Wallet Balance: {$wallet->balance}");
                            $this->info("ROI Invoice created: #{$roiInvoice->invoice_no}");
                        }

                        // Send ROI return email
                        if ($investorUser && $investorUser->email) {
                            $investorUser->notify(new ProjectCapitalRoiReturnNotification(
                                $wallet->investor,
                                null,
                                null,
                                null,
                                $roiTransaction,
                                'roi_return'
                            ));
                        }
                    }

                    // Mark all investments as processed
                    $investmentIds = explode(',', $investor->investment_ids);
                    ProjectInvestment::whereIn('id', $investmentIds)
                        ->update([
                            'roi_disbursement' => true,
                            'run_roi_calc' => false,
                            'updated_at' => now(),
                        ]);

                    $this->info("Successfully processed investor {$investor->investor_id}");
                });
            } catch (\Exception $e) {
                $this->error("Failed to process investor {$investor->investor_id}: " . $e->getMessage());
                if ($debug) {
                    $this->error("Stack trace: " . $e->getTraceAsString());
                }
            }
        }

        $project->update(['status' => false, 'updated_at' => now()]);

        if ($debug) {
            $this->info("Marked project {$project->id} as completed");
        }
    }
}
