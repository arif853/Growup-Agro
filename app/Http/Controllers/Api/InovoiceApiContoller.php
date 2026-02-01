<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Admin\Investment\DepositRequest;
use App\Models\Admin\Investment\Investor;
use App\Models\Admin\Investment\ProjectInvestorRoiShowing;
use App\Models\Admin\Investment\Wallet;
use App\Models\Admin\Investment\WalletTransaction;
use App\Models\Ecommerce\ProductOrder;
use App\Models\Investment\GrowUp\ProjectInvestment;
use App\Models\Invoice;
use App\Models\Website\Setting;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Mccarlosen\LaravelMpdf\Facades\LaravelMpdf as PDF;
use Mpdf\Mpdf;

class InovoiceApiContoller extends Controller
{
    //
    public function investmentsApi(Request $request)
    {
        $investor = Investor::where('investor_code', $request->investor_code)->first();

        if (!$investor) {
            return response()->json([
                'status' => 'error',
                'message' => 'Investor not found'
            ], 404);
        }

        $investorId = $investor->id;

        // Base query
        $query = ProjectInvestment::with(['project.projectCategory', 'walletTransaction'])
            ->where('investor_id', $investorId)
            ->orderBy('created_at', 'desc');

        // Apply search if provided
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->whereHas('project', function ($sub) use ($search) {
                    $sub->where('project_name', 'like', "%{$search}%")
                        ->orWhere('project_code', 'like', "%{$search}%");
                })
                    ->orWhere('amount', 'like', "%{$search}%")
                    ->orWhere('invoice_no', 'like', "%{$search}%");
            });
        }

        $investments = $query->get();

        // Transform for API
        $data = $investments->map(function ($inv) {
            $project = $inv->project;
            return [
                'investment_id' => $inv->id,
                'invoice_no' => $inv->invoice_no,
                'amount' => number_format($inv->amount, 2),
                'created_at' => $inv->created_at->format('d M, Y H:i'),

                // ✅ Project info
                'project' => [
                    'id' => $project->id,
                    'name' => $project->project_name,
                    'code' => $project->project_code,
                    'category' => $project->projectCategory?->project_category_name ?? 'N/A',
                    'progress' => $project->calculateProgress(), // already exists
                    'start_date' => \Carbon\Carbon::parse($project->project_start_date)->format('d M, Y'),
                    'end_date' => \Carbon\Carbon::parse($project->project_end_date)->format('d M, Y'),
                ],

                // ✅ Wallet Transaction
                'transaction' => $inv->walletTransaction ? [
                    'id' => $inv->walletTransaction->id,
                    'type' => $inv->walletTransaction->transaction_type,
                    'status' => $inv->walletTransaction->status,
                    'reference' => $inv->walletTransaction->reference,
                ] : null,
            ];
        });

        return response()->json([
            'status' => 'success',
            'investments' => $data
        ]);
    }


    public function rechargeApi(Request $request)
    {
        $investor = Investor::where('investor_code', $request->investor_code)->first();

        if (!$investor) {
            return response()->json([
                'status' => 'error',
                'message' => 'Investor not found'
            ], 404);
        }

        $investorId = $investor->id;

        $wallet = Wallet::where('investor_id', $investor->id)->first();

        // Get deposits (no pagination unless needed)
        $deposits = DepositRequest::with('walletTransaction')
            ->where('investor_id', $investor->id)
            ->latest()
            ->get();

        // Transform for API
        $data = $deposits->map(function ($deposit, $key) {
            // Payment method mapping
            $methods = [
                'bank' => 'Bank Transfer',
                'bkash' => 'BKash',
                'nagad' => 'Nagad',
                'rocket' => 'Rocket',
                'shurjopay' => 'Shurjo Pay',
            ];
            $method = $methods[$deposit->payment_method] ?? ucfirst($deposit->payment_method);

            // Status mapping with badge info
            $status = strtolower($deposit->status);

            return [
                'sl' => $key + 1,
                'date' => $deposit->created_at->format('d M Y'),
                'amount' => number_format($deposit->amount, 2) . ' BDT',
                'method' => $method,
                'invoice_no' => $deposit->walletTransaction->invoice_no ?? 'N/A',
                'status' => $status,
                'note' => $deposit->note ?? '---',
                'invoice_url' => $deposit?->walletTransaction?->invoice_no
                    ? route('invoice.pdf', $deposit->walletTransaction->invoice_no)
                    : null,
                'invoice_download_url' => $deposit?->walletTransaction?->invoice_no
                    ? route('invoice.pdf', $deposit->walletTransaction->invoice_no)
                    : null,
            ];
        });

        return response()->json([
            'status' => 'success',
            'investor' => [
                'id' => $investor->id,
                'name' => $investor->name,
                'wallet' => [
                    'id' => $wallet?->id,
                    'balance' => number_format($wallet?->balance ?? 0, 2) . ' BDT',
                ],
            ],
            'recharges' => $data
        ]);
    }

    public function roi(Request $request)
    {
        $investor = Investor::where('investor_code', $request->investor_code)->first();

        $investorId = $investor->id;

        $investments = ProjectInvestment::with(['project.projectCategory'])
            ->where('investor_id', $investorId)
            ->where('roi_disbursement', 1)
            ->whereHas('project', function ($q) {
                $q->where('project_end_date', '<', now()); // matured projects only
            })
            ->orderBy('created_at', 'desc')
            ->get();

        $data = $investments->map(function ($row) use ($investor) {
            $project = $row->project;

            $totalROI = WalletTransaction::where('wallet_id', $investor->wallet->id)
                ->where('project_id', $row->project_id)
                ->where('type', 'project_roi')
                ->sum('amount');

            return [
                'project_name' => $project->project_name,
                'project_code' => $project->project_code,
                'project_category' => $project?->projectCategory?->project_category_name,
                'invoice_no' => $row->invoice_no ?? 'N/A',
                'amount_invested' => $row->amount,
                'total_roi' => $totalROI,
                'currency' => 'BDT',
            ];
        });

        return response()->json([
            'status' => true,
            'data' => $data
        ]);
    }

    public function investmentreturn(Request $request)
    {
        $investor = Investor::where('investor_code', $request->investor_code)->first();

        $investorId = $investor->id;

        $investments = ProjectInvestment::with(['project.projectCategory'])
            ->where('investor_id', $investorId)
            ->where('roi_disbursement', 1)
            ->whereHas('project', function ($q) {
                $q->where('project_end_date', '<', now()); // matured projects only
            })
            ->orderBy('created_at', 'desc')
            ->get();

        $data = $investments->map(function ($row) use ($investor) {
            $project = $row->project;

            $totalCapitalReturn = WalletTransaction::where('wallet_id', $investor->wallet->id)
                ->where('project_id', $row->project_id)
                ->where('type', 'project_capital_back_to_wallet')
                ->sum('amount');

            return [
                'project_name' => $project->project_name,
                'project_code' => $project->project_code,
                'project_category' => $project?->projectCategory?->project_category_name,
                'invoice_no' => $row->invoice_no ?? 'N/A',
                'amount_invested' => $row->amount,
                'capital_return' => $totalCapitalReturn,
                'currency' => 'BDT',
                'view_invoice_url' => $row->invoice_no
                    ? route('investmentreturn.pdf', $row->invoice_no)
                    : null,
                'download_invoice_url' => $row->invoice_no
                    ? route('investmentreturn.pdf', $row->invoice_no) . '?download=1'
                    : null,
            ];
        });

        return response()->json([
            'status' => true,
            'data' => $data
        ]);
    }

    public function place_order(Request $request)
    {
        DB::beginTransaction();

        try {
            $investor = Investor::where('investor_code', $request->investor_code)->first();
            if (!$investor) {
                return response()->json(['error' => 'Unauthorized'], 401);
            }

            $validated = $request->validate([
                'product_id' => 'required|exists:products,id',
                'total_price' => 'required|numeric',
                'comment' => 'nullable|string',
            ]);

            $orderData = [
                'customer_id' => null, // API does not use customer
                'product_id' => $validated['product_id'],
                'investor_id' => $investor->id,
                'order_completed_at' => now(),
                'comment' => $validated['comment'] ?? null,
                'delivery_address' => $investor->address,
                'contact_no' => $investor->phone,
                'email' => $investor->email,
                'total_order_price' => $validated['total_price'],
                'total_payable' => $validated['total_price'],
                'order_status' => 2,
                'payment_type' => 1,
            ];

            $order = ProductOrder::create($orderData);

            $invoice = Invoice::create([
                'product_order_id' => $order->id,
                'invoice_no' => (Invoice::max('invoice_no') ?? 0) + 1,
                'amount' => $order->total_order_price,
                'type' => 9,
            ]);

            $order->update(['invoice_no' => $invoice->invoice_no]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Order placed successfully',
                'order' => $order,
                'invoice' => $invoice,
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('API order creation failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => 'Order could not be placed. Please try again.',
            ], 500);
        }
    }


    // public function downloadTaxCertificate(Request $request, $fiscal_year_start)
    // {
    //     $investor = Investor::where('investor_code', $request->investor_code)->first();
    //     if (!$investor) {
    //         return response()->json(['error' => 'Unauthorized'], 401);
    //     }
    //     $investor_id = $investor->id;

    //     $fiscalStart = Carbon::parse($fiscal_year_start)->startOfDay();
    //     $fiscalEnd = $fiscalStart->copy()->addYear()->subDay()->endOfDay();

    //     // Get projects that ended within fiscal year and belong to this investor
    //     $projects = ProjectInvestorRoiShowing::with('project')
    //         ->where('investor_id', $investor_id)
    //         ->whereHas('project', function ($query) use ($fiscalStart, $fiscalEnd) {
    //             $query->whereBetween('project_end_date', [$fiscalStart, $fiscalEnd]);
    //         })
    //         ->get()
    //         ->groupBy('project_id');

    //     if ($projects->isEmpty()) {
    //         return response()->json(['error' => 'no certificates found'], 401);
    //     }

    //     $project_details = $projects->map(function ($rois) {
    //         $projectRoi = $rois->sum('roi_amount');
    //         return [
    //             'project' => $rois->first()->project,
    //             'roi_amount' => $projectRoi,
    //             'vat' => $projectRoi * 0.15,
    //         ];
    //     })->values();

    //     $totalRoi = $project_details->sum('roi_amount');
    //     $totalVat = $project_details->sum('vat');
    //     $setting = Setting::first();

    //     // Configure mPDF watermark with logo
    //     config([
    //         'pdf.watermark_image_path' => public_path('storage/' . ($setting?->favicon ?? 'default-logo.png')),
    //         'pdf.show_watermark_image' => true,
    //         'pdf.watermark_image_alpha' => 0.1,
    //         'pdf.watermark_image_size' => 'F',
    //         'pdf.watermark_image_position' => 'P',
    //     ]);

    //     $data = [
    //         'investor' => $investor,
    //         'fiscal_year' => ['start' => $fiscalStart, 'end' => $fiscalEnd],
    //         'roi_total' => $totalRoi,
    //         'tax' => $totalVat,
    //         'net_roi' => $totalRoi - $totalVat,
    //         'project_details' => $project_details,
    //         'setting' => $setting,
    //     ];

    //     $pdf = PDF::loadView('investor.certificates.tax-certificate-pdf', $data);
    //     $filename = 'tax-certificate-' . $fiscalStart->format('Y') . '-' . $fiscalEnd->format('Y') . '.pdf';
    //     return $pdf->download($filename);
    // }

