<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use App\Models\Investment\GrowUp\Project;
use App\Models\Investment\GrowUp\ProjectInvestment;
use App\Models\Admin\Investment\ProjectInvestorRoiShowing;

class CalculateDailyRoi extends Command
{
    protected $signature = 'roi:calculate-daily {--debug}';
    protected $description = 'Calculate and store daily ROI for active projects';

    public function handle()
    {
        // Use a Carbon object throughout for consistent and safe date comparisons.
        $today = Carbon::today()->timezone(config('app.timezone'));
        $debug = $this->option('debug');

        if ($debug) {
            $this->info("=== Daily ROI Calculator ===");
            $this->info("Processing for date: " . $today->toDateString());
        }

        // --- SIMPLIFIED AND CORRECTED QUERY ---
        $projects = Project::whereDate('roi_start_date', '<=', $today)
            ->whereDate('project_end_date', '>=', $today)
            ->get();

        if ($debug) {
            $this->info("Found " . $projects->count() . " active projects for ROI calculation.");
            $this->table(
                ['ID', 'Name', 'ROI Start', 'Project End', 'Duration (Days)'],
                $projects->map(fn($p) => [$p->id, $p->project_name, $p->roi_start_date, $p->project_end_date, $p->project_duration_actual])
            );
        }

        if($projects->isEmpty()) {
            $this->info('No active projects require daily ROI calculation today.');
            return 0;
        }

        foreach ($projects as $project) {
            $this->calculateProjectRoi($project, $today, $debug);
        }

        $this->info('Daily ROI calculation completed successfully.');
        Log::info('Daily ROI calculation completed successfully.');
        return 0;
    }

    /**
     * Calculate and store the daily ROI for a single project.
     *
     * @param Project $project
     * @param Carbon $today
     * @param bool $debug
     */
    protected function calculateProjectRoi(Project $project, Carbon $today, bool $debug = false)
    {
        if ($debug) {
            $this->info("\n--- Processing Project: {$project->project_name} (ID: {$project->id}) ---");
        }

        // --- ROBUSTNESS CHECK ---
        if (empty($project->project_duration_actual) || !is_numeric($project->project_duration_actual) || $project->project_duration_actual <= 0) {
            $this->error("Project ID {$project->id} has an invalid duration ({$project->project_duration_actual}). Skipping ROI calculation.");
            Log::error("Project ID {$project->id} has an invalid duration. Skipping ROI calculation.");
            return;
        }

        // Get all active investments for the project, grouped by investor.
        $investors = ProjectInvestment::where('project_id', $project->id)
            ->where('run_roi_calc', true)
            ->whereDate('investment_date', '<=', $today->toDateString()) // Ensure the investment was made on or before today
            ->groupBy('investor_id')
            ->selectRaw('investor_id, SUM(amount) as total_investment')
            ->get();

        if ($investors->isEmpty()) {
            if ($debug) $this->warn("No active investments found for this project today.");
            return;
        }

        if ($debug) {
            $this->info("Found {$investors->count()} investors with active investments.");
        }

        foreach ($investors as $investor) {
            $existingRoi = ProjectInvestorRoiShowing::where('project_id', $project->id)
                ->where('investor_id', $investor->investor_id)
                ->whereDate('counting_date', $today->toDateString())
                ->first();

            if ($existingRoi) {
                if ($debug) $this->warn("ROI already exists for investor {$investor->investor_id} on {$today->toDateString()}. Skipping.");
                continue;
            }

            // --- DAILY ROI CALCULATION ---
            $totalRoiPercentage = $project->annual_roi;
            $investmentDays = $project->project_duration_actual;
            $dailyRoi = ($investor->total_investment * ($totalRoiPercentage/12) / (100 * 30));

            if ($debug) {
                $this->info("Calculating for investor {$investor->investor_id}:");
                $this->line("  - Total Investment: {$investor->total_investment}");
                $this->line("  - Total ROI %: {$totalRoiPercentage}");
                $this->line("  - Investment Days: {$investmentDays}");
                $this->line("  - Calculated Daily ROI: {$dailyRoi}");
            }

            $record = ProjectInvestorRoiShowing::create([
                'project_id' => $project->id,
                'investor_id' => $investor->investor_id,
                'roi_amount' => $dailyRoi,
                'counting_date' => $today->toDateString(),
            ]);

            if ($debug) {
                $this->info("Successfully created ROI record ID: {$record->id} for investor {$investor->investor_id}");
            }
        }
    }
}
