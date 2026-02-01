<?php

namespace App\Console\Commands;

use Illuminate\Support\Str;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use App\Models\Investment\GrowUp\Project;
use App\Models\Admin\Investment\ProjectMedia;
use App\Models\Admin\Investment\ProjectDetail;
use App\Models\Investment\GrowUp\BusinessType;
use App\Models\Investment\GrowUp\ProjectCategory;

class MigrateProjects extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:migrate-projects';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Migrates projects, categories, media, and their images from the old database to the new schema and filesystem.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting full project migration...');

        try {
            // It's safer to run migrations on a clean slate.
            $this->info('Disabling foreign key checks and truncating tables...');
            Schema::disableForeignKeyConstraints();

            // Truncate tables to ensure a clean migration
            ProjectCategory::truncate();
            Project::truncate();
            ProjectDetail::truncate();
            ProjectMedia::truncate();
            BusinessType::truncate();

            DB::beginTransaction();

            // --- Step 1: Migrate Mother Projects to Project Categories and create an ID map ---
            $this->info('Migrating project categories...');
            $motherProjectMap = [];
            $oldMotherProjects = DB::connection('mysql_old')->table('project_mothers')->get();

            foreach ($oldMotherProjects as $oldMother) {
                // Migrate the category image
                $newCategoryImagePath = $this->migrateImage($oldMother->image, 'uploads/growup/project_category/images');

                $newCategory = ProjectCategory::create([
                    'project_category_name' => $oldMother->name,
                    'thumbnail_image'       => $newCategoryImagePath, // Use new path
                    'status'                => $oldMother->status,
                    'create_date'           => $oldMother->created_at,
                    'updated_at'            => $oldMother->updated_at,
                ]);
                $motherProjectMap[$oldMother->id] = $newCategory->id;
            }
            $this->info('Project categories migrated successfully.');

            // --- Step 2: Migrate Projects and their related data ---
            $this->info('Migrating main project data...');
            $oldProjects = DB::connection('mysql_old')->table('projects')->get();

            foreach ($oldProjects as $oldProject) {
                $newCategoryId = $motherProjectMap[$oldProject->mother_project_id] ?? null;
                $businessType = !empty($oldProject->business_type) ? BusinessType::firstOrCreate(['name' => $oldProject->business_type], ['status' => 1]) : null;

                // Migrate the main project image
                $newProjectImagePath = $this->migrateImage($oldProject->image, 'uploads/growup/project/images');

                $newProject = new Project();
                $newProject->id                      = $oldProject->id;
                $newProject->image                   = $newProjectImagePath; // Use new path
                $newProject->project_name            = $oldProject->name;
                $newProject->slug                    = Str::slug($oldProject->name) . '-' . $oldProject->id;
                $newProject->project_code            = $oldProject->sl_no;
                $newProject->project_duration_actual = $oldProject->project_duration;
                $newProject->project_duration_viewer = $oldProject->project_duration_text;
                $newProject->project_category_id     = $newCategoryId;
                $newProject->business_type_id        = $businessType->id ?? null;
                $newProject->project_type            = $oldProject->project_type;
                $newProject->can_invest              = 1;
                $newProject->status                  = $oldProject->status;
                $newProject->projected               = $oldProject->projected;
                $newProject->investment_goal         = $oldProject->investment_goal > 0 ? $oldProject->investment_goal : 1;
                $newProject->risk_factor             = (int) $oldProject->risk_factor;
                $newProject->annual_roi              = $oldProject->roi;
                $newProject->investor_roi            = $oldProject->investor_roi;
                $newProject->project_start_date      = $oldProject->start_date;
                $newProject->project_end_date        = $oldProject->end_date;
                $newProject->roi_start_date          = $oldProject->roi_start_date;
                $newProject->created_at              = $oldProject->created_at;
                $newProject->updated_at              = $oldProject->updated_at;
                $newProject->project_short_name      = null;
                $newProject->project_area            = null;
                $newProject->investment_type_id      = $oldProject->project_type;
                $newProject->min_investment_amount   = $oldProject->amount_unit;
                $newProject->repayment_per_year      = 1;
                $newProject->investment_opportunity_days = $oldProject->can_invest_from_start_date;
                $newProject->save();

                $this->line("  -> Migrated project: {$newProject->project_name}");

                if (!empty($oldProject->description)) {
                    ProjectDetail::create(['project_id' => $oldProject->id, 'project_overview' => $oldProject->description]);
                }

                // Migrate Project Videos
                $oldVideos = DB::connection('mysql_old')->table('project_videos')->where('project_id', $oldProject->id)->get();
                foreach ($oldVideos as $oldVideo) {
                    ProjectMedia::create(['project_id' => $oldProject->id, 'media_type' => 'video', 'youtube_embed_link' => $oldVideo->embed_info, 'meta_description' => $oldProject->meta_description, 'status' => $oldVideo->status]);
                }

                // Migrate additional Project Images
                $oldImages = DB::connection('mysql_old')->table('project_images')->where('porject_id', $oldProject->id)->get();
                foreach ($oldImages as $oldImage) {
                    $newExtraImagePath = $this->migrateImage($oldImage->image, 'uploads/growup/project/images');
                    ProjectMedia::create(['project_id' => $oldProject->id, 'media_type' => 'image', 'image_url' => $newExtraImagePath, 'status' => $oldImage->status]);
                }
            }

            DB::commit();
            $this->info('Project migration completed successfully!');
            return 0;

        } catch (\Exception $e) {
            DB::rollBack();
            $this->error('An error occurred during project migration: ' . $e->getMessage());
            $this->error('On line: ' . $e->getLine() . ' in ' . $e->getFile());
            return 1;
        } finally {
            Schema::enableForeignKeyConstraints();
            $this->info('Foreign key checks re-enabled.');
        }
    }

    /**
     * Moves an image file from the old public path to the new storage path.
     *
     * @param string|null $oldImagePath The path from the old database (e.g., /public/images/projects/file.jpg)
     * @param string $newDirectory The new directory within `storage/app/public` (e.g., uploads/growup/project/images)
     * @return string|null The new path to store in the database, or null if the file doesn't exist.
     */
    private function migrateImage($oldImagePath, $newDirectory)
    {
        if (empty($oldImagePath)) {
            return null;
        }

        // Clean up the old path to be relative to the 'public' directory
        $cleanOldPath = ltrim(str_replace('/public/', '', $oldImagePath), '/');
        $sourceFullPath = public_path($cleanOldPath);

        if (!File::exists($sourceFullPath)) {
            $this->warn("Source image not found, skipping: " . $sourceFullPath);
            return null; // Return null if the source file doesn't exist
        }

        try {
            // Generate a new unique name for the file
            $extension = File::extension($sourceFullPath);
            $newFileName = uniqid() . '.' . $extension;

            // Define the new path relative to the public disk's root
            $newDbPath = $newDirectory . '/' . $newFileName;

            // Use the Storage facade to copy the file to the new location (storage/app/public/...)
            Storage::disk('public')->put($newDbPath, File::get($sourceFullPath));

            // Return the path that should be stored in the database
            return $newDbPath;
        } catch (\Exception $e) {
            $this->error("Could not migrate image '{$oldImagePath}': " . $e->getMessage());
            return null;
        }
    }
}
