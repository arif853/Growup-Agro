<?php

namespace App\Console\Commands;

use Illuminate\Support\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\Admin\Investment\Wallet;
use App\Models\Admin\Investment\Investor;
use App\Models\Admin\Investment\Recharge;
use App\Models\Admin\Investment\DepositRequest;
use App\Models\Admin\Investment\WithdrawRequest;
use App\Models\Admin\Investment\WalletTransaction;

class MigrateWalletHistory extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:migrate-wallet-history';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Migrates old wallet history to the new wallet transactions table with data transformation.';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Starting full deposit and wallet history migration...');

        DB::beginTransaction();
        try {
            $this->info('--- Truncating target tables for a clean migration ---');
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            DepositRequest::truncate();
            Recharge::truncate();
            WalletTransaction::truncate();
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');

            // --- Phase 1: Migrate Old Recharge Requests to New Deposit Requests ---
            $this->info('--- Phase 1: Migrating Old wallet_recharge_requests to new deposit_requests ---');
            $oldRechargeRequests = DB::connection('mysql_old')->table('wallet_recharge_requests')->get();

            foreach ($oldRechargeRequests as $oldRequest) {
                if (!Investor::where('id', $oldRequest->investor_id)->exists()) {
                    $this->warn("Skipping recharge request for investor ID {$oldRequest->investor_id}: Investor not found.");
                    continue;
                }


                $deposit = new DepositRequest();
                $deposit->id                = $oldRequest->id;
                $deposit->investor_id       = $oldRequest->investor_id;

                $rand3 = str_pad((string) random_int(0, 999), 3, '0', STR_PAD_LEFT);
                $invoiceNo = 'WD-' . $deposit->id . '-' . $rand3;

                $deposit->invoice_no        = $invoiceNo;

                $deposit->amount            = $oldRequest->amount;
                $deposit->note              = $oldRequest->description ?? 'Migrated from old system.';
                $deposit->bank_payment_slip = $oldRequest->image;
                $deposit->status            = $oldRequest->status == 1 ? 'approved' : 'pending';
                $deposit->payment_method    = 'bank';
                $deposit->actioned_by       = $oldRequest->status == 1 ? 1 : null;
                $deposit->actioned_at       = $oldRequest->status == 1 ? $oldRequest->updated_at : null;
                $deposit->created_at        = $oldRequest->created_at;
                $deposit->updated_at        = $oldRequest->updated_at;
                $deposit->taken             = 0;
                $deposit->save();
            }
            $this->info(count($oldRechargeRequests) . ' old recharge requests migrated to new deposit requests.');

            // --- Phase 2: Migrate Old Wallet History to New Wallet Transactions ---
            $this->info('--- Phase 2: Migrating Old wallet_history to new wallet_transactions ---');
            $oldHistory = DB::connection('mysql_old')->table('wallet_history')->get();

            foreach ($oldHistory as $oldTx) {
                $wallet = Wallet::where('investor_id', $oldTx->investor_id)->first();
                if (!$wallet) {
                    $this->warn("Skipping history item: Wallet for investor ID {$oldTx->investor_id} not found.");
                    continue;
                }

                $transaction = new WalletTransaction();
                $transaction->wallet_id   = $wallet->id;
                $transaction->project_id  = $oldTx->project_id;
                $transaction->invoice_no  = $oldTx->invoice_no;
                $transaction->trx_id      = $oldTx->trx_id;
                $transaction->amount      = $oldTx->amount;

                switch ((int) $oldTx->type) {
                    case 1: // direct cash received in office
                        $recharge = Recharge::create(['investor_id' => $oldTx->investor_id, 'amount' => $oldTx->amount, 'recharge_by' => 1]);
                        $transaction->recharge_id = $recharge->id;
                        $transaction->type = 'recharge';
                        $transaction->direction = 'in';
                        break;
                    case 4: // amount added through bank
                        // Since we already migrated old wallet_recharge_requests to deposit_requests (keeping the same id),
                        // we can directly link by investor_id + amount + created_at.
                        $depositRequest = DepositRequest::where('investor_id', $oldTx->investor_id)
                            ->where('amount', $oldTx->amount)
                            ->whereDate('created_at', Carbon::parse($oldTx->created_at)->toDateString())
                            ->first();

                        if ($depositRequest) {
                            $transaction->deposit_request_id = $depositRequest->id;
                            $depositRequest->taken = 1;
                            $transaction->invoice_no  = $depositRequest->invoice_no;
                            $depositRequest->save();
                            $this->info("Case 4: Linked to DepositRequest ID {$depositRequest->id} for investor ID {$oldTx->investor_id}, amount {$oldTx->amount}");
                        } else {
                            $this->warn("Case 4: Could not find matching DepositRequest for investor ID {$oldTx->investor_id}, amount {$oldTx->amount}");
                        }
                        $transaction->type = 'deposit';
                        $transaction->direction = 'in';
                        $transaction->note = "Amount added through bank";
                        break;

                    case 5: // cash received through payment gateway
                        $depositRequest = DepositRequest::where('investor_id', $oldTx->investor_id)
                            ->where('amount', $oldTx->amount)
                            ->whereDate('created_at', Carbon::parse($oldTx->created_at)->toDateString())
                            ->first();
                        // $this->info("Case 5: Found DepositRequest ID {$depositRequest->id} for investor ID {$oldTx->investor_id}, amount {$oldTx->amount}");
                        if (!$depositRequest) {
                            // create a new deposit request if not found
                            $depositRequest = new DepositRequest();
                            $depositRequest->investor_id       = $oldTx->investor_id;
                            $rand3 = str_pad((string) random_int(0, 999), 3, '0', STR_PAD_LEFT);
                            $invoiceNo = 'WD-' . $deposit->id . '-' . $rand3;

                            $deposit->invoice_no        = $invoiceNo;

                            $depositRequest->amount            = $oldTx->amount;
                            $depositRequest->note              = "Cash received through payment gateway";
                            $depositRequest->bank_payment_slip = null;
                            $depositRequest->status            = 'approved';
                            $depositRequest->payment_method    = 'ShurjoPay';
                            $depositRequest->actioned_by       = 1;
                            $depositRequest->actioned_at       = $oldTx->updated_at;
                            $depositRequest->created_at        = $oldTx->created_at;
                            $depositRequest->updated_at        = $oldTx->updated_at;
                            $depositRequest->taken             = 1;
                            $depositRequest->save();
                            $this->info("Case 5: Created new DepositRequest ID {$depositRequest->id} for investor ID {$oldTx->investor_id}, amount {$oldTx->amount}");
                        } else {
                            $depositRequest->taken = 1;
                            $depositRequest->save();
                            $this->info("Case 5: Found existing DepositRequest ID {$depositRequest->id} for investor ID {$oldTx->investor_id}, amount {$oldTx->amount}");
                        }

                        $transaction->invoice_no  = $depositRequest->invoice_no;
                        $transaction->deposit_request_id = $depositRequest->id;
                        $transaction->type = 'deposit';
                        $transaction->direction = 'in';
                        $transaction->note = "Cash received through payment gateway";
                        break;

                    case 2: // withdraw
                        $withdrawRequest = WithdrawRequest::where('investor_id', $oldTx->investor_id)
                            ->where('amount', $oldTx->amount)
                            ->where('taken', 0)
                            ->where('send_money_at', Carbon::parse($oldTx->date))
                            ->first();

                        if ($withdrawRequest) {
                            $transaction->withdraw_request_id = $withdrawRequest->id;
                            $withdrawRequest->taken = 1;
                            $withdrawRequest->save();
                            $this->info("Case 2: Linked to WithdrawRequest ID {$withdrawRequest->id} for investor ID {$oldTx->investor_id}, amount {$oldTx->amount}, created_at {$withdrawRequest->send_money_at}");
                        } else {
                            $transaction->withdraw_request_id = null;
                            $this->warn("Case 2: Could not find WithdrawRequest for investor ID {$oldTx->investor_id}, amount {$oldTx->amount}, created_at {$oldTx->date}");
                        }

                        $transaction->invoice_no  = $withdrawRequest ? $withdrawRequest->invoice_no : null;
                        $transaction->type = 'withdraw';
                        $transaction->direction = 'out';
                        $transaction->note = "Balance withdraw from wallet";
                        break;

                    case 6: // Invest into a project
                        $transaction->type = 'investment';
                        $transaction->direction = 'out';
                        break;
                    case 3: // project ROI
                        $transaction->type = 'project_roi';
                        $transaction->direction = 'in';
                        break;
                    case 9: // Project capital back to wallet
                        $transaction->type = 'project_capital_back_to_wallet';
                        $transaction->direction = 'in';
                        break;
                    case 7: // Order a property
                        $transaction->type = 'others'; // Mapped to a valid 'out' type
                        $transaction->direction = 'out';
                        $transaction->note = "Order a property";
                        break;
                    case 8: // Balance deduct from wallet
                        $transaction->type = 'others'; // Mapped to a valid 'out' type
                        $transaction->direction = 'out';
                        $transaction->note = "Balance deduct from wallet";
                        break;
                    case 10: // Product order paid
                        $transaction->type = 'others'; // Mapped to a valid 'out' type
                        $transaction->direction = 'out';
                        $transaction->note = "Product order paid";
                        break;
                    case 11: // Product order amount return to wallet
                        $transaction->type = 'others'; // Mapped to a valid 'in' type
                        $transaction->direction = 'in';
                        $transaction->note = "Product order amount return to wallet";
                        break;
                    default:
                        $this->line("-> Skipping history item with unhandled old type: {$oldTx->type}");
                        break 2; // skip this transaction entirely
                }
                if (empty($transaction->note)) {
                    $transaction->note = "Migrated: " . ($oldTx->comment ?? 'N/A');
                }

                // Set timestamps last to avoid being overridden
                $transaction->created_at = $oldTx->date ?? $oldTx->created_at;
                $transaction->updated_at = $oldTx->updated_at;

                $transaction->save();
            }
            $this->info(WalletTransaction::count() . ' old wallet history items migrated to new wallet transactions.');

            DB::commit();
            $this->info('Full deposit and wallet history migration completed successfully!');
            return 0;

        } catch (\Exception $e) {
            DB::rollBack();
            $this->error('An error occurred during migration: ' . $e->getMessage());
            $this->error('On line: ' . $e->getLine() . ' in ' . $e->getFile());
            return 1;
        }
    }
}
