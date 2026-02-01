<?php

namespace App\Console\Commands;

use App\Models\Invoice;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\Admin\Investment\Investor;
use App\Models\Admin\Investment\WithdrawRequest;

class MigrateWithdrawRequests extends Command
{
        /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:migrate-withdraw-requests';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Migrates old wallet withdraw requests to the new schema, preserving all data.';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Starting wallet withdraw request migration...');

        DB::beginTransaction();
        try {
            // Truncate the table for a clean, re-runnable migration
            $this->info('Truncating new withdraw_requests table...');
            WithdrawRequest::truncate();

            // Get all withdraw requests from the old database
            $oldRequests = DB::connection('mysql_old')->table('wallet_withdraw_requests')->get();

            if ($oldRequests->isEmpty()) {
                $this->warn('No withdraw requests found in the old database. Exiting.');
                DB::rollBack();
                return 0;
            }

            foreach ($oldRequests as $oldRequest) {
                // --- Data Integrity Check ---
                if (!Investor::where('id', $oldRequest->investor_id)->exists()) {
                    $this->warn("Skipping withdraw request for investor ID {$oldRequest->investor_id}: Investor not found in new database.");
                    continue;
                }

                // --- Sanitize and Validate Enum Data ---
                $validMobileMediaOptions = ['bkash', 'nagad', 'rocket'];
                $cleanedMobileMedia = strtolower(trim($oldRequest->send_money_mobile_media ?? ''));

                // --- Create the new withdraw request record manually ---
                $newRequest = new WithdrawRequest();
                $newRequest->id                      = $oldRequest->id;
                $newRequest->investor_id             = $oldRequest->investor_id;
                $newRequest->amount                  = $oldRequest->amount;
                $newRequest->withdraw_media          = $oldRequest->withdraw_media;
                $newRequest->send_money_at           = $oldRequest->send_money_at;
                $newRequest->send_money_mob_number   = $oldRequest->send_money_mob_number;
                $newRequest->send_money_mobile_media = in_array($cleanedMobileMedia, $validMobileMediaOptions) ? $cleanedMobileMedia : null;
                $newRequest->send_money_bank_info    = $oldRequest->send_money_bank_info;
                $newRequest->created_at              = $oldRequest->created_at;
                $newRequest->updated_at              = $oldRequest->updated_at;
                $newRequest->taken                   = 0;

                $rand3 = str_pad((string) random_int(0, 999), 3, '0', STR_PAD_LEFT);
                $invoiceNo = 'WR-' . $newRequest->id . '-' . $rand3;

                $newRequest->invoice_no = $invoiceNo;

                // --- Map Status and actioned_by ---
                switch ((int) $oldRequest->status) {
                    case 1:
                        $newRequest->status = 'approved';
                        $newRequest->actioned_by = 1; // Default to admin user ID 1
                        break;
                    case 0:
                        $newRequest->status = 'pending';
                        $newRequest->actioned_by = null;
                        break;
                    default:
                        $newRequest->status = 'pending';
                        $newRequest->actioned_by = null;
                        break;
                }

                // --- Construct note to preserve extra old data ---
                $noteParts = ['Withdraw Requested'];
                $this->addNotePart($noteParts, 'Old Farmer ID', $oldRequest->farmer_id);
                $newRequest->note = implode(' | ', $noteParts);

                $newRequest->save();

                // ==========================================================
                // == NEW: Create a corresponding invoice for the withdraw ==
                // ==========================================================
                $invoice = new Invoice();
                $invoice->invoice_no = $newRequest->invoice_no; // Reuse the same invoice number
                $invoice->type = 2;
                $invoice->amount = $newRequest->amount;
                $invoice->investor_id = $newRequest->investor_id;
                $invoice->withdraw_request_id = $newRequest->id; // Link to the WithdrawRequest
                $invoice->created_at = $newRequest->created_at;
                $invoice->updated_at = $newRequest->updated_at;
                $invoice->save();
                // ==========================================================
            }

            $this->info(count($oldRequests) . ' withdraw requests migrated.');

            DB::commit();
            $this->info('Withdraw request migration completed successfully!');
            return 0;

        } catch (\Exception $e) {
            DB::rollBack();
            $this->error('An error occurred during withdraw request migration: ' . $e->getMessage());
            $this->error('On line: ' . $e->getLine() . ' in ' . $e->getFile());
            return 1;
        }
    }

    /**
     * Safely adds a part to the note, converting arrays/objects to JSON.
     *
     * @param array $noteParts
     * @param string $label
     * @param mixed $value
     * @return void
     */
    private function addNotePart(array &$noteParts, string $label, $value): void
    {
        if (empty($value)) {
            return;
        }

        $processedValue = $value;
        if (is_array($value) || is_object($value)) {
            $processedValue = json_encode($value);
        }

        $noteParts[] = "$label: " . $processedValue;
    }
}
