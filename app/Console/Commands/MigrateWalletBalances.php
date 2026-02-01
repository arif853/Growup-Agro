<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\Admin\Investment\Wallet;
use App\Models\Admin\Investment\Investor;

class MigrateWalletBalances extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:migrate-wallet-balances';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Updates wallet balances in the new database from the old wallet table.';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Starting wallet balance update migration...');

        // This command assumes that the main investor migration has already been run,
        // which creates an empty wallet for each investor.

        DB::beginTransaction();
        try {
            // Get all wallet records from the old database
            $oldWallets = DB::connection('mysql_old')->table('wallet')->get();

            if ($oldWallets->isEmpty()) {
                $this->warn('No wallet records found in the old database. Exiting.');
                DB::rollBack();
                return 0;
            }

            foreach ($oldWallets as $oldWallet) {
                // Ensure the investor exists before trying to update their wallet
                if (!Investor::where('id', $oldWallet->investor_id)->exists()) {
                    $this->warn("Skipping wallet balance for investor ID {$oldWallet->investor_id}: Investor not found.");
                    continue;
                }

                // Find the corresponding new wallet for the investor
                $newWallet = Wallet::where('investor_id', $oldWallet->investor_id)->first();

                if ($newWallet) {
                    // Update the balance and the last_updated_at timestamp
                    $newWallet->balance = $oldWallet->amount;
                    $newWallet->last_updated_at = $oldWallet->updated_at;
                    $newWallet->save();

                    $this->line("  -> Updated wallet balance for investor ID {$oldWallet->investor_id} to: {$oldWallet->amount}");
                } else {
                    $this->warn("Could not find a wallet in the new database for old investor ID {$oldWallet->investor_id}. A wallet should be created during the main investor migration.");
                }
            }

            DB::commit();
            $this->info($newWallet->count() . ' wallet balances updated. Wallet balance migration completed successfully!');
            return 0;

        } catch (\Exception $e) {
            DB::rollBack();
            $this->error('An error occurred during wallet balance migration: ' . $e->getMessage());
            $this->error('On line: ' . $e->getLine() . ' in ' . $e->getFile());
            return 1;
        }
    }
}
