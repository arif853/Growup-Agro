<?php

namespace App\Http\Controllers\Admin\Investment;

use App\Models\Invoice;
use Illuminate\Http\Request;
use App\Models\Website\Setting;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Notifications\DepositRecharge;
use App\Models\Admin\Investment\Wallet;
use Yajra\DataTables\Facades\DataTables;
use App\Models\Admin\Investment\Investor;
use App\Models\Admin\Investment\Recharge;
use App\Models\Investment\GrowUp\Project;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use App\Models\Admin\Investment\DepositRequest;
use App\Models\Admin\Investment\WithdrawRequest;
use App\Models\Investment\GrowUp\InvestmentType;
use App\Models\Admin\Investment\WalletTransaction;
use App\Models\Investment\ChartOfAccount\ChartOfAccount;
use App\Models\Investment\ChartOfAccount\ChartOfAccountInvestor;
use App\Models\LoyaltyPointsRecords;
use Illuminate\Support\Facades\View;
use Mccarlosen\LaravelMpdf\Facades\LaravelMpdf as PDF;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response;

class WalletController extends Controller
{
     public function __construct()
    {
        $this->middleware('permission:Recharge Investors',['only'=>['recharge']]);

        $this->middleware('permission:View WalletHistory',['only'=>['walletHistory']]);

        $this->middleware('permission:View WalletDeposit',['only'=>['walletDeposit']]);

        $this->middleware('permission:View Withdraws',['only'=>['withdraw']]);

        $this->middleware('permission:Update Withdraws',['only'=>['withdrawProcess']]);
    }
    public function recharge(Request $request)
    {

        // dd($request->all());
        $validator = Validator::make($request->all(), [
            'investor_id' => 'required|exists:investors,id',
            'amount' => 'required|numeric|min:1',
            'recharge_type' => 'nullable|string|max:120',
            'note' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('show_modal', $request->modal_id);
        }

        // if($request->recharge_type == 'cash'){
        //     $debit_account = ChartOfAccount::where('account_code', '010102')
        //                             ->where('account_group', 1)->first();

        //     $credit_account = ChartOfAccountInvestor::where('investor_id', $request->investor_id)->value('chart_of_account_id');

        // }elseif($request->recharge_type == 'bank'){

        //     $debit_account = ChartOfAccount::where('account_code', '010101')
        //                             ->where('account_group', 1)->first();
        //     $credit_account = ChartOfAccountInvestor::where('investor_id', $request->investor_id)->value('chart_of_account_id');
        // }elseif($request->recharge_type == 'bkash' || $request->recharge_type == 'nagad' || $request->recharge_type == 'rocket'){

        //     $debit_account = ChartOfAccount::where('account_code', '010103')
        //                             ->where('account_group', 1)->first();
        //     $credit_account = ChartOfAccountInvestor::where('investor_id', $request->investor_id)->value('chart_of_account_id');
        // }

        // if (!$debit_account) {
        //     return redirect()->back()
        //         ->with('error', 'Cannot process recharge: Default Chart of Account not configured. Please contact administrator.')
        //         ->withInput()
        //         ->with('show_modal', $request->modal_id);
        // }

        $investor = Investor::find($request->investor_id);
        $investor_id = $investor->id;
        try {
            DB::beginTransaction();

            // Get or create wallet
            $wallet = Wallet::firstOrCreate(
                ['investor_id' => $investor_id],
                ['balance' => 0]
            );

            // Update wallet balance
            $wallet->increment('balance', $request->amount);
            $wallet->last_updated_at = now();
            $wallet->save();

            // Create recharge record
            $recharge = Recharge::create([
                'recharge_by' => Auth::id(),
                'investor_id' => $investor_id,
                'amount' => $request->amount,
                'note' => $request->note,
            ]);
            $rechargeId = $recharge->id;

            // Generate transaction ID (TXN + 9 digits)
            $latestId = WalletTransaction::max('id') ?? 0;
            $year = date('Y');
            $month = date('m');
            $trxId = 'TXN'.$year . $month . str_pad($latestId + 1, 7, '0', STR_PAD_LEFT);
            // invoice
            $invoiceType = $request->recharge_type === 'cash' ? 1 : (in_array($request->recharge_type, ['bank', 'bkash', 'nagad', 'rocket']) ? 4 : null);

            $rand3 = str_pad((string) random_int(0, 999), 3, '0', STR_PAD_LEFT);
            $month = date('m');
            $year = date('y');
            $invoiceNo = 'R-' . $year . $month . '-' . $rand3;

            $existingInvoice = Invoice::where('invoice_no', $invoiceNo)->first();
            if ($existingInvoice) {
                $rand3 = str_pad((string) random_int(0, 999), 3, '0', STR_PAD_LEFT);
                $invoiceNo = 'R-' . $year . $month . '-' . $rand3;
            }

            $invoice = Invoice::create([
                'invoice_no'   => $invoiceNo,
                'type'         => $invoiceType,
                'amount'       => $request->amount,
                'investor_id'  => $investor_id,
            ]);

            // Create wallet transaction
            $walletTransaction = WalletTransaction::create([
                'invoice_no' => $invoice->invoice_no,
                'trx_id' => $trxId,
                'wallet_id' => $wallet->id,
                'type' => 'recharge',
                'amount' => $request->amount,
                'direction' => 'in',
                'debit_account_id' => 0,
                'credit_account_id' => 0,
                'note' => $request->note,
                'recharge_id' => $rechargeId,
            ]);

            if( $investor->email){
                $type = "recharge";
                $deposit = null;
                $withdraw = null;
                $investment = null;

                $investor->notify(new DepositRecharge($investor, $deposit, $recharge, $investment, $withdraw, $walletTransaction, $type));
            }

            DB::commit();

            return redirect()->back()->with('success', 'Wallet recharged successfully!');
        } catch (ValidationException $e) {
            DB::rollBack();
            return redirect()->back()
                ->withErrors($e->validator)
                ->withInput()
                ->with('show_modal', $request->modal_id); // Added show_modal here
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Failed to recharge wallet: ' . $e->getMessage())
                ->withInput()
                ->with('show_modal', $request->modal_id); // Added show_modal here
        }
    }

    public function walletDeposit(Request $request)
    {
        if ($request->ajax()) {
            $query = WalletTransaction::with([
                    'wallet.investor',
                    'depositRequest.actionedBy',
                    'recharge.rechargeBy',
                    'depositRequest'
                ])
                ->where('type', 'deposit')
                ->when($request->from_date || $request->to_date || $request->status, function ($q) use ($request) {
                    $from = $request->from_date ? $request->from_date . ' 00:00:00' : '1970-01-01 00:00:00';
                    $to   = $request->to_date ? $request->to_date . ' 23:59:59' : now();

                    $q->whereHas('depositRequest', function ($subQuery) use ($from, $to, $request) {
                        $subQuery->whereBetween('created_at', [$from, $to]);
                        if ($request->status) {
                            $subQuery->where('status', $request->status);
                        }
                    });
                })
                ->when($request->search, function ($q) use ($request) {
                    $search = $request->search;
                    $q->whereHas('wallet.investor', function ($sub) use ($search) {
                        $sub->where('name', 'like', "%{$search}%")
                            ->orWhere('investor_code', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%");
                    });
                })
                ->orderBy('id', 'desc');

            return DataTables::of($query)
                ->addColumn('id', fn($row) => $row->id)
                ->addColumn('investor', fn($row) => view('admin.investment.transaction.wallet-deposit.partials.investor', compact('row'))->render())
                ->addColumn('deposit', fn($row) => view('admin.investment.transaction.wallet-deposit.partials.deposit', compact('row'))->render())
                ->addColumn('media', fn($row) => view('admin.investment.transaction.wallet-deposit.partials.media', compact('row'))->render())
                ->addColumn('status', fn($row) => view('admin.investment.transaction.wallet-deposit.partials.status', compact('row'))->render())
                ->addColumn('actioned_by', fn($row) => view('admin.investment.transaction.wallet-deposit.partials.actioned_by', compact('row'))->render())
                ->addColumn('action', fn($row) => view('admin.investment.transaction.wallet-deposit.partials.action', compact('row'))->render())
                ->rawColumns(['investor','deposit','media','status','actioned_by','action'])
                ->make(true);
        }

        return view('admin.investment.transaction.wallet-deposit.index');
    }



    public function process(Request $request, DepositRequest $depositRequest)
    {
        $request->validate([
            'action' => 'required|in:approve,reject',
            'note' => 'required_if:action,reject|nullable|string|max:500',
        ]);

        DB::beginTransaction();

        try {
            if ($request->action === 'approve') {
                // Approve the deposit request
                $depositRequest->update([
                    'status' => 'approved',
                    'actioned_by' => auth()->id(),
                    'actioned_at' => now(),
                    'note' => $request->note,
                ]);

                // Registration Loyalty point

                if($depositRequest->payment_method != 'shurjopay') {
                    $loyaltyPointRecord = LoyaltyPointsRecords::create([
                        'investor_id' => $depositRequest->investor_id,
                        'source_id' => $depositRequest->id,
                        'source_type'=> 'deposit',
                        'points' => 5,
                    ]);

                }



                // Get or create wallet for the investor
                $wallet = Wallet::firstOrCreate(
                    ['investor_id' => $depositRequest->investor_id],
                    ['balance' => 0]
                );

                // Increase wallet balance
                $wallet->increment('balance', $depositRequest->amount);
                $wallet->update(['last_updated_at' => now()]);

                $investor = $depositRequest->investor;
                $walletTransaction = $depositRequest->walletTransaction;
                $deposit = $depositRequest;

                if( $investor->email){
                    $type = "recharge";
                    $recharge = null;
                    $investment = null;
                    $withdraw = null;

                    $investor->notify(new DepositRecharge($investor, $deposit, $recharge, $investment, $withdraw, $walletTransaction, $type));
                }


                DB::commit();
                return response()->json([
                    'success' => true,
                    'message' => 'Deposit request approved and wallet balance updated successfully!'
                ]);
            } else {
                // Reject the deposit request
                $depositRequest->update([
                    'status' => 'rejected',
                    'actioned_by' => auth()->id(),
                    'actioned_at' => now(),
                    'note' => $request->note,
                ]);

                $investor = $depositRequest->investor;
                $walletTransaction = $depositRequest->walletTransaction;
                $deposit = $depositRequest;

                if( $investor->email){
                    $type = "recharge";
                    $recharge = null;
                    $investment = null;
                    $withdraw = null;

                    $investor->notify(new DepositRecharge($investor, $deposit, $recharge, $investment, $withdraw, $walletTransaction, $type));
                }

                DB::commit();
                return response()->json([
                    'success' => true,
                    'message' => 'Deposit request has been rejected!'
                ]);
            }
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong: ' . $e->getMessage()
            ], 500);
        }
    }

