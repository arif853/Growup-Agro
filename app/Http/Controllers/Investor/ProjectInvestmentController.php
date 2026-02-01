<?php

namespace App\Http\Controllers\Investor;

use Carbon\Carbon;
use App\Models\Invoice;
use Illuminate\Http\Request;
use ShurjopayPlugin\Shurjopay;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use ShurjopayPlugin\PaymentRequest;
use App\Http\Controllers\Controller;
use App\Models\LoyaltyPointsRecords;
use App\Notifications\DepositRecharge;
use App\Models\Admin\Investment\Wallet;
use App\Models\Admin\Investment\Investor;
use App\Models\Investment\GrowUp\Project;
use App\Notifications\InvestmentConfirmation;
use App\Models\Investment\GrowUp\ProjectInvest;
use App\Models\Admin\Investment\WalletTransaction;
use App\Models\Investment\GrowUp\ProjectInvestment;
use App\Models\Investment\ChartOfAccount\ChartOfAccount;
use App\Models\Investment\ChartOfAccount\ChartOfAccountInvestor;

class ProjectInvestmentController extends Controller
{
    protected $sp_instance;

    public function __construct(Shurjopay $sp)
    {
        $this->middleware('auth:investor'); // Protect all methods in this controller
        $this->sp_instance = $sp;
    }

    /**
     * Flow 1: Invest using the existing wallet balance.
     * This is your original 'projectInvest' method, now refactored.
     */
    public function investFromWallet(Request $request)
    {
        $request->validate([
            'project_id'    => 'required|exists:projects,id',
            'invest_amount' => 'required|numeric|min:1',
        ]);

        $investorId = auth()->id();
        $investAmount = $request->invest_amount;

        DB::beginTransaction();

        try {
            // 1. Get wallet and lock it for update to prevent race conditions
            $wallet = Wallet::where('investor_id', $investorId)->lockForUpdate()->firstOrFail();

            if ($wallet->balance < $investAmount) {
                return back()->with('error', 'Insufficient wallet balance.');
            }

            // 2. Decrement wallet balance
            $wallet->decrement('balance', $investAmount);

            // 3. Get Investor and Project models
            $investor = Investor::find($investorId);
            $project = Project::find($request->project_id);


            LoyaltyPointsRecords::firstOrCreate(
                [
                    'investor_id' => $investor->id,
                    'source_id' => $project->id,
                    'source_type' => 'projectinvestment',
                ],
                [
                    'points' => 30, // only set if a new record is created
                ]
            );


            // 4. Create all necessary investment records
            $this->createInvestmentRecords(
                $investor,
                $project,
                $investAmount,
                'wallet', // Investment media
                $wallet,
                'WALLET-' . strtoupper(uniqid()) // Unique order ID for wallet investments
            );

            DB::commit();

            return redirect()->route('investor.dashboard')->with('success', 'Investment from wallet completed successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Wallet Investment Failed: ' . $e->getMessage());
            return back()->with('error', 'Failed to complete investment: ' . $e->getMessage());
        }
    }

    /**
     * Flow 2, Step 1: Initiate a direct project investment via Shurjopay.
     */
    public function initiateShurjopayInvestment(Request $request)
    {
        $request->validate([
            'project_id'    => 'required|exists:projects,id',
            'invest_amount' => 'required|numeric|min:1',
        ]);

        $investor = auth()->user();

        $payment = new PaymentRequest();
        $payment->currency = 'BDT';
        $payment->amount = $request->invest_amount;
        $payment->customerName = $investor->name ?? 'Investor';
        $payment->customerPhone = $investor->phone ?? '01700000000';
        $payment->customerEmail = $investor->email ?? 'investor@example.com';
        $payment->customerAddress = 'Dhaka';
        $payment->customerCity = 'Dhaka';
        $payment->customerState = 'Dhaka';
        $payment->customerPostcode = '1209';
        $payment->customerCountry = 'Bangladesh';

        // Crucial: Pass investor and project IDs to get them back in the callback
        $payment->value1 = $investor->id;
        $payment->value2 = $request->project_id;
        $payment->value3 = 'project_investment'; // Identify the transaction type

        try {
            // The makePayment method will automatically set success/cancel URLs and redirect
            return $this->sp_instance->makePayment($payment);
        } catch (\Exception $e) {
            Log::error('Shurjopay investment initiation failed: ' . $e->getMessage());
            return back()->with('error', 'Could not connect to the payment gateway. ' . $e->getMessage());
        }
    }


    /**
     * PRIVATE HELPER: Creates all necessary records for an investment.
     * This centralized method is called by both wallet and Shurjopay flows.
     *
     * @param Investor $investor The investor making the investment.
     * @param Project $project The project being invested in.
     * @param float $amount The amount being invested.
     * @param string $media The medium of investment ('wallet' or 'shurjopay').
     * @param Wallet $wallet The investor's wallet.
     * @return void
     */

    public function createInvestmentRecords(Investor $investor, Project $project, $amount, $media, Wallet $wallet, $orderId)
    {
        $rand3 = str_pad((string) random_int(0, 999), 3, '0', STR_PAD_LEFT);
        $month = date('m');
        $year = date('y');
        $invoiceNo = 'PI-' . $year . $month . '-' . $rand3;

        $existingInvoice = ProjectInvestment::where('invoice_no', $invoiceNo)->first();
        if ($existingInvoice) {
            $rand3 = str_pad((string) random_int(0, 999), 3, '0', STR_PAD_LEFT);
            $invoiceNo = 'PI-' . $year . $month . '-' . $rand3;
        }

        // 1. Create Project Investment record
        $investment = ProjectInvestment::create([
            'gateway_order_id'  => $orderId,
            'project_id'        => $project->id,
            'investor_id'       => $investor->id,
            'amount'            => $amount,
            'investment_date'   => Carbon::now()->toDateString(),
            'invoice_no'        => $invoiceNo,
            'investment_media'  => $media == 'wallet' ? 1 : 2, // 'wallet' or 'shurjopay'
            'roi_disbursement'  => false,
            'run_roi_calc'      => true,
        ]);


        // 2. Create Invoice
        $invoice = Invoice::create([
            'invoice_no'        => $investment->invoice_no,
            'type'              => 6, // Investment type
            'amount'            => $amount,
            'investor_id'       => $investor->id,
            'project_id'        => $project->id,
            'investment_id'     => $investment->id,
        ]);

        // 3. Generate a unique Wallet Transaction ID
        $latestId = WalletTransaction::max('id') ?? 0;
        $trxId = 'TXN' . date('Ym') . str_pad($latestId + 1, 7, '0', STR_PAD_LEFT);

        // 4. Create Wallet Transaction record
        // This provides a unified history, even for external payments.
        $walletTransaction = WalletTransaction::create([
            'project_id'        => $project->id,
            'invoice_no'        => $invoice->invoice_no,
            'trx_id'            => $trxId,
            'wallet_id'         => $wallet->id,
            'type'              => 'investment',
            'amount'            => $amount,
            'direction'         => ($media === 'wallet') ? 'out' : 'in', // 'out' for wallet deduction, 'in' for external funds via shurjopay
            'debit_account_id'  => null,
            'credit_account_id' => null,
            'description'       => "Investment in project: {$project->name} via {$media}"
        ]);

        // 5. Send Notification
        if ($investor->email) {
            // Using a more specific notification class is recommended
            $investor->notify(new InvestmentConfirmation($investment, $walletTransaction));
        }
    }

}
