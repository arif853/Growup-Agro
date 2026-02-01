<?php

namespace App\Http\Controllers\Api;

use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Notifications\DepositRecharge;
use App\Models\Admin\Investment\Wallet;
use App\Models\Admin\Investment\Investor;
use Illuminate\Support\Facades\Validator;
use App\Models\Admin\Investment\DepositRequest;
use App\Models\Admin\Investment\WalletTransaction;
use Illuminate\Validation\ValidationException;
use Log;

class DepositController extends Controller
{
    
    public function depositRequest(Request $request)
    {
        // log::info('Deposit Request Data: ', $request->all());
        $request->validate([
            'amount' => 'required|numeric|min:100',
            'payment_method' => 'required|in:bank,bkash,nagad,rocket,shurjopay',
            'bank_name' => 'required_if:payment_method,bank',
            'bank_payment_slip' => 'required_if:payment_method,bank|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'mobile_transaction_id' => 'required_if:payment_method,bkash,nagad,rocket',
            'mobile_number' => 'required_if:payment_method,bkash,nagad,rocket',
        ]);

        $investor = Investor::where('investor_code', $request->investor_code)->first();
        $wallet = Wallet::where('investor_id', $investor->id)->first();
        if (!$investor || !$wallet) {
            return response()->json([
                'success' => false,
                'message' => 'Investor or wallet not found'
            ], 404);
        }

        try {
            $data = $request->only([
                'amount',
                'payment_method',
                'bank_name',
                'mobile_transaction_id',
                'mobile_number',
                'investor_code'
            ]);

            if ($request->hasFile('bank_payment_slip')) {
                $path = uploadFile($request->file('bank_payment_slip'), 'investor/deposit/bank-payment-slip');
                $data['bank_payment_slip'] = $path;
            }

            $this->handleDepositRequest($data, $investor, $wallet);

            return response()->json([
                'success' => true,
                'message' => 'Deposit request submitted successfully',
                'data' => [
                    'investor_code' => $investor->investor_code,
                    'amount' => $data['amount'],
                    'payment_method' => $data['payment_method'],
                    'status' => 'pending',
                    'submitted_at' => now()->toDateTimeString()
                ]
            ], 201);
        } catch (ValidationException $e) {
            DB::rollBack();
                return response()->json([
                    'success' => false,
                    'errors' => $e->validator->errors(),
                ], 422);
        } catch (\Exception $e) {
            DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to submit deposit request.',
                    'error' => $e->getMessage(),
                ], 500);
        }
    }
    public function handleDepositRequest(array $data, Investor $investor, Wallet $wallet)
    {


        DB::beginTransaction();

        $deposit = new DepositRequest();
        $deposit->investor_id = $investor->id;
        $deposit->amount = $data['amount'];
        $deposit->payment_method = $data['payment_method'];
        $deposit->status = $data['status'] ?? 'pending';
        $deposit->bank_name = $data['bank_name'] ?? null;
        $deposit->bank_payment_slip = $data['bank_payment_slip'] ?? null;
        $deposit->mobile_transaction_id = $data['mobile_transaction_id'] ?? $data['order_id'] ?? null;
        $deposit->mobile_number = $data['mobile_number'] ?? null;
        $deposit->save();

        // invoice
        $invoiceType = $data['payment_method'] === 'shurjopay' ? 5 : (in_array($data['payment_method'], ['bank', 'bkash', 'nagad', 'rocket']) ? 4 : null);
        $invoice = Invoice::create([
            'invoice_no'   => Invoice::max('invoice_no') + 1 ?? 1,
            'type'         => $invoiceType,
            'amount'       => $data['amount'],
            'investor_id'  => $investor->id,
        ]);

        $latestId = WalletTransaction::max('id') ?? 0;
        $year = date('Y');
        $month = date('m');
        $trxId = 'TXN' . $year . $month . str_pad($latestId + 1, 7, '0', STR_PAD_LEFT);

        $walletTransaction = WalletTransaction::create([
            'invoice_no' => $invoice->invoice_no,
            'trx_id' => $trxId,
            'wallet_id' => $wallet->id,
            'type' => 'deposit',
            'amount' => $deposit->amount,
            'direction' => 'in',
            'debit_account_id' => null,
            'credit_account_id' => null,
            'deposit_request_id' => $deposit->id,
        ]);

        if ($investor->email) {
            $withdraw = null;
            $recharge = null;
            $investment = null;
            $investor->notify(new DepositRecharge($investor, $deposit, $recharge, $investment, $withdraw, $walletTransaction));
        }

        DB::commit();
        return $deposit;
    }
}
