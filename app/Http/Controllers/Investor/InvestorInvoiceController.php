<?php

namespace App\Http\Controllers\Investor;

use Mpdf\Mpdf;
use Illuminate\Http\Request;
use App\Models\Website\Setting;
use App\Http\Controllers\Controller;
use App\Models\Admin\Investment\Wallet;
use PhpOffice\PhpSpreadsheet\Writer\Pdf;
use Yajra\DataTables\Facades\DataTables;
use App\Models\Admin\Investment\Investor;
use App\Models\Admin\Investment\DepositRequest;
use App\Models\Admin\Investment\WalletTransaction;
use App\Models\Investment\GrowUp\ProjectInvestment;

class InvestorInvoiceController extends Controller
{

    public function investment(Request $request)
    {
        $investor = Investor::find(auth()->id());
        $investorId = $investor->id;

        if ($request->ajax()) {
            $investments = ProjectInvestment::with(['project.projectCategory', 'walletTransaction'])
                ->where('investor_id', $investorId)
                ->orderBy('created_at', 'desc');

            return DataTables::of($investments)
                ->addIndexColumn()
                ->addColumn('project_info', function ($row) {
                    $project = $row->project;
                    $progress = $project->calculateProgress();
                    return view('investor.invoice.partials.project_info', compact('project', 'progress'))->render();
                })
                ->addColumn('investment_details', function ($row) {
                    return view('investor.invoice.partials.investment_details', compact('row'))->render();
                })
                ->addColumn('invoice_no', function ($row) {
                    return view('investor.invoice.partials.invoice_no', compact('row'))->render();
                })
                ->addColumn('action', function ($row) {
                    return view('investor.invoice.partials.action', compact('row'))->render();
                })
                ->filter(function ($query) use ($request) {
                    if ($request->has('search') && $request->search['value']) {
                        $search = $request->search['value'];

                        $query->where(function ($q) use ($search) {
                            // Search in related project (project_name or id)
                            $q->whereHas('project', function ($sub) use ($search) {
                                $sub->where('project_name', 'like', "%{$search}%")
                                    ->orWhere('project_code', 'like', "%{$search}%");
                            });

                            // Search in amount
                            $q->orWhere('amount', 'like', "%{$search}%");

                            // Search in invoice_no
                            $q->orWhere('invoice_no', 'like', "%{$search}%");
                        });
                    }
                })
                ->rawColumns(['project_info', 'investment_details', 'invoice_no', 'action'])
                ->make(true);
        }

        return view('investor.invoice.index');
    }

public function roi(Request $request)
{
    $investor = Investor::find(auth()->id());
    $investorId = $investor->id;

    if ($request->ajax()) {
        $investments = ProjectInvestment::with(['project.projectCategory', 'walletTransaction'])
            ->where('investor_id', $investorId)
            ->where('roi_disbursement', 1)
            ->whereHas('project', function($q) {
                $q->where('project_end_date', '<', now()); // only matured projects
            })
            ->orderBy('created_at', 'desc');

        return DataTables::of($investments)
            ->addIndexColumn()
            ->addColumn('project_info', function ($row) {
                $project = $row->project;
                $progress = $project->calculateProgress();
                return view('investor.invoice.partials.project_info', compact('project', 'progress'))->render();
            })
            ->addColumn('roi_details', function($row) use ($investor) {
                $totalROI = WalletTransaction::where('wallet_id', $investor->wallet->id)
                    ->where('project_id', $row->project_id)
                    ->where('type', 'project_roi')
                    ->sum('amount');
                return view('investor.invoice.partials.roi_details', [
                    'totalROI' => $totalROI,
                ])->render();
            })
            ->addColumn('invoice_no', function ($row) {
                return view('investor.invoice.partials.invoice_no', compact('row'))->render();
            })
            ->addColumn('roi_action', function ($row) {
                return view('investor.invoice.partials.roi_action', compact('row'))->render();
            })
            ->filter(function ($query) use ($request) {
                if ($request->has('search') && $request->search['value']) {
                    $search = $request->search['value'];

                    $query->where(function ($q) use ($search) {
                        $q->whereHas('project', function ($sub) use ($search) {
                            $sub->where('project_name', 'like', "%{$search}%")
                                ->orWhere('project_code', 'like', "%{$search}%");
                        })
                        ->orWhere('amount', 'like', "%{$search}%")
                        ->orWhere('invoice_no', 'like', "%{$search}%");
                    });
                }
            })
            ->rawColumns(['project_info', 'roi_details', 'invoice_no', 'roi_action'])
            ->make(true);
    }

    return view('investor.invoice.roi');
}


public function roiPDF($invoiceNo)
{
    // Load the investment with relations
    $investment = ProjectInvestment::with(['investor', 'walletTransaction', 'project'])
        ->where('invoice_no', $invoiceNo)
        ->firstOrFail();

    $investor = $investment->investor;
    $project = $investment->project;

    $setting = Setting::first();

    // Calculate total ROI for this investor & project
    $totalROI = WalletTransaction::where('wallet_id', $investor->wallet->id)
                ->where('project_id', $project->id)
                ->where('type', 'project_roi')
                ->sum('amount');
    $walletTransaction = WalletTransaction::where('wallet_id', $investor->wallet->id)
    ->where('type', 'project_roi')
    ->first();


    // Render Blade view to HTML
    $html = view('investor.invoice.pdf.roi_invoice', [
        'walletTransaction' => $walletTransaction,
        'investor' => $investor,
        'investment' => $investment,
        'totalROI' => $totalROI,
        'setting' => $setting
    ])->render();

    // Generate PDF
    $mpdf = new Mpdf();
    $mpdf->WriteHTML($html);

    if(request()->has('download')){
        $mpdf->Output('roi-invoice.pdf','D'); // Download
    } else {
        $mpdf->Output('roi-invoice.pdf','I'); // View in browser
    }
}





public function investmentreturn(Request $request)
{
    $investor = Investor::find(auth()->id());
    $investorId = $investor->id;

    if ($request->ajax()) {
        $investments = ProjectInvestment::with(['project.projectCategory', 'walletTransaction'])
            ->where('investor_id', $investorId)
            ->where('roi_disbursement', 1)
            ->whereHas('project', function($q) {
                $q->where('project_end_date', '<', now()); // only matured projects
            })
            ->orderBy('created_at', 'desc');

        return DataTables::of($investments)
            ->addIndexColumn()
            ->addColumn('project_info', function ($row) {
                $project = $row->project;
                $progress = $project->calculateProgress();
                return view('investor.invoice.partials.project_info', compact('project', 'progress'))->render();
            })
            ->addColumn('capital_return_details', function($row) use ($investor) {
                    $totalCapitalReturn = WalletTransaction::where('wallet_id', $investor->wallet->id)
                        ->where('project_id', $row->project_id)
                        ->where('type', 'project_capital_back_to_wallet')
                        ->sum('amount');
                    return view('investor.investment-history.partials.capital_return_details', [
                        'totalCapitalReturn' => $totalCapitalReturn,
                        'projectId' => $row->project_id
                    ])->render();
                })
            ->addColumn('invoice_no', function ($row) {
                return view('investor.invoice.partials.invoice_no', compact('row'))->render();
            })
            ->addColumn('capitalreturn_action', function ($row) {
                return view('investor.invoice.partials.capitalreturn_action', compact('row'))->render();
            })
            ->filter(function ($query) use ($request) {
                if ($request->has('search') && $request->search['value']) {
                    $search = $request->search['value'];

                    $query->where(function ($q) use ($search) {
                        $q->whereHas('project', function ($sub) use ($search) {
                            $sub->where('project_name', 'like', "%{$search}%")
                                ->orWhere('project_code', 'like', "%{$search}%");
                        })
                        ->orWhere('amount', 'like', "%{$search}%")
                        ->orWhere('invoice_no', 'like', "%{$search}%");
                    });
                }
            })
            ->rawColumns(['project_info', 'capital_return_details', 'invoice_no', 'capitalreturn_action'])
            ->make(true);
    }

    return view('investor.invoice.investmentreturn');
}


public function investmentreturnPDF($invoiceNo)
{
    // Load the investment with relations
    $investment = ProjectInvestment::with(['investor', 'walletTransaction', 'project'])
        ->where('invoice_no', $invoiceNo)
        ->firstOrFail();

    $investor = $investment->investor;
    $project = $investment->project;

    $setting = Setting::first();

    // Calculate total ROI for this investor & project
    $capitalreturn = WalletTransaction::where('wallet_id', $investor->wallet->id)
                ->where('project_id', $project->id)
                ->where('type', 'project_capital_back_to_wallet')
                ->sum('amount');
    $walletTransaction = WalletTransaction::where('wallet_id', $investor->wallet->id)
    ->where('type', 'project_capital_back_to_wallet')
    ->first();


    // Render Blade view to HTML
    $html = view('investor.invoice.pdf.investmentreturn_invoice', [
        'walletTransaction' => $walletTransaction,
        'investor' => $investor,
        'investment' => $investment,
        'capitalreturn' => $capitalreturn,
        'setting' => $setting
    ])->render();

    // Generate PDF
    $mpdf = new Mpdf();
    $mpdf->WriteHTML($html);

    if(request()->has('download')){
        $mpdf->Output('investmentreturn-invoice.pdf','D'); // Download
    } else {
        $mpdf->Output('investmentreturn-invoice.pdf','I'); // View in browser
    }
}

    public function recharge() {
        $investor = Investor::find(auth()->id());
        $wallet = Wallet::where('investor_id', $investor->id)->first();
        $deposits = DepositRequest::where('investor_id', $investor->id)->latest()->paginate(10);
        return view('investor.invoice.recharge',compact(
            'investor','wallet','deposits'
        ));
    }

}


