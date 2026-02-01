<?php

namespace App\Console\Commands;

use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\Admin\Investment\Investor;
use App\Models\Investment\GrowUp\Project;
use App\Models\Admin\Investment\ProjectInvestorRoiShowing;

class MigrateRoiShowings extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:migrate-roi-showings';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Migrates project investor ROI showings from the old database to the new schema.';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Starting project investor ROI showing migration...');

        DB::beginTransaction();
        try {
            // Truncate the table for a clean, re-runnable migration
            $this->info('Truncating new project_investor_roi_showings table...');
            ProjectInvestorRoiShowing::truncate();

            $today = date('Y-m-d');

            // Get all records from the old database that meet the criteria BEFORE the loop
            $oldRoiShowings = DB::connection('mysql_old')
                                ->table('project_investor_roi_showing')
                                ->where('counting_date', '<=', $today)
                                ->get();

            if ($oldRoiShowings->isEmpty()) {
                $this->warn('No ROI showings found in the old database with counting dates up to today. Exiting.');
                DB::rollBack();
                return 0;
            }

            foreach ($oldRoiShowings as $oldRoiShowing) {
                // --- Data Integrity Check ---
                // Ensure the corresponding Project and Investor exist in the new database.
                if (!Project::where('id', $oldRoiShowing->project_id)->exists()) {
                    $this->warn("Skipping ROI showing: Project with old ID {$oldRoiShowing->project_id} not found.");
                    continue;
                }
                if (!Investor::where('id', $oldRoiShowing->investor_id)->exists()) {
                    $this->warn("Skipping ROI showing: Investor with old ID {$oldRoiShowing->investor_id} not found.");
                    continue;
                }
                // --- Check project end date ---
                $project = Project::find($oldRoiShowing->project_id);

                $paidAt = null;
                if ($project->project_end_date && now()->greaterThanOrEqualTo($project->project_end_date)) {
                    $paidAt = now();
                }

                // Merge paid_at into the record
                $oldRoiShowing = (object) array_merge((array) $oldRoiShowing, [
                    'paid_at' => $paidAt,
                ]);
                // Since the columns are identical, we can cast the old object to an array and create the new record.
                ProjectInvestorRoiShowing::create((array) $oldRoiShowing);
                $this->info("Created ROI showing for Project ID {$oldRoiShowing->project_id} and Investor ID {$oldRoiShowing->investor_id}");
            }

            $this->info(count($oldRoiShowings) . ' ROI showings migrated.');

            DB::commit();
            $this->info('Project investor ROI showing migration completed successfully!');
            return 0;

        } catch (Exception $e) {
            DB::rollBack();
            $this->error('An error occurred during ROI showing migration: ' . $e->getMessage());
            $this->error('On line: ' . $e->getLine() . ' in ' . $e->getFile());
            return 1;
        }
    }
}
