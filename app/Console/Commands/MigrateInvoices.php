<?php

namespace App\Console\Commands;

use App\Models\Invoice;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\Admin\Investment\Investor;
use App\Models\Investment\GrowUp\ProjectInvestment;
use App\Models\Investment\GrowUp\Project;

class MigrateInvoices extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:migrate-invoices';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Migrates invoices from the old database to the new schema.';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Starting invoice migration...');

        DB::beginTransaction();
        try {
            // Truncate the table for a clean, re-runnable migration
            $this->info('Truncating new invoices table...');
            Invoice::truncate();

            // Get all invoices from the old database
            $oldInvoices = DB::connection('mysql_old')->table('invoices')->get();

            if ($oldInvoices->isEmpty()) {
                $this->warn('No invoices found in the old database. Exiting.');
                DB::rollBack();
                return 0;
            }

            foreach ($oldInvoices as $oldInvoice) {
                // --- Data Integrity Check ---
                // Before creating the invoice, ensure its related records exist in the new database.
                if ($oldInvoice->project_id && !Project::where('id', $oldInvoice->project_id)->exists()) {
                    $this->warn("Skipping invoice #{$oldInvoice->invoice_no}: Project with old ID {$oldInvoice->project_id} not found.");
                    continue;
                }
                if ($oldInvoice->investor_id && !Investor::where('id', $oldInvoice->investor_id)->exists()) {
                    $this->warn("Skipping invoice #{$oldInvoice->invoice_no}: Investor with old ID {$oldInvoice->investor_id} not found.");
                    continue;
                }
                if ($oldInvoice->investment_id && !ProjectInvestment::where('id', $oldInvoice->investment_id)->exists()) {
                    $this->warn("Skipping invoice #{$oldInvoice->invoice_no}: Investment with old ID {$oldInvoice->investment_id} not found.");
                    continue;
                }

                // --- Create the new invoice record ---
                // The fields are identical, so we can map them directly.
                // A new auto-incrementing ID will be assigned.
                $newInvoice = new Invoice();
                $newInvoice->id                 = $oldInvoice->id;
                $newInvoice->invoice_no        = $oldInvoice->invoice_no;
                $newInvoice->type              = $oldInvoice->type;
                $newInvoice->amount            = $oldInvoice->amount;
                $newInvoice->investor_id       = $oldInvoice->investor_id;
                $newInvoice->project_id        = $oldInvoice->project_id;
                $newInvoice->investment_id     = $oldInvoice->investment_id;
                $newInvoice->farmer_id         = $oldInvoice->farmer_id;
                $newInvoice->property_order_id = $oldInvoice->property_order_id;
                $newInvoice->created_at        = $oldInvoice->created_at;
                $newInvoice->updated_at        = $oldInvoice->updated_at;

                $newInvoice->save();
                $this->info("invoice #{$oldInvoice->invoice_no}: Investment with old ID {$oldInvoice->investment_id} migrated.");
            }

            $this->info(count($oldInvoices) . ' invoices migrated.');

            DB::commit();
            $this->info('Invoice migration completed successfully!');
            return 0;

        } catch (\Exception $e) {
            DB::rollBack();
            $this->error('An error occurred during invoice migration: ' . $e->getMessage());
            $this->error('On line: ' . $e->getLine() . ' in ' . $e->getFile());
            return 1;
        }
    }
}
