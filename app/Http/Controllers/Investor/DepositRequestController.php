<?php

namespace App\Http\Controllers\Investor;

use App\Models\Invoice;
use Illuminate\Http\Request;
use ShurjopayPlugin\Shurjopay;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use ShurjopayPlugin\PaymentRequest;
use Xenon\LaravelBDSms\Facades\SMS;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Notifications\DepositRecharge;
use App\Models\Admin\Investment\Wallet;
use App\Models\Admin\Investment\Investor;
use Illuminate\Validation\ValidationException;
use App\Models\Admin\Investment\DepositRequest;
use App\Models\Admin\Investment\WalletTransaction;
use Raziul\Shurjopay\Exceptions\ShurjopayException;
use App\Models\Investment\ChartOfAccount\ChartOfAccount;
use App\Models\Investment\ChartOfAccount\ChartOfAccountInvestor;

class DepositRequestController extends Controller
{
    protected $sp_instance;

    public function __construct(Shurjopay $sp)
    {
        $this->sp_instance = $sp;
    }
    public function deposit() {
        $investor = Investor::find(auth()->id());
        $wallet = Wallet::where('investor_id', $investor->id)->first();
        $deposits = DepositRequest::where('investor_id', $investor->id)->latest()->paginate(10);
        return view('investor.wallet.deposit.index',compact(
            'investor','wallet','deposits'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:100',
            'payment_method' => 'required|in:bank,bkash,nagad,rocket,shurjopay',
            'bank_name' => 'required_if:payment_method,bank',
            'bank_payment_slip' => 'required_if:payment_method,bank|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'mobile_transaction_id' => 'required_if:payment_method,bkash,nagad,rocket',
            'mobile_number' => 'required_if:payment_method,bkash,nagad,rocket',
        ]);

        $investor = Investor::find(auth()->id());
        $wallet = Wallet::where('investor_id', $investor->id)->firstOrFail();

        try {
            $data = $request->only([
                'amount', 'payment_method', 'bank_name', 'mobile_transaction_id', 'mobile_number'
            ]);
            $data['note'] = 'cash received through ' . $data['payment_method'];
            if ($request->hasFile('bank_payment_slip')) {
                $path = uploadFile($request->file('bank_payment_slip'), 'investor/deposit/bank-payment-slip');
                $data['bank_payment_slip'] = $path;
            }

            $this->handleDepositRequest($data, $investor, $wallet);

            return redirect()->back()->with('success', 'Deposit request submitted successfully. It will be processed after approval.');
        } catch (ValidationException $e) {
            DB::rollBack();
            return redirect()->back()
                ->withErrors($e->validator)
                ->withInput();
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Failed to submit deposit request: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function handleDepositRequest(array $data, Investor $investor, Wallet $wallet)
    {
        DB::beginTransaction();

        try {
            // 1. Ensure deposit is unique
            $deposit = DepositRequest::create(
                [
                    'investor_id'           => $investor->id,
                    'amount'                => $data['amount'],
                    'payment_method'        => $data['payment_method'],
                    'status'                => $data['status'] ?? 'pending',
                    'bank_name'             => $data['bank_name'] ?? null,
                    'bank_payment_slip'     => $data['bank_payment_slip'] ?? null,
                    'mobile_transaction_id' => $data['mobile_transaction_id'] ?? $data['order_id'] ?? null,
                    'mobile_number'         => $data['mobile_number'] ?? null,
                    'note'                  => $data['note'] ?? null,
                ]
            );

            // 2. Invoice
            $invoiceType = match ($data['payment_method']) {
                'shurjopay' => 5,
                'bank', 'bkash', 'nagad', 'rocket' => 4,
                default => null,
            };

            $rand3 = str_pad((string) random_int(0, 999), 3, '0', STR_PAD_LEFT);
            $month = date('m');
            $year = date('y');
            $invoiceNo = 'WD-' . $year . $month . '-' . $rand3;

            $existingInvoice = Invoice::where('invoice_no', $invoiceNo)->first();
            if ($existingInvoice) {
                $rand3 = str_pad((string) random_int(0, 999), 3, '0', STR_PAD_LEFT);
                $invoiceNo = 'WD-' . $year . $month . '-' . $rand3;
            }

            $invoice = Invoice::firstOrCreate(
                ['deposit_request_id' => $deposit->id],
                [
                    'invoice_no'  => $invoiceNo, // safer
                    'type'        => $invoiceType,
                    'amount'      => $deposit->amount,
                    'investor_id' => $investor->id,
                    'deposit_request_id' => $deposit->id,
                ]
            );

            // 3. Wallet Transaction
        $latestId = WalletTransaction::max('id') ?? 0;
        $year = date('Y');
        $month = date('m');
        $trxId = 'TXN' . $year . $month . str_pad($latestId + 1, 7, '0', STR_PAD_LEFT);
            $walletTransaction = WalletTransaction::firstOrCreate(
                ['deposit_request_id' => $deposit->id],
                [
                    'invoice_no'       => $invoice->invoice_no,
                    'trx_id'           => $trxId,
                    'wallet_id'        => $wallet->id,
                    'type'             => 'deposit',
                    'amount'           => $deposit->amount,
                    'direction'        => 'in',
                    'debit_account_id' => null,
                    'credit_account_id'=> null,
                    'note'             => $data['note'] ?? "Deposit via {$data['payment_method']}",
                    'deposit_request_id' => $deposit->id,
                ]
            );

            // 4. Approve + credit wallet (only once)
            if ($data['payment_method'] === 'shurjopay' && $deposit->status !== 'approved') {
                $deposit->update(['status' => 'approved']);

                $wallet->increment('balance', $deposit->amount);
                $wallet->update(['last_updated_at' => now()]);

                if ($investor->email) {
                    $investor->notify(new DepositRecharge(
                        $investor, $deposit, null, null, null, $walletTransaction, "recharge"
                    ));
                }
            }

            if ($investor->email && $data['payment_method'] !== 'shurjopay') {
                $investor->notify(new DepositRecharge(
                    $investor, $deposit, null, null, null, $walletTransaction
                ));
            }

            DB::commit();
            return $deposit;

        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }



    public function initiate(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:100',
            'investor_id' => 'required|exists:investors,id',
        ]);

        $orderId = 'INVEST-' . time(); // or use a DB transaction ID
        $investor = auth()->user();

        $payload = [
            'currency' => 'BDT',
            'amount' => $request->amount,
            'order_id' => $orderId,
            'customer_name' => auth()->user()->name ?? 'Investor',
            'customer_email' => auth()->user()->email ?? 'investor@example.com',
            'customer_phone' => auth()->user()->phone ?? '01700000000',
            'customer_city' => 'BD',
            'customer_address' => 'Dhaka, Bangladesh',
            'value1' => $request->investor_id,
        ];
        $payment = new PaymentRequest();
        # All the data will come from user end.
        $payment->currency = 'BDT';
        $payment->amount = $request->amount;
        $payment->discountAmount = 0;
        $payment->discPercent = 0;
        $payment->customerName = $investor->name ?? 'Investor';
        $payment->customerPhone = $investor->phone ?? '01700000000';
        $payment->customerEmail = $investor->email ?? 'investor@example.com';
        $payment->customerAddress = 'Dhaka';
        $payment->customerCity = 'Dhaka';
        $payment->customerState = 'Dhaka';
        $payment->customerPostcode = '1209';
        $payment->customerCountry = 'Bangladesh';
        $payment->shippingAddress = 'Sirajganj';
        $payment->shippingCity = 'Dhaka';
        $payment->shippingCountry = 'Bangladesh';
        $payment->receivedPersonName = $investor->name ?? 'Investor';
        $payment->shippingPhoneNumber = $investor->phone ?? '01700000000';
        # Custom data can be sent using these value[1-4] fields which will be returned back to you in response. Any type of data can be passed on; e.g. string, integer, array etc.
        $payment->value1 = $investor->id;
        $payment->value2 = 'N/A';
        $payment->value3 = 'wallet_deposit';
        // dd($payload, $successUrl, $cancelUrl);
        try {
            $this->sp_instance->makePayment($payment);
        } catch (\Exception $e) {
            Log::error('Shurjopay payment initiation failed: ' . $e->getMessage());
            return back()->withErrors(['message' => $e->getMessage()]);
        }
    }


}