    // public function walletHistory(Request $request)
    // {
    //     $search = $request->input('search');

    //     $walletTransactions = WalletTransaction::when($search, function ($query, $search) {
    //         $query->where('trx_id', 'like', "%{$search}%")
    //             ->orWhere('type', 'like', "%{$search}%")
    //             ->orWhereHas('wallet.investor', function ($q) use ($search) {
    //                 $q->where('name', 'like', "%{$search}%")->orWhere('investor_code', 'like', "%{$search}%")->orWhere('phone', 'like', "%{$search}%");
    //             });
    //     })
    //     ->with(['wallet.investor']) // eager load to avoid N+1
    //     ->orderBy('id', 'desc')
    //     ->get();

    //     return view('admin.investment.transaction.wallet-history.index', compact('walletTransactions'));
    // }


    public function walletHistory(Request $request)
    {
        if ($request->ajax()) {
            $query = WalletTransaction::with([
                    'wallet.investor',
                    'depositRequest.actionedBy',
                    'recharge.rechargeBy'
                ])->where('type','investment')
                ->when($request->from_date, function ($q) use ($request) {
                    $q->where('created_at', '>=', $request->from_date . ' 00:00:00');
                })
                ->when($request->to_date, function ($q) use ($request) {
                    $q->where('created_at', '<=', $request->to_date . ' 23:59:59');
                })
                ->orderBy('id', 'desc');

            return DataTables::of($query)
                ->addColumn('id', function($row) {
                    return $row->id;
                })
                ->addColumn('investor_info', function($row) {
                    return view('admin.investment.transaction.wallet-history.partials.investor_info', compact('row'))->render();
                })
                ->addColumn('transaction_info', function($row) {
                    return view('admin.investment.transaction.wallet-history.partials.transaction_info', compact('row'))->render();
                })
                ->addColumn('amount_info', function($row) {
                    return view('admin.investment.transaction.wallet-history.partials.amount_info', compact('row'))->render();
                })
                ->addColumn('status', function($row) {
                    return view('admin.investment.transaction.wallet-history.partials.status', compact('row'))->render();
                })
                ->addColumn('actioned_by', function($row) {
                    return view('admin.investment.transaction.wallet-history.partials.actioned_by', compact('row'))->render();
                })
                ->addColumn('action', function($row) {
                    return view('admin.investment.transaction.wallet-history.partials.action', compact('row'))->render();
                })
                ->filter(function ($query) use ($request) {
                    // Search filter
                    if ($request->has('search') && !empty($request->search)) {
                        $search = $request->search;
                        $query->where(function ($q) use ($search) {
                            $q->where('trx_id', 'like', "%{$search}%")
                              ->orWhere('type', 'like', "%{$search}%")
                              ->orWhereHas('wallet.investor', function ($q2) use ($search) {
                                  $q2->where('name', 'like', "%{$search}%")
                                     ->orWhere('investor_code', 'like', "%{$search}%")
                                     ->orWhere('phone', 'like', "%{$search}%");
                              });
                        });
                    }

                    // Project filter
                    if ($request->has('project_id') && !empty($request->project_id)) {
                        $query->where('project_id', $request->project_id);
                    }
                })


                ->rawColumns(['investor_info', 'transaction_info', 'amount_info', 'status', 'actioned_by', 'action'])
                ->make(true);
        }

        $projects = Project::orderBy('id', 'desc')->get();

        return view('admin.investment.transaction.wallet-history.index', compact('projects'));
    }



