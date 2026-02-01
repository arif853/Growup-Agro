<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use App\Models\Admin\Investment\Wallet;
use Illuminate\Support\Facades\Storage;
use App\Models\Admin\Investment\Investor;
use App\Models\Admin\Investment\InvestorBank;
use App\Models\Admin\Investment\InvestorNominee;
use App\Models\Admin\SystemConfiguration\Relation;
use App\Models\Admin\Investment\InvestorNomineeBank;
use App\Models\Investment\ChartOfAccount\ChartOfAccount;
use App\Models\Investment\ChartOfAccount\ChartOfAccountInvestor;

class MigrateInvestors extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:migrate-investors';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Migrate investors, their images, bank details, nominees, wallets, and chart of accounts from the old database to the new structure';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Starting full investor and nominee migration...');

        try {
            $this->info('Disabling foreign key checks and truncating tables...');
            Schema::disableForeignKeyConstraints();

            // Truncate tables for a clean migration
            Investor::truncate();
            InvestorBank::truncate();
            InvestorNominee::truncate();
            InvestorNomineeBank::truncate();
            ChartOfAccountInvestor::truncate();
            DB::table('wallets')->truncate();
            DB::table('account_parties')->truncate();

            DB::beginTransaction();

            $oldInvestors = DB::connection('mysql_old')->table('investors')->get();

            foreach ($oldInvestors as $oldInvestor) {
                $oldUser = DB::connection('mysql_old')->table('users')->where('investor_id', $oldInvestor->id)->first();

                // Migrate the investor image
                $newImagePath = $this->migrateImage($oldInvestor->image, 'uploads/investor/image');

                $newInvestor = new Investor();
                $newInvestor->id = $oldInvestor->id;
                $newInvestor->name = $oldInvestor->name;
                $newInvestor->investor_code = 'INVS-' . str_pad($oldInvestor->id, 6, '0', STR_PAD_LEFT);
                $newInvestor->image = $newImagePath; // Use new path
                $newInvestor->district_id = $oldInvestor->dist_id;
                $newInvestor->address = $oldInvestor->address;
                $newInvestor->status = $oldInvestor->status;
                $newInvestor->created_at = $oldInvestor->created_at;
                $newInvestor->updated_at = $oldInvestor->updated_at;
                $newInvestor->upazila_id = null;
                $newInvestor->nid = null;
                $newInvestor->created_by = 1;

                if ($oldUser) {
                    $newInvestor->email = $oldUser->email ?? $oldInvestor->email;
                    $newInvestor->phone = $oldUser->phone ?? $oldInvestor->contact_no;
                    if (!empty($oldUser->raw_password)) {
                        $newInvestor->password = Hash::make($oldUser->raw_password);
                        $newInvestor->raw_password = $oldUser->raw_password;
                    } elseif (!empty($oldUser->password)) {
                        $newInvestor->password = $oldUser->password;
                        $newInvestor->raw_password = $oldUser->raw_password;
                    } else {
                        $newInvestor->password = Hash::make('password123');
                    }
                } else {
                    $newInvestor->email = $oldInvestor->email;
                    $newInvestor->phone = $oldInvestor->contact_no;
                    $newInvestor->password = Hash::make('password123');
                    $newInvestor->raw_password = Hash::make('password123');
                }

                $newInvestor->save();
                $this->info("Migrated Investor: {$newInvestor->name} (ID: {$newInvestor->id})");

                InvestorBank::create([
                    'investor_id' => $oldInvestor->id, 'bank_account_name' => $oldInvestor->bank_account_name,
                    'account_number' => $oldInvestor->bank_account_no, 'created_at' => $oldInvestor->created_at,
                    'updated_at' => $oldInvestor->updated_at, 'bank_name' => explode(',', $oldInvestor->bank_name_branch ?? '', 2)[0] ?: null,
                    'branch_name' => trim(explode(',', $oldInvestor->bank_name_branch ?? '', 2)[1] ?? $oldInvestor->bank_branch_info),
                    'bkash_number' => strtolower($oldInvestor->mobile_banking_name ?? '') === 'bkash' ? $oldInvestor->mobile_banking_number : null,
                    'rocket_number' => strtolower($oldInvestor->mobile_banking_name ?? '') === 'rocket' ? $oldInvestor->mobile_banking_number : null,
                    'nagad_number' => strtolower($oldInvestor->mobile_banking_name ?? '') === 'nagad' ? $oldInvestor->mobile_banking_number : null,
                ]);

                $oldNominees = DB::connection('mysql_old')->table('nominees')->where('investor_id', $oldInvestor->id)->get();
                foreach ($oldNominees as $oldNominee) {
                    $relation = Relation::firstOrCreate(['name' => $oldNominee->relation_type], ['status' => 1]);

                    // Migrate the nominee image
                    $newNomineeImagePath = $this->migrateImage($oldNominee->image, 'uploads/investor/nominee/image');

                    $newNominee = InvestorNominee::create([
                        'investor_id' => $oldInvestor->id, 'name' => $oldNominee->name, 'father_name' => $oldNominee->father_name,
                        'mother_name' => $oldNominee->mother_name, 'relation_id' => $relation->id, 'email' => $oldNominee->email,
                        'contact' => $oldNominee->contact_no, 'image' => $newNomineeImagePath, 'address' => null, 'nid' => null, // Use new path
                        'created_at' => $oldNominee->created_at ?? now(), 'updated_at' => $oldNominee->updated_at ?? now(),
                    ]);
                    $this->line("  -> Migrated Nominee: {$newNominee->name}");
                    InvestorNomineeBank::create([
                        'investor_nominee_id' => $newNominee->id, 'bank_account_name' => $oldNominee->bank_account_name, 'account_number' => $oldNominee->bank_account_no,
                        'bank_name' => $oldNominee->bank_info, 'branch_name' => $oldNominee->bank_branch_info, 'created_at' => $oldNominee->created_at ?? now(),
                        'updated_at' => $oldNominee->updated_at ?? now(),
                        'bkash_number' => strtolower($oldNominee->mobile_banking_info ?? '') === 'bkash' ? $oldNominee->mobile_banking_number : null,
                        'rocket_number' => strtolower($oldNominee->mobile_banking_info ?? '') === 'rocket' ? $oldNominee->mobile_banking_number : null,
                        'nagad_number' => strtolower($oldNominee->mobile_banking_info ?? '') === 'nagad' ? $oldNominee->mobile_banking_number : null,
                    ]);
                }

                Wallet::create(['investor_id' => $oldInvestor->id, 'balance' => 0, 'last_updated_at' => now()]);
                $this->line("  -> Created Wallet for {$newInvestor->name}");
            }

            DB::commit();
            $this->info('Investor and nominee migration completed successfully!');
            return 0;

        } catch (\Exception $e) {
            DB::rollBack();
            $this->error('An error occurred during migration: ' . $e->getMessage());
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
     * @param string|null $oldImagePath The path from the old database (e.g., /public/images/investors/file.jpg)
     * @param string $newDirectory The new directory within `storage/app/public` (e.g., uploads/investor/image)
     * @return string|null The new path to store in the database, or null if the file doesn't exist.
     */
    private function migrateImage($oldImagePath, $newDirectory)
    {
        if (empty($oldImagePath)) {
            return null;
        }

        $cleanOldPath = ltrim(str_replace('/public/', '', $oldImagePath), '/');
        $sourceFullPath = public_path($cleanOldPath);

        if (!File::exists($sourceFullPath)) {
            $this->warn("Source image not found, skipping: " . $sourceFullPath);
            return null;
        }

        try {
            $extension = File::extension($sourceFullPath);
            $newFileName = uniqid() . '.' . $extension;
            $newDbPath = $newDirectory . '/' . $newFileName;
            Storage::disk('public')->put($newDbPath, File::get($sourceFullPath));
            return $newDbPath;
        } catch (\Exception $e) {
            $this->error("Could not migrate image '{$oldImagePath}': " . $e->getMessage());
            return null;
        }
    }
}
