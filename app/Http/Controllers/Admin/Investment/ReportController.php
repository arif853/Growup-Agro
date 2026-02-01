<?php

namespace App\Http\Controllers\Admin\Investment;

use Carbon\Carbon;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Admin\Investment\Investor;
use App\Models\Investment\GrowUp\Project;
use App\Models\Admin\Investment\WithdrawRequest;
use Mccarlosen\LaravelMpdf\Facades\LaravelMpdf as PDF;
use App\Models\Admin\SystemConfiguration\CompanyInformation;
use App\Models\Investment\GrowUp\ProjectInvestment;

class ReportController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:View ProjectReport',['only'=>['projectReport']]);

        $this->middleware('permission:View InvestmentReport',['only'=>['investmentReport']]);

        $this->middleware('permission:View WithdrawReport',['only'=>['withdrawReport']]);
    }

    public function projectReport(Request $request)
    {
        $query = Project::with(['projectCategory', 'investmentType', 'projectInvestment.investor'])
        ->withCount([
            'projectInvestment as total_investors' => function($query) {
                $query->select(DB::raw('count(distinct investor_id)'));
            }
        ])
        ->withSum('projectInvestment as total_raised', 'amount')
        ->orderBy('project_start_date', 'desc');

        // Apply project status filter
        if ($request->has('status') && $request->status != 'all') {
            $query->where('status', $request->status);
        }

        // Apply date filters
        if ($request->filled('start_date_from')) {
            try {
                $fromDate = Carbon::createFromFormat('Y/m/d', $request->start_date_from)->startOfDay();
                $query->where('project_start_date', '>=', $fromDate);
            } catch (\Exception $e) {
                return redirect()->back()->with('error', 'Invalid start date format. Please use YYYY-MM-DD.');
            }
        }

        if ($request->filled('start_date_to')) {
            try {
                $toDate = Carbon::createFromFormat('Y/m/d', $request->start_date_to)->endOfDay();
                $query->where('project_start_date', '<=', $toDate);
            } catch (\Exception $e) {
                return redirect()->back()->with('error', 'Invalid end date format. Please use YYYY-MM-DD.');
            }
        }

        $projects = $query->get();

        // Check if PDF export is requested
        if ($request->has('export') && $request->export == 'pdf') {
            return $this->generateProjectPdf($projects, $request);
        }

        return view('admin.investment.report.project-report.index', compact('projects'));
    }
    public function investmentReport(Request $request) {

        $query = ProjectInvestment::with(['project', 'investor'])->orderBy('created_at', 'desc');

        // Apply project_id filter
        if ($request->has('project_id') && $request->project_id != 'all') {
            $query->where('project_id', $request->project_id);
        }

        // Apply investor_id filter
        if ($request->has('investor_id') && $request->investor_id != 'all') {
            $query->where('investor_id', $request->investor_id);
        }

        // Apply date filters
        if ($request->filled('from_date')) {
            try {
                $fromDate = Carbon::createFromFormat('Y/m/d', $request->from_date)->startOfDay();
                $query->where('investment_date', '>=', $fromDate);
            } catch (\Exception $e) {
                return redirect()->back()->with('error', 'Invalid from date format. Please use YYYY/MM/DD.');
            }
        }

        if ($request->filled('to_date')) {
            try {
                $toDate = Carbon::createFromFormat('Y/m/d', $request->to_date)->endOfDay();
                $query->where('investment_date', '<=', $toDate);
            } catch (\Exception $e) {
                return redirect()->back()->with('error', 'Invalid to date format. Please use YYYY/MM/DD.');
            }
        }

        $investments = $query->get();

        // Check if PDF export is requested
        if ($request->has('export') && $request->export == 'pdf') {
            return $this->generateInvestmentPdf($investments, $request);
        }

        $projects = Project::orderBy('id', 'desc')->get();
        $investors = Investor::orderBy('id', 'desc')->get();
        return view('admin.investment.report.investment-report.index',compact('projects','investors','investments'));
    }


    protected function generateInvestmentPdf($investments, $request)
    {
        ini_set('max_execution_time', 600);
        $data = [
            'investments' => $investments,
            'companyInformation' => CompanyInformation::first(),
            'filters' => [
                'project_id' => $request->project_id ?? 'all',
                'project_id' => $request->project_id ?? 'all',
                'from_date' => $request->from_date ?? null,
                'to_date' => $request->to_date ?? null,
                'generated_at' => now()->format('Y/m/d H:i:s'),
            ]
        ];

        $pdf = PDF::loadView('pdfs.investment-report-pdf', $data, [], [
            'mode' => 'utf-8',
            'format' => 'A4',
            'orientation' => 'Landscape',
            'default_font' => 'dejavusans',
            'margin_left' => 15,
            'margin_right' => 15,
            'margin_top' => 20,
            'margin_bottom' => 20,
            'margin_header' => 10,
            'margin_footer' => 10,
            'simpleTables' => true,      // reduces memory for big tables
            'packTableData' => true,     // optimizes table rendering
            'autoScriptToLang' => true,
            'autoLangToFont' => true,
        ]);

        return $pdf->stream('investment-report-'.now()->format('Y-m-d').'.pdf');
    }

    protected function generateProjectPdf($projects, $request)
    {
        ini_set('max_execution_time', 600);
        $data = [
            'projects' => $projects,
            'filters' => [
                'status' => $request->status ?? 'all',
                'start_date_from' => $request->start_date_from ?? null,
                'start_date_to' => $request->start_date_to ?? null,
                'generated_at' => now()->format('Y-m-d H:i:s'),
            ]
        ];

        $pdf = PDF::loadView('pdfs.project-report-pdf', $data, [], [
            'mode' => 'utf-8',
            'format' => 'A4',
            'orientation' => 'landscape',
            'default_font' => 'dejavusans',
            'margin_left' => 10,
            'margin_right' => 10,
            'margin_top' => 20,
            'margin_bottom' => 20,
            'simpleTables' => true,      // reduces memory for big tables
            'packTableData' => true,     // optimizes table rendering
            'autoScriptToLang' => true,
            'autoLangToFont' => true,
        ]);

        return $pdf->stream('project-report-'.now()->format('Y-m-d').'.pdf');
    }


    public function withdrawReport(Request $request)
    {
        $query = WithdrawRequest::with(['investor', 'walletTransaction'])
            ->orderBy('created_at', 'desc');

        // Apply status filter
        if ($request->has('status') && $request->status != 'all') {
            $query->where('status', $request->status);
        }

        // Apply date filters
        if ($request->filled('from_date')) {
            try {
                $fromDate = Carbon::createFromFormat('Y/m/d', $request->from_date)->startOfDay();
                $query->where('created_at', '>=', $fromDate);
            } catch (\Exception $e) {
                return redirect()->back()->with('error', 'Invalid from date format. Please use YYYY/MM/DD.');
            }
        }

        if ($request->filled('to_date')) {
            try {
                $toDate = Carbon::createFromFormat('Y/m/d', $request->to_date)->endOfDay();
                $query->where('created_at', '<=', $toDate);
            } catch (\Exception $e) {
                return redirect()->back()->with('error', 'Invalid to date format. Please use YYYY/MM/DD.');
            }
        }

        $withdrawRequests = $query->get();

        // Check if PDF export is requested
        if ($request->has('export') && $request->export == 'pdf') {
            return $this->generateWithdrawPdf($withdrawRequests, $request);
        }

        return view('admin.investment.report.withdraw-report.index', compact('withdrawRequests'));
    }

    protected function generateWithdrawPdf($withdrawRequests, $request)
    {
        ini_set('max_execution_time', 600);
        $data = [
            'withdrawRequests' => $withdrawRequests,
            'companyInformation' => CompanyInformation::first(),
            'filters' => [
                'status' => $request->status ?? 'all',
                'from_date' => $request->from_date ?? null,
                'to_date' => $request->to_date ?? null,
                'generated_at' => now()->format('Y/m/d H:i:s'),
            ]
        ];

        $pdf = PDF::loadView('pdfs.withdraw-report-pdf', $data, [], [
            'mode' => 'utf-8',
            'format' => 'A4',
            'orientation' => 'landscape',
            'default_font' => 'dejavusans',
            'margin_left' => 15,
            'margin_right' => 15,
            'margin_top' => 20,
            'margin_bottom' => 20,
            'margin_header' => 10,
            'margin_footer' => 10,
            'simpleTables' => true,      // reduces memory for big tables
            'packTableData' => true,     // optimizes table rendering
            'autoScriptToLang' => true,
            'autoLangToFont' => true,
        ]);

        return $pdf->stream('withdraw-report-'.now()->format('Y-m-d').'.pdf');
    }
}


