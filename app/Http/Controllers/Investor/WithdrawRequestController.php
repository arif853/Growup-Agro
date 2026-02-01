<?php

namespace App\Http\Controllers\Investor;

use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Notifications\DepositRecharge;
use App\Models\Admin\Investment\Wallet;
use App\Models\Admin\Investment\Investor;
use App\Models\Admin\Investment\InvestorBank;
use App\Models\Admin\Investment\WithdrawRequest;
use App\Models\Admin\Investment\WalletTransaction;

class WithdrawRequestController extends Controller
{
    public function walletWithdraw()
    {
        $hasPending = WithdrawRequest::where('investor_id', auth()->id())
        ->where('status', 'pending')
        ->exists();

        $canWithdraw = !$hasPending;
        $investorWallet = Wallet::where('investor_id', auth()->id())->first();
        $investorBank = InvestorBank::where('investor_id', auth()->id())->first();
        $withdraws = WithdrawRequest::where('investor_id', auth()->id())->orderBy('created_at', 'desc')->get();
        return view('investor.wallet.withdraw.index',compact('canWithdraw','investorWallet','investorBank','withdraws'));
    }

    public function store(Request $request)
    {
        // Step 1: Validation
        $data = $request->validate([
            'amount' => 'required|numeric|min:100',
            'method' => 'required|in:bank,bkash,rocket,nagad',

            // Bank fields
            'bank_account_name' => 'required_if:method,bank',
            'bank_name' => 'required_if:method,bank',
            'account_number' => 'required_if:method,bank',
            'branch_name' => 'required_if:method,bank',
            'routing_number' => 'required_if:method,bank',

            // Mobile methods
            'bkash_number' => 'required_if:method,bkash',
            'rocket_number' => 'required_if:method,rocket',
            'nagad_number' => 'required_if:method,nagad',
        ]);

        DB::beginTransaction();

        try {
            // Step 2: Create withdraw request
            $withdraw = new WithdrawRequest();
            $withdraw->investor_id = auth()->id();
            $withdraw->amount = $request->amount;
            $withdraw->status = 'pending';

            if ($request->method === 'bank') {
                $withdraw->withdraw_media = 2;
                $withdraw->send_money_mobile_media = 'bank';
                $withdraw->send_money_bank_info =
                    "Account Name: {$request->bank_account_name}, " .
                    "Bank Name: {$request->bank_name}, " .
                    "Account Number: {$request->account_number}, " .
                    "Branch Name: {$request->branch_name}, " .
                    "Routing Number: {$request->routing_number}";
            } else {
                $withdraw->withdraw_media = 1;
                $withdraw->send_money_mobile_media = $request->method;

                if ($request->method === 'bkash') {
                    $withdraw->send_money_mob_number = $request->bkash_number;
                } elseif ($request->method === 'rocket') {
                    $withdraw->send_money_mob_number = $request->rocket_number;
                } elseif ($request->method === 'nagad') {
                    $withdraw->send_money_mob_number = $request->nagad_number;
                }
            }

            $withdraw->save();

            $investor = Investor::findOrFail(auth()->id());
            $wallet = Wallet::where('investor_id', $investor->id)->firstOrFail();

            $wallet->decrement('balance', $request->amount);
            $wallet->update(['last_updated_at' => now()]);

            // Invoice
            $invoiceType = in_array($data['method'], ['bank', 'bkash', 'nagad', 'rocket']) ? 2 : null;

            $rand3 = str_pad((string) random_int(0, 999), 3, '0', STR_PAD_LEFT);
            $month = date('m');
            $year = date('y');
            $invoiceNo = 'WR-' . $year . $month . '-' . $rand3;

            $existingInvoice = Invoice::where('invoice_no', $invoiceNo)->first();
            if ($existingInvoice) {
                $rand3 = str_pad((string) random_int(0, 999), 3, '0', STR_PAD_LEFT);
                $invoiceNo = 'WR-' . $year . $month . '-' . $rand3;
            }

            $invoice = Invoice::create([
                'invoice_no'   => $invoiceNo,
                'type'         => $invoiceType,
                'amount'       => $data['amount'],
                'investor_id'  => $investor->id,
            ]);
            $withdraw->invoice_no = $invoice->invoice_no;

            $latestId = WalletTransaction::max('id') ?? 0;
            $year = date('Y');
            $month = date('m');
            $trxId = 'TXN' . $year . $month . str_pad($latestId + 1, 7, '0', STR_PAD_LEFT);

            $walletTransaction = WalletTransaction::create([
                'invoice_no' => $invoice->invoice_no,
                'trx_id' => $trxId,
                'wallet_id' => $wallet->id,
                'type' => 'withdraw',
                'amount' => $withdraw->amount,
                'direction' => 'out',
                // 'debit_account_id' => 2,
                // 'credit_account_id' => 3,
                'withdraw_request_id' => $withdraw->id,
            ]);

            $withdraw->invoice_no = $invoice->invoice_no;
            $withdraw->save();

            if( $investor->email){
                $type = "withdraw";
                $deposit = null;
                $recharge = null;
                $investment = null;

                $investor->notify(new DepositRecharge($investor, $deposit, $recharge, $investment, $withdraw, $walletTransaction, $type));
            }

            DB::commit();
            return redirect()->back()->with('success', 'Withdraw request submitted successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

}
