<?php

namespace App\Http\Controllers\Admin\Investment\ChartOfAccount;

use PDF;
use App\Models\PurchaseFrom;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin\Team\TeamMember;
use Illuminate\Support\Facades\Storage;
use App\Models\Investment\ChartOfAccount\Expense;
use App\Models\Investment\ChartOfAccount\ChartOfAccount;
use App\Models\Investment\ChartOfAccount\ExpenseDocument;
use App\Models\Investment\ChartOfAccount\CashAndBankAccount;
use App\Models\Investment\ChartOfAccount\ExpensePurchaseCategory;

class ExpenseController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware(['permission:ShowSideBar Expenses'])->only(['index']);
    //     $this->middleware(['permission:Create Expenses'])->only(['create', 'store']);
    //     $this->middleware(['permission:Update Expenses'])->only(['edit', 'update','getLeafAccounts','getExpensesData']);
    //     $this->middleware(['permission:Delete Expenses'])->only(['destroy']);

    // }

    private function handleFileUpload($file, $path)
    {
        $originalFileName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $uniqueNumber = str_pad(rand(0, 999), 3, '0', STR_PAD_LEFT);
        $fileName = $originalFileName . '_' . $uniqueNumber . '.' . $file->getClientOriginalExtension();
        return $file->storeAs('uploads/' . $path, $fileName, 'public');
    }

    private function handleFileDelete($filePath)
    {
        if ($filePath && Storage::exists('public/' . $filePath)) {
            Storage::delete('public/' . $filePath);
        }
    }

    private function getLeafAccounts($parentId)
    {
        // $parentId = 5;
        $children = ChartOfAccount::where('parent_id', $parentId)->where('status', true)->orderBy('account_name','asc')->get();
        $leafAccounts = collect();

        foreach ($children as $child) {
            if ($child->has_leaf == 1) {
                $leafAccounts->push($child);
            } else {
                $leafAccounts = $leafAccounts->merge($this->getLeafAccounts($child->id));
            }
        }

        return $leafAccounts;
    }

    public function index()
    {
        $cash_and_bank_accounts = CashAndBankAccount::where('status', true)->get();
        $chart_of_accounts = $this->getLeafAccounts(5);
        $expenses = Expense::with('expenseAccount','expenseDocuments','cashandbankaccount')->get();
        $expense_categories=ExpensePurchaseCategory::where('type','expense')->get();


        return view('admin.investment.accounting.expense.index', compact(
            'cash_and_bank_accounts',
            'chart_of_accounts',
            'expense_categories'
        ));
    }

    public function counter(Request $request)
    {
        $query = Expense::query();

        // Apply filters (same as your main query)
        if (!empty($request->expense_type)) {
            $query->where('expense_category_id', 'LIKE', '%' . $request->expense_type . '%');
        }

        if (!empty($request->filterExpenseType)) {
            $query->where('expense_category', 'LIKE', '%' . $request->filterExpenseType . '%');
        }

        if (!empty($request->expense_by)) {
            $query->where('expense_by', $request->expense_by);
        }

        if (!empty($request->daterange)) {
            [$start, $end] = explode(' - ', $request->daterange);
            $startDate = Carbon::createFromFormat('m/d/Y', trim($start))->startOfDay();
            $endDate = Carbon::createFromFormat('m/d/Y', trim($end))->endOfDay();
            $query->whereBetween('transaction_date', [$startDate, $endDate]);
        }

        // Total
        $totalExpense = (clone $query)->sum('expense_amount');

        // Weekly
        $weeklyExpense = (clone $query)
            ->whereBetween('transaction_date', [
                Carbon::now()->startOfWeek(),
                Carbon::now()->endOfWeek()
            ])
            ->sum('expense_amount');

        // Monthly
        $monthlyExpense = (clone $query)
            ->whereMonth('transaction_date', Carbon::now()->month)
            ->whereYear('transaction_date', Carbon::now()->year)
            ->sum('expense_amount');

        // Yearly
        $yearlyExpense = (clone $query)
            ->whereYear('transaction_date', Carbon::now()->year)
            ->sum('expense_amount');

        return response()->json([
            'this_month' => Carbon::now()->format('F'),
            'this_year'  => Carbon::now()->year,
            'totalExpense' => number_format($totalExpense, 2),
            'weeklyExpense' => number_format($weeklyExpense, 2),
            'monthlyExpense' => number_format($monthlyExpense, 2),
            'yearlyExpense' => number_format($yearlyExpense, 2),
        ]);
    }

    public function getExpensesData(Request $request)
    {
        $query = Expense::with(['expenseAccount', 'cashandbankaccount', 'createdBy'])
                        ->orderBy('created_at','desc');

        // Filters
        if (!empty($request->expense_type)) {
            $query->where('expense_category_id', 'LIKE', '%' . $request->expense_type . '%');
        }
        if (!empty($request->filterExpenseType)) {
            $query->where('expense_category', 'LIKE', '%' . $request->filterExpenseType . '%');
        }
        if (!empty($request->expense_by)) {
            $query->where('expense_by', $request->expense_by);
        }

        if (!empty($request->daterange)) {
            Log::info('Daterange filter applied: ' . $request->daterange);
            [$start, $end] = explode(' - ', $request->daterange);

            // Convert to Y-m-d format
            $startDate = Carbon::createFromFormat('m/d/Y', trim($start))->startOfDay();
            $endDate = Carbon::createFromFormat('m/d/Y', trim($end))->endOfDay();
            $query->whereBetween('transaction_date', [$startDate, $endDate]);
        }


        return DataTables::of($query)
            ->addIndexColumn()

            ->addColumn('expense_for', fn($expense) => $expense->expense_for ?? '—')

            ->addColumn('category', fn($expense) =>   $expense->expensetype->name ?? '—')

            ->addColumn('expense_amount', fn($expense) => number_format($expense->expense_amount, 2) . ' BDT')

            ->addColumn('account_info', fn($expense) => $expense->cashandbankaccount->cash_or_bank_account_name ?? '—')

            ->addColumn('transaction_date', fn($expense) => $expense->transaction_date ?? '—')

            ->addColumn('recorded_by', fn($expense) => $expense->createdBy->name ?? '—')

            ->addColumn('type', fn($expense) => $expense->expense_category ?? '—')

            ->addColumn('actions', function ($expense) {
                $deleteForm = '<form id="delete-expense-form-' . $expense->id . '" action="' . route('expenses.destroy', $expense->id) . '" method="POST" style="display:none;">'
                            . csrf_field()
                            . method_field('DELETE')
                            . '</form>';

                return '
                    <div class="text-center">
                        <a href="#"
                            class="action-btn-success me-1 print-btn"
                            data-id="' . $expense->id . '"
                            title="View">
                            <i class="bx bx-show-alt"></i>
                        </a>
                        <a href="#"
                            class="action-btn-info me-1 edit-expense-btn"
                            data-id="' . $expense->id . '"
                            data-bs-toggle="modal"
                            data-bs-target="#addExpenseModal"
                            title="Edit">
                            <i class="bx bxs-edit"></i>
                        </a>
                        <a href="#"
                            class="action-btn-danger delete-expense-btn"
                            data-expense-id="' . $expense->id . '"
                            title="Delete"
                            onclick="event.preventDefault(); document.getElementById(\'delete-expense-form-' . $expense->id . '\').submit();">
                            <i class="bx bxs-trash"></i>
                        </a>
                    </div>' . $deleteForm;
            })

            ->rawColumns(['actions'])
            ->make(true);
    }

   public function store(Request $request)
    {
        Log::info($request->all());

        $validated = $request->validate([
            'expense_category' => 'required|string',
            'expense_type' => 'required|string|max:255',
            'account' => 'required|string|max:255',
            'transaction_date' => 'required|',
            'expense_amount' => 'required|numeric|min:0',
            'vat_tax' => 'nullable|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'expense_for' => 'nullable|string|max:255',
            'expense_by' => 'nullable|string|max:255',
            'created_by' => 'nullable|exists:users,id',
            'description' => 'nullable|string',
            'document' => 'nullable|array',
            'document.*' => 'mimes:pdf,jpg,jpeg,png,docx'
        ]);

        DB::beginTransaction();

        try {
            $startDate = Carbon::parse($request->recurringStartDate);
            $today = Carbon::today();
            $frequency = $request->recurringFrequency;

            $nextDate = $startDate->copy();
            if($frequency){

            switch ($frequency) {
                case 'daily':
                    while ($nextDate->lte($today)) $nextDate->addDay();
                    break;
                case 'monthly':
                    while ($nextDate->lte($today)) $nextDate->addMonthNoOverflow();
                    break;
                case 'quarterly':
                    while ($nextDate->lte($today)) $nextDate->addMonthsNoOverflow(3);
                    break;
                case 'yearly':
                case 'annually':
                    while ($nextDate->lte($today)) $nextDate->addYear();
                    break;
                default:
                    throw new \Exception("Invalid frequency");
            }
            }

            // $transactionDate = Carbon::createFromFormat('m/d/Y', $request->transaction_date)->format('Y-m-d');

            $expense = Expense::create([
                'expense_category' => $request->expense_category,
                'expense_category_id' => $request->expense_type,
                'cash_and_bank_accounts_id' => $request->account,
                'transaction_date' => $request->transaction_date,
                'expense_amount' => $request->expense_amount,
                'frequency' => $frequency,
                'total_cycles' => $request->totalCycles,
                'start_date' =>$request->recurringStartDate,
                'next_run_date' => $nextDate->toDateString(),
                'vat_tax' => $request->vat_tax,
                'discount' => $request->discount,
                'expense_for' => $request->expense_for,
                'expense_by' => $request->expense_by ?? null,
                'created_by' => auth()->id(),
                'description' => $request->description,
            ]);

            if ($request->hasFile('document')) {
                foreach ($request->file('document') as $document) {
                    $filePath = $this->handleFileUpload($document, 'expenses');
                    ExpenseDocument::create([
                        'expense_id' => $expense->id,
                        'document_path' => $filePath
                    ]);
                }
            }

            DB::commit();

            return response()->json(['status' => 200, 'message' => 'Expense successfully created!']);
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error saving expense', ['error' => $e->getMessage(), 'data' => $request->all()]);
            return response()->json(['status' => 400, 'message' => $e->getMessage()]);
        }
    }

    public function edit($id)
    {
        $expense = Expense::with(['expenseBy', 'expenseAccount', 'cashandbankaccount','expenseDocuments'])->findOrFail($id);
        return response()->json($expense);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'transaction_date' => 'required|date',
            'expense_amount' => 'required|numeric|min:0',
            'expense_for' => 'nullable|string|max:255',
            'expense_by' => 'nullable|exists:team_members,id',
            'description' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try{
            $expense = Expense::findOrFail($id);
            $expense->update([
                'transaction_date' => $request->transaction_date,
                'expense_amount' => $request->expense_amount,
                'expense_for' => $request->expense_for,
                'expense_by' => $request->expense_by,
                'updated_by' => Auth::user()->id,
                'description' => $request->description
            ]);

            if ($request->hasFile('document')) {
                foreach ($request->file('document') as $document) {
                    $filePath = $this->handleFileUpload($document, 'expenses');
                    ExpenseDocument::create([
                        'expense_id' => $expense->id,
                        'document_path' => $filePath
                    ]);
                }
            }
            DB::commit();
            return response()->json(['status' => true, 'message' => 'Expense updated successfully']);
        }catch(\Exception $e){
            DB::rollBack();
            Log::error('Error updating expense', ['error' => $e->getMessage(), 'data' => $request->all()]);
            return response()->json(['status' => false, 'message' => 'An error occurred while updating the expense.']);
        }

    }

    // public function destroy($id)
    // {
    //     $expense = Expense::findOrFail($id);
    //     $this->handleFileDelete($expense->document);
    //     $expense->delete();
    //     return redirect()->route('expenses.index')->with('danger', 'Expense deleted successfully.');
    // }

    public function expenseVoucher($id)
    {
        $expense = Expense::findOrFail($id);

        $pdf = PDF::loadView('admin.accounting.expense.expense_voucher', [
            'expense' => $expense
        ], [], [
            'format' => 'A5-L', // A5 Landscape
            'margin_top'    => 15,
            'margin_right'  => 15,
            'margin_bottom' => 15,
            'margin_left'   => 15,
        ]);

        return $pdf->stream('expense_voucher_'.$id.'.pdf');
    }

    public function exportPdfFiltered(Request $request)
    {
        $query = Expense::with(['expenseAccount', 'cashandbankaccount', 'expenseBy']);

        if ($request->filled('expense_type')) {
            $query->where('expense_category_id', $request->expense_type);
        }

        if ($request->filled('expense_by')) {
            $query->where('expense_by', $request->expense_by);
        }

        // if ($request->filled('monthpicker')) {
        //     $month = \Carbon\Carbon::parse($request->monthpicker)->format('m');
        //     $query->whereMonth('transaction_date', $month);
        // }

        if ($request->filled('daterange')) {
            [$start, $end] = explode(' - ', $request->daterange);
            $query->whereBetween('transaction_date', [$start, $end]);
        }

        $expenses = $query->get();

        $pdf = PDF::loadView('admin.investment.accounting.expense.filtered_expense_pdf', compact('expenses'));
        return $pdf->stream('filtered_expenses.pdf');
    }
    public function voucher($id)
    {
        $expense = Expense::with(['expenseBy', 'expenseAccount', 'cashandbankaccount', 'expenseDocuments'])->findOrFail($id);

        $html = view('admin.accounting.expense.voucher', compact('expense'))->render();

        return response()->json(['html' => $html]);
    }



}