public function downloadTaxCertificate(Request $request, $fiscal_year_start)
{
    $investor = Investor::where('investor_code', $request->investor_code)->first();
        if (!$investor) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }
        $investor_id = $investor->id;

    // Recalculate fiscal year using same logic as taxCertificates()
    $parsedStart = Carbon::parse($fiscal_year_start);
    $fiscalYear = $parsedStart->month < 7 ? $parsedStart->year - 1 : $parsedStart->year;

    $fiscalStart = Carbon::create($fiscalYear, 7, 1)->startOfDay();
    $fiscalEnd   = Carbon::create($fiscalYear + 1, 6, 30)->endOfDay();

    // Get projects that ended within fiscal year and belong to this investor
    $projects = ProjectInvestorRoiShowing::with('project')
        ->where('investor_id', $investor_id)
        ->whereHas('project', function ($query) use ($fiscalStart, $fiscalEnd) {
            $query->whereBetween('project_end_date', [$fiscalStart, $fiscalEnd]);
        })
        ->get()
        ->groupBy('project_id');

    if ($projects->isEmpty()) {
        return redirect()->back()->with('error', 'No project found for the selected fiscal year.');
    }

    $project_details = $projects->map(function ($rois) use ($investor_id) {
        $projectRoi = $rois->sum('roi_amount');
        $totalInvestment = ProjectInvestment::where('investor_id', $investor_id)
            ->where('project_id', $rois->first()->project->id)
            ->sum('amount');
        $invoice_no = ProjectInvestment::where('investor_id', $investor_id)
            ->where('project_id', $rois->first()->project->id)
            ->value('invoice_no');

        return [
            'project'          => $rois->first()->project,
            'roi_amount'       => $projectRoi,
            'vat'              => $projectRoi * 0.15,
            'total_investment' => $totalInvestment,
            'invoice_no'       => $invoice_no,
        ];
    })->values();

    $totalRoi = $project_details->sum('roi_amount');
    $totalVat = $project_details->sum('vat');
    $setting = Setting::first();

    // Configure mPDF watermark with logo
    config([
        'pdf.watermark_image_path'   => public_path('storage/' . ($setting?->favicon ?? 'default-logo.png')),
        'pdf.show_watermark_image'   => true,
        'pdf.watermark_image_alpha'  => 0.1,
        'pdf.watermark_image_size'   => 'F',
        'pdf.watermark_image_position' => 'P',
    ]);

    $data = [
        'investor'        => $investor,
        'fiscal_year'     => ['start' => $fiscalStart, 'end' => $fiscalEnd],
        'roi_total'       => $totalRoi,
        'tax'             => $totalVat,
        'net_roi'         => $totalRoi - $totalVat,
        'project_details' => $project_details,
        'setting'         => $setting,
    ];

    $pdf = PDF::loadView('investor.certificates.tax-certificate-pdf', $data);
    $filename = 'tax-certificate-' . $fiscalStart->format('Y') . '-' . $fiscalEnd->format('Y') . '.pdf';

  return $pdf->download($filename);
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

        $mpdf->Output('roi-invoice.pdf', 'D'); // Download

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

        $mpdf->Output('investmentreturn-invoice.pdf', 'D'); // Download

    }

}