    public function withdraw(Request $request)
    {
        if ($request->ajax()) {
            // dd($request->all());
            $query = WithdrawRequest::with(['investor', 'actionedBy'])
                ->when($request->from_date || $request->to_date, function ($q) use ($request) {
                    $from = $request->from_date ? $request->from_date . ' 00:00:00' : '1970-01-01 00:00:00';
                    $to   = $request->to_date ? $request->to_date . ' 23:59:59' : now();
                    $q->whereBetween('created_at', [$from, $to]);
                })
                ->when($request->status && $request->status !== 'all', function ($q) use ($request) {
                    $q->where('status', $request->status);
                })
                ->when($request->search, function ($q) use ($request) {
                    $search = $request->search;
                    $q->whereHas('investor', function ($sub) use ($search) {
                        $sub->where('name', 'like', "%{$search}%")
                            ->orWhere('investor_code', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%");
                    });
                })
                ->orderBy('id', 'desc');

            return DataTables::of($query)
                ->addColumn('id', fn($row) => $row->id)
                ->addColumn('investor', fn($row) => view('admin.investment.transaction.withdraw.partials.investor', compact('row'))->render())
                ->addColumn('withdraw', fn($row) => view('admin.investment.transaction.withdraw.partials.withdraw', compact('row'))->render())
                ->addColumn('date', fn($row) => 'Date: ' . $row->created_at->timezone('Asia/Dhaka')->format('d-m-Y h:i A'))
                ->addColumn('status', fn($row) => view('admin.investment.transaction.withdraw.partials.status', compact('row'))->render())
                ->addColumn('response_by', fn($row) => view('admin.investment.transaction.withdraw.partials.response_by', compact('row'))->render())
                ->addColumn('action', fn($row) => view('admin.investment.transaction.withdraw.partials.action', compact('row'))->render())
                ->rawColumns(['investor', 'withdraw', 'status', 'response_by', 'action'])
                ->make(true);
        }

        $projects = Project::orderBy('id', 'desc')->get();
        return view('admin.investment.transaction.withdraw.index', compact('projects'));
    }

    public function withdrawProcess(Request $request, WithdrawRequest $withdrawRequest)
    {
        $request->validate([
            'action' => 'required|in:approve,reject',
            'note' => 'required_if:action,reject|nullable|string|max:500',
        ]);

        DB::beginTransaction();

        try {
            if ($request->action === 'approve') {
                // Approve the withdraw request
                $withdrawRequest->update([
                    'status' => 'approved',
                    'actioned_by' => auth()->id(),
                    'send_money_at' => now(),
                    'note' => $request->note,
                ]);

                // Get or create wallet for the investor
                $wallet = Wallet::firstOrCreate(
                    ['investor_id' => $withdrawRequest->investor_id],
                    ['balance' => 0]
                );

                // decrement wallet balance
                // $wallet->decrement('balance', $withdrawRequest->amount);
                $wallet->update(['last_updated_at' => now()]);


                $investor = $withdrawRequest->investor;
                $walletTransaction = $withdrawRequest->walletTransaction;
                $withdraw = $withdrawRequest;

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
                    'message' => 'withdraw request approved and wallet balance updated successfully!'
                ]);
            } else {
                // Reject the withdraw request
                $withdrawRequest->update([
                    'status' => 'rejected',
                    'actioned_by' => auth()->id(),
                    'send_money_at' => now(),
                    'note' => $request->note,
                ]);

                $investor = $withdrawRequest->investor;
                $walletTransaction = $withdrawRequest->walletTransaction;
                $withdraw = $withdrawRequest;

                $wallet = Wallet::where('investor_id', $withdrawRequest->investor_id)->firstOrFail();
                $wallet->increment('balance', $withdrawRequest->amount);
                $wallet->update(['last_updated_at' => now()]);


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
                    'message' => 'withdraw request has been rejected!'
                ]);
            }
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong: ' . $e->getMessage()
            ], 500);
        }
    }



    public function allInvoices(Request $request)
    {

        if ($request->ajax()) {
            $query = WalletTransaction::with([
                    'wallet.investor',
                    'depositRequest.actionedBy',
                    'recharge.rechargeBy',
                    'project'
                ])
                ->orderBy('id', 'desc');

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('investor_info', function($row) {
                    return view('admin.investment.all-invoices.partials.investor_info', compact('row'))->render();
                })
                ->addColumn('transaction_info', function($row) {
                    return view('admin.investment.all-invoices.partials.transaction_info', compact('row'))->render();
                })
                ->addColumn('amount_info', function($row) {
                    return view('admin.investment.all-invoices.partials.amount_info', compact('row'))->render();
                })
                ->addColumn('status', function($row) {
                    return view('admin.investment.all-invoices.partials.status', compact('row'))->render();
                })
                ->addColumn('actioned_by', function($row) {
                    return view('admin.investment.all-invoices.partials.actioned_by', compact('row'))->render();
                })
                ->addColumn('action', function($row) {
                    return view('admin.investment.all-invoices.partials.action', compact('row'))->render();
                })
                ->filter(function ($query) use ($request) {
                    // General search functionality
                    // $query->when($request->filled('search'), function ($q) use ($request) {
                    //     $search = $request->search;
                    //     // Group the OR conditions to prevent conflicts with other WHERE clauses
                    //     $q->where(function ($subQ) use ($search) {
                    //         $subQ->where('trx_id', 'like', "%{$search}%")
                    //             ->orWhere('type', 'like', "%{$search}%")
                    //             ->orWhereHas('wallet.investor', function ($relationQ) use ($search) {
                    //                 $relationQ->where('name', 'like', "%{$search}%")
                    //                           ->orWhere('investor_code', 'like', "%{$search}%")
                    //                           ->orWhere('phone', 'like', "%{$search}%");
                    //             });
                    //     });
                    // });

                    $query->when($request->filled('investment_type'), function ($q) use ($request) {
                        $q->whereHas('project', function ($projectQuery) use ($request) {
                            $projectQuery->where('investment_type_id', $request->investment_type);
                        });
                    });

                    $query->when($request->filled('project_id'), function ($q) use ($request) {
                        $q->where('project_id', $request->project_id);
                    });

                    $query->when($request->filled('project_from_date'), function ($q) use ($request) {
                        $q->whereDate('created_at', '>=', $request->project_from_date);
                    });
                    $query->when($request->filled('project_to_date'), function ($q) use ($request) {
                        $q->whereDate('created_at', '<=', $request->project_to_date);
                    });
                })
                ->rawColumns(['investor_info', 'transaction_info', 'amount_info', 'status', 'actioned_by', 'action'])
                ->make(true);
        }

        $investmentTypes = InvestmentType::where('status', true)->get();

        $allprojects = Project::orderBy('id', 'desc')->get();

        return view('admin.investment.all-invoices.index',compact('investmentTypes','allprojects'));
    }



    public function investmentWiseProjects(Request $request)
    {
        $investmentTypeId = $request->input('investment_type');

        $projects = Project::where('investment_type_id', $investmentTypeId)->orderBy('id', 'desc')->get();

        return response()->json([
            'projects' => $projects
        ]);
    }


    public function investmentWiseProjectsInvoices(Request $request)
    {
        $query = WalletTransaction::with([
            'wallet.investor',
            'project'
        ])
        ->whereNotNull('invoice_no')
        ->orderBy('id', 'desc');

        $query->when($request->filled('investment_type'), function ($q) use ($request) {
            $q->whereHas('project', function ($projectQuery) use ($request) {
                $projectQuery->where('investment_type_id', $request->investment_type);
            });
        });

        $query->when($request->filled('project_id'), function ($q) use ($request) {
            $q->where('project_id', $request->project_id);
        });

        $query->when($request->filled('project_from_date'), function ($q) use ($request) {
            $q->whereDate('created_at', '>=', $request->project_from_date);
        });

        $query->when($request->filled('project_to_date'), function ($q) use ($request) {
            $q->whereDate('created_at', '<=', $request->project_to_date);
        });

        $transactions = $query->get();
        $count = $transactions->count();

        if ($count === 0) {
            return response()->json(['message' => 'No invoices found for the selected criteria.'], 404);
        }

        if ($count > 100) {
            return response()->json(['message' => 'Cannot process more than 100 invoices at once.'], 422);
        }

        $zipFileName = 'invoices-' . time() . '.zip';
        $tempDir = storage_path('app\temp');
        $zipPath = $tempDir . DIRECTORY_SEPARATOR . $zipFileName;

        if (!File::isDirectory($tempDir)) {
            File::makeDirectory($tempDir, 0755, true, true);
        }

        $zip = new \ZipArchive();

        if ($zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== TRUE) {
            Log::error('Could not create zip archive at ' . $zipPath);
            return response()->json(['message' => 'Server Error: Could not create the zip file.'], 500);
        }

        foreach ($transactions as $transaction) {
            try {
                $pdfContent = $this->invoicePdf($transaction->invoice_no);
                $pdfFileNameInZip = 'invoice-' . $transaction->invoice_no . '.pdf';
                $zip->addFromString($pdfFileNameInZip, $pdfContent);
            } catch (\Exception $e) {
                Log::error("Failed to generate PDF for invoice #{$transaction->invoice_no}: " . $e->getMessage());
                // The 'continue' keyword skips to the next transaction in the loop.
                continue;
            }
        }

        $zip->close();

        // dd($zipPath);
       // Use the variable holding the zip file's name
        return response()->download($zipPath, $zipFileName)->deleteFileAfterSend(true);
    }

    private function invoicePdf($invoice_no)
    {
        $invoice = Invoice::where('invoice_no', $invoice_no)->firstOrFail();
        $investor = Investor::where('id', $invoice->investor_id)->firstOrFail();
        $transaction = WalletTransaction::where('invoice_no', $invoice_no)->firstOrFail();
        $setting = Setting::first();

        // Render blade view to HTML
        $html = View::make('pdfs.invoicepdf', compact('invoice', 'investor', 'transaction'))->render();

        // Set the watermark configuration dynamically
        config([
            'pdf.watermark_image_path' => public_path('storage/' . ($setting?->favicon ?? 'default-logo.png')),
            'pdf.show_watermark_image' => true,
            'pdf.watermark_image_alpha'     => 0.1,
            'pdf.watermark_image_size'      => 'F', // 'D' = default size, or use [w, h]
            'pdf.watermark_image_position'  => 'P', // 'P' = behind page content
        ]);

        $pdf = PDF::loadHTML($html);

        // Return the raw PDF content as a string
        return $pdf->output();
    }

}
