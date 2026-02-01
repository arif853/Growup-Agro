<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\Admin\Investment\Investor;
use App\Models\Investment\GrowUp\Project;
use App\Models\Investment\GrowUp\ProjectInvestment;

class MigrateProjectInvestments extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:migrate-investments';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Migrates project investments from the old database to the new schema.';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Starting project investment migration...');

        DB::beginTransaction();
        try {
            // Truncate the table for a clean, re-runnable migration
            $this->info('Truncating new project_investments table...');
            ProjectInvestment::truncate();

            // Get all investments from the old database
            $oldInvestments = DB::connection('mysql_old')->table('project_investments')->get();

            if ($oldInvestments->isEmpty()) {
                $this->warn('No project investments found in the old database. Exiting.');
                DB::rollBack();
                return 0;
            }

            foreach ($oldInvestments as $oldInvestment) {
                // --- Data Integrity Check ---
                // Ensure the corresponding Project and Investor exist in the new database before creating the investment record.
                $projectExists = Project::where('id', $oldInvestment->project_id)->exists();
                $investorExists = Investor::where('id', $oldInvestment->investor_id)->exists();

                if (!$projectExists) {
                    $this->warn("Skipping investment: Project with old ID {$oldInvestment->project_id} not found in the new database.");
                    continue;
                }

                if (!$investorExists) {
                    $this->warn("Skipping investment: Investor with old ID {$oldInvestment->investor_id} not found in the new database.");
                    continue;
                }

                $project = Project::find($oldInvestment->project_id);

                if($project->project_end_date && now()->greaterThanOrEqualTo($project->project_end_date)) {
                    $oldInvestment->roi_disbursement = true;
                    $oldInvestment->run_roi_calc = false;
                }
                // --- Create the new investment record ---
                $investment = new ProjectInvestment();
                $investment->id               = $oldInvestment->id;
                $investment->project_id       = $oldInvestment->project_id;
                $investment->investor_id      = $oldInvestment->investor_id;
                $investment->amount           = $oldInvestment->amount;
                $investment->investment_date  = $oldInvestment->investment_date;
                $investment->invoice_no       = $oldInvestment->invoice_no;
                $investment->investment_media = $oldInvestment->investment_media;
                $investment->roi_disbursement = $oldInvestment->roi_disbursement;
                $investment->run_roi_calc     = $oldInvestment->run_roi_calc;
                $investment->save();

                $this->info( '-> Invested project: '. $oldInvestment->project_id . ' project investments migrated.');
            }
            $this->info(count($oldInvestments) . ' project investments migrated.');

            DB::commit();
            $this->info('Project investment migration completed successfully!');
            return 0;

        } catch (\Exception $e) {
            DB::rollBack();
            $this->error('An error occurred during project investment migration: ' . $e->getMessage());
            $this->error('On line: ' . $e->getLine() . ' in ' . $e->getFile());
            return 1;
        }
    }
}
