<?php

namespace App\Http\Controllers\Api;

use Carbon\Carbon;
use App\Models\Invoice;
use Illuminate\Http\Request;
use App\Models\Website\Setting;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\View;
use App\Notifications\DepositRecharge;
use App\Models\Admin\Investment\Wallet;
use App\Models\Admin\Investment\Investor;
use Illuminate\Support\Facades\Validator;
use App\Models\Admin\Investment\DepositRequest;
use App\Models\Admin\Investment\WithdrawRequest;
use App\Models\Admin\Investment\WalletTransaction;
use App\Models\Investment\GrowUp\ProjectInvestment;
use Mccarlosen\LaravelMpdf\Facades\LaravelMpdf as PDF;
use App\Models\Investment\ChartOfAccount\ChartOfAccount;
use App\Models\Investment\ChartOfAccount\ChartOfAccountInvestor;

class InvestmentController extends Controller
{
    //
    public function investmentHistory(Request $request)
    {
        $baseUrl = url('/');

        // Find investor by code
        $investor = Investor::where('investor_code', $request->investor_code)->first();
        if (!$investor) {
            return response()->json([
                'success' => false,
                'message' => 'Investor not found'
            ], 404);
        }

        $investorId = $investor->id;

        // Grouped investments per project
        $investments = ProjectInvestment::with('project.projectCategory')
            ->where('investor_id', $investorId)
            ->selectRaw('project_id,
                     MIN(investment_date) as first_investment_date,
                     SUM(amount) as total_investment,
                     COUNT(*) as investment_count')
            ->groupBy('project_id')
            ->get();

        // Count total distinct projects
        $totalProjects = ProjectInvestment::where('investor_id', $investorId)
            ->distinct('project_id')
            ->count('project_id');

        $walletId = $investor->wallet->id ?? null;

        // Format the data
        $data = $investments->map(function ($investment, $index) use ($totalProjects, $baseUrl, $walletId) {
            $project = $investment->project;
            $progress = $project?->calculateProgress() ?? 0;
            $projectImage = $project?->image ? asset('storage/' . $project->image) : null;

            // Calculate ROI
            $totalROI = WalletTransaction::where('wallet_id', $walletId)
                ->where('project_id', $investment->project_id)
                ->where('type', 'project_roi')
                ->sum('amount');

            // Calculate Capital Return
            $totalCapitalReturn = WalletTransaction::where('wallet_id', $walletId)
                ->where('project_id', $investment->project_id)
                ->where('type', 'project_capital_back_to_wallet')
                ->sum('amount');

            return [
                'sl'                    => $index + 1, // 🔹 Serial number
                'project_id'            => $project->id ?? null,
                'project_title'         => $project->project_name ?? null,
                'project_category'      => $project?->projectCategory->project_category_name ?? null,
                'first_investment_date' => $investment->first_investment_date,
                'total_investment'      => (float) $investment->total_investment,
                'investment_count'      => $investment->investment_count,
                'project_progress'      => $progress,
                'roi_details'           => (float) $totalROI,
                'capital_return_details' => (float) $totalCapitalReturn,
                'status'                => $progress >= 100 ? 'Completed' : 'Running',
                'project_image'         => $projectImage,
                'total_projects'        => $totalProjects
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

    public function wallet_history(Request $request)
    {
        $investor = Investor::where('investor_code', $request->investor_code)->first();
        if (!$investor) {
            return response()->json([
                'success' => false,
                'message' => 'Investor not found'
            ], 404);
        }
        $transactions = collect();
        if ($investor?->wallet) {
            $transactions = $investor->wallet->walletTransactions()
                ->with('withdrawRequest') // eager load to avoid N+1 problem
                ->orderByDesc('id')
                ->get()
                ->map(function ($transaction) {
                    return [
                        'id' => $transaction->id,
                        'invoice_no' => $transaction->invoice_no,
                        'project_id' => $transaction->project_id,
                        'trx_id' => $transaction->trx_id,
                        'wallet_id' => $transaction->wallet_id,
                        'type' => $transaction->type,
                        'amount' => number_format($transaction->amount, 2, '.', ''),
                        'direction' => $transaction->direction,
                        'credit_account_id' => $transaction->credit_account_id,
                        'debit_account_id' => $transaction->debit_account_id,
                        'note' => $transaction->note,
                        'recharge_id' => $transaction->recharge_id,
                        'deposit_request_id' => $transaction->deposit_request_id,
                        'withdraw_request_id' => $transaction->withdraw_request_id,
                       'created_at' => $transaction && $transaction->created_at ? $transaction->created_at->toDateTimeString() : null,
                        'updated_at' => $transaction && $transaction->updated_at ? $transaction->updated_at->toDateTimeString() : null,
                        'status' => ($transaction->type === 'deposit' && $transaction->depositRequest)
                                        ? $transaction->depositRequest->status
                                        : (($transaction->type === 'withdraw' && $transaction->withdrawRequest)
                                            ? $transaction->withdrawRequest->status
                                            : 'Pending'),
                        'actioned_by'=> $transaction->depositRequest->actionedBy->name ?? '',


                    ];
                });
        }
        return response()->json([
            'success' => true,
            'data' => $transactions
        ]);
    }

    public function apiStore(Request $request)
    {

        $data = $request->validate([
            'amount' => 'required|numeric|min:1',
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

         $investor = Investor::where('investor_code', $request->investor_code)->first();
        if (!$investor) {
            return response()->json([
                'message' => 'Investor not found',
            ], 404);
        }
        $wallet = Wallet::where('investor_id', $investor->id)->first();

        DB::beginTransaction();

        try {
            // Step 2: Create withdraw request
            $withdraw = new WithdrawRequest();
            $withdraw->investor_id = $investor->id;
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

            $wallet->decrement('balance', $request->amount);
            $wallet->update(['last_updated_at' => now()]);


            // Invoice
            $invoiceType = in_array($data['method'], ['bank', 'bkash', 'nagad', 'rocket']) ? 2 : null;
            $invoice = Invoice::create([
                'invoice_no'   => (Invoice::max('invoice_no') ?? 0) + 1,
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
                'type' => 'withdraw',
                'amount' => $withdraw->amount,
                'direction' => 'out',
                // 'debit_account_id' => 2,
                // 'credit_account_id' => 3,
                'withdraw_request_id' => $withdraw->id,
            ]);


            if( $investor->email){
                $type = "withdraw";
                $deposit = null;
                $recharge = null;
                $investment = null;

                $investor->notify(new DepositRecharge($investor, $deposit, $recharge, $investment, $withdraw, $walletTransaction, $type));
            }

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Withdraw request created successfully.',
                'data' => [
                    'withdraw_id' => $withdraw->id,
                    'invoice_no' => $invoice->invoice_no,
                    'trx_id' => $trxId
                ]
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', $e->getMessage());
        }



    }


    public function getProjectInvestments(Request $request,)
    {
        $projectId = $request->project_id;
        if (!$projectId) {
            return response()->json([
                'success' => false,
                'message' => 'Please provide correct project id.'
            ], 401);
        }
        // Get authenticated investor
        $investor = Investor::where('investor_code', $request->investor_code)->first();

        if (!$investor) {
            return response()->json([
                'success' => false,
                'message' => 'Investor not authenticated.'
            ], 401);
        }

        // Fetch investments for this investor and project
        $investments = ProjectInvestment::where('investor_id', $investor->id)
            ->where('project_id', $projectId)
            ->get();

        if ($investments->isEmpty()) {
            return response()->json([
                'success' => true,
                'message' => 'No investments found for this project.',
                'data' => []
            ]);
        }

        return response()->json([
            'success' => true,
            'data' => $investments
        ]);
    }


    public function invoicePdf($invoice_no)
    {
        $invoice = Invoice::where('invoice_no', $invoice_no)->firstOrFail();
        $investor = Investor::where('id', $invoice->investor_id)->firstOrFail();
        $transaction = WalletTransaction::where('invoice_no', $invoice_no)->firstOrFail();

        // Render blade view to HTML
        $html = View::make('pdfs.invoicepdf', compact('invoice', 'investor', 'transaction'))->render();

        $setting = Setting::first();

        config([
            'pdf.watermark_image_path' => public_path('storage/' . ($setting?->favicon ?? 'default-logo.png')),
            'pdf.show_watermark_image' => true,
            'pdf.watermark_image_alpha'     => 0.1,
            'pdf.watermark_image_size'      => 'F', // 'D' = default size, or use [w, h]
            'pdf.watermark_image_position'  => 'P', // 'P' = behind page content
        ]);

        // Generate PDF using Laravel-MPDF
        $pdf = PDF::loadHTML($html);

        // Return or stream the PDF
        return $pdf->download('invoice.pdf');
    }

    public function investor_deposit_history(Request $request)
    {
        $investor = Investor::where('investor_code', $request->investor_code)->first();
        if (!$investor) {
            return response()->json([
                'success' => false,
                'message' => 'Investor not found'
            ], 404);
        }

        // Eager load walletTransaction
        $depositHistory = DepositRequest::with('walletTransaction')
            ->where('investor_id', $investor->id)
            ->orderByDesc('created_at')
            ->get();

        // Add invoice_no to each deposit item
        foreach ($depositHistory as $deposit) {
            $deposit->invoice_no = optional($deposit->walletTransaction)->invoice_no;
        }

        return response()->json([
            'success' => true,
            'data' => $depositHistory
        ]);
    }


    public function invest_now(Request $request)
    {


        $request->validate([
            'project_id'        => 'required|exists:projects,id',
            'invest_amount'     => 'required|numeric|min:1',
            'investment_media'  => 'required|in:1,2', // 1
        ]);

        $investorId = Investor::where('investor_code', $request->investor_code)->value('id');
        if (!$investorId) {
            return response()->json([
                'success' => false,
                'message' => 'Investor not found.'
            ], 404);

        }



        DB::beginTransaction();

        try {
            // Get wallet
            $wallet = Wallet::where('investor_id', $investorId)->first();

            if (!$wallet) {
                return back()->with('error', 'Wallet not found for investor.');
            }

            if ($wallet->balance < $request->invest_amount) {
                return back()->with('error', 'Insufficient wallet balance.');
            }

            // Decrement wallet balance
            $wallet->decrement('balance', $request->invest_amount);
            $wallet->last_updated_at = now();
            $wallet->save();

            // Create project investment
            $investment = ProjectInvestment::create([
                'project_id'         => $request->project_id,
                'investor_id'        => $investorId,
                'amount'             => $request->invest_amount,
                'investment_date'    => Carbon::now()->toDateString(),
                'invoice_no'         => Invoice::max('invoice_no') + 1 ?? 1,
                'investment_media'   => $request->investment_media,
                'roi_disbursement'   => false,
                'run_roi_calc'       => true,
            ]);

            // Create invoice
            $invoice = Invoice::create([
                'invoice_no'         =>  $investment->invoice_no,
                'type'               => 6,
                'amount'             => $request->invest_amount,
                'investor_id'        => $investorId,
                'project_id'         => $request->project_id,
                'investment_id'      => $investment->id,
            ]);

            // Generate transaction ID
            $latestId = WalletTransaction::max('id') ?? 0;
            $year = date('Y');
            $month = date('m');
            $trxId = 'TXN' . $year . $month . str_pad($latestId + 1, 7, '0', STR_PAD_LEFT);

            // Create wallet transaction
            $walletTransaction = WalletTransaction::create([
                'project_id'         => $request->project_id,
                'invoice_no'         => $invoice->invoice_no,
                'trx_id'             => $trxId,
                'wallet_id'          => $wallet->id,
                'type'               => 'investment',
                'amount'             => $request->invest_amount,
                'direction'          => 'out',
                'debit_account_id'   => null,
                'credit_account_id'  => null,
                // 'debit_account_id'   => $debit_account->id,
                // 'credit_account_id'  => $credit_account,
            ]);

            $investor = Investor::where('id', $investorId)->first();


            if ($investor->email) {
                $deposit = null;
                $recharge = null;
                $withdraw = null;

                $investor->notify(new DepositRecharge($investor, $deposit, $recharge ,$investment, $withdraw, $walletTransaction));
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Investment completed successfully.',
                'data' => [
                    'investment' => $investment,
                    'invoice_no' => $invoice->invoice_no,
                    'trx_id' => $trxId
                ]
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Failed to complete investment: ' . $e->getMessage()], 500);
        }
    }

    }
