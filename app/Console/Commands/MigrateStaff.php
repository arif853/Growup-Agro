<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\Website\StuffMember;
use Illuminate\Support\Facades\Hash;

class MigrateStaff extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:migrate-staff';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Migrates staff from the old database and creates corresponding user accounts in the new database.';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Starting staff and user account migration...');

        DB::beginTransaction();
        try {
            // --- Clean up from previous migrations ---
            $this->info('Cleaning up previously migrated staff accounts...');
            // Find all users that are linked to a staff member and delete them.
            // This is safer than truncating the entire users table.
            $staffUserEmails = DB::connection('mysql_old')->table('users')->whereNotNull('stuff_id')->pluck('email');
            if ($staffUserEmails->isNotEmpty()) {
                $usersToDelete = User::whereIn('email', $staffUserEmails)->get();
                foreach($usersToDelete as $user) {
                    $user->stuff()->delete();
                    $user->delete();
                }
            }
             $this->info('Cleanup complete.');

            // --- Get all staff from the old database ---
            $oldStaffMembers = DB::connection('mysql_old')->table('stuffs')->get();

            if ($oldStaffMembers->isEmpty()) {
                $this->warn('No staff found in the old database. Exiting.');
                DB::rollBack();
                return 0;
            }

            foreach ($oldStaffMembers as $oldStaff) {
                // Find the corresponding user in the old `users` table
                $oldUser = DB::connection('mysql_old')->table('users')->where('stuff_id', $oldStaff->id)->first();

                if ($oldUser) {
                    // --- Generate a unique username from the staff member's first name ---
                    $baseUsername = Str::slug(explode(' ', $oldStaff->name)[0] ?? 'staff');
                    if (empty($baseUsername)) {
                        $baseUsername = 'staff' . $oldStaff->id;
                    }
                    $username = $baseUsername;
                    $counter = 1;
                    // Check for uniqueness and append a number if it already exists
                    while (User::where('username', $username)->exists()) {
                        $username = $baseUsername . $counter;
                        $counter++;
                    }
                    // --- 1. Create the new User account ---
                    $newUserData = [
                        'name' => $oldUser->name,
                        'username' => $username, // Use the newly generated unique username
                        'email' => $oldUser->email,
                        'image' => $oldUser->image,
                        'status' => $oldUser->status,
                        'remember_token' => $oldUser->remember_token,
                        'is_superadmin' => ($oldStaff->role_id == 1) ? 1 : 0,
                    ];

                    // Prioritize re-hashing the raw_password
                    if (!empty($oldUser->raw_password)) {
                        $newUserData['password'] = Hash::make($oldUser->raw_password);
                    } elseif (!empty($oldUser->password)) {
                        $newUserData['password'] = $oldUser->password;
                    } else {
                        $newUserData['password'] = Hash::make('password123'); // Default password
                    }
                    $newUser = User::create($newUserData);
                    $this->line("  -> Created new user account for: {$newUser->name} (Username: {$newUser->username})");
                    // continue;
                }

                // --- 2. Create the new StuffMember record and link it to the user ---
                StuffMember::create([
                    'user_id' => $newUser->id ?? null, // Link to the newly created user
                    'name' => $oldStaff->name,
                    'sl_no' => $oldStaff->sl_no,
                    'designation' => $oldStaff->designation,
                    'address' => $oldStaff->address,
                    'email' => $oldStaff->email,
                    'contact_no' => $oldStaff->contact_no,
                    'status' => $oldStaff->status,
                    'image' => $oldStaff->image,
                ]);
                $this->line("  -> Created new staff member profile for: {$oldStaff->name}");
            }

            DB::commit();
            $this->info('Staff migration completed successfully!');
            return 0;

        } catch (\Exception $e) {
            DB::rollBack();
            $this->error('An error occurred during staff migration: ' . $e->getMessage());
            $this->error('On line: ' . $e->getLine() . ' in ' . $e->getFile());
            return 1;
        }
    }
}
