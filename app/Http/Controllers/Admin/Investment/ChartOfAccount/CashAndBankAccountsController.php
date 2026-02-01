<?php

namespace App\Http\Controllers\Admin\Investment\ChartOfAccount;

use Log;

use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use App\Models\Admin\SystemConfiguration\Bank;
use App\Models\Investment\ChartOfAccount\ChartOfAccount;
use App\Models\Investment\ChartOfAccount\CashAndBankAccount;

class CashAndBankAccountsController extends Controller
{
    public function __construct()
    {
        $this->middleware(['permission:View CashAndBank'])->only(['index']);
        $this->middleware(['permission:Create CashAndBank'])->only(['create', 'cashAccountStore', 'bankAccountStore', 'cashAndBankStatusToggle']);
        $this->middleware(['permission:Update CashAndBank'])->only(['edit', 'update', 'cashAccountUpdate', 'bankAccountUpdate']);
        $this->middleware(['permission:Delete CashAndBank'])->only(['destroy']);
        $this->middleware(['permission:Toggle CashAndBank'])->only(['updateStatus']);
    }

    public function index()
    {
        $banks = Bank::where('status', 1)->get();
        $coa_cash_accounts = ChartOfAccount::where('status', true)->where('is_transaction_head', 1)->orderBy('account_code', 'asc')->get();
        // $coa_bank_accounts = ChartOfAccount::where('has_leaf', 1)->where('status', true)->orderBy('account_code', 'asc')->get();
        // $coa_mobile_accounts = ChartOfAccount::where('has_leaf', 1)->where('status', true)->orderBy('account_code', 'asc')->get();
        return view('admin.investment.accounting.cash-and-bank-accounts.index', compact(
            'coa_cash_accounts',
            // 'coa_bank_accounts',
            // 'coa_mobile_accounts',
            'banks',
        ));
    }

    public function fetchCashAndBankAccounts(Request $request)
    {
        $accounts = CashAndBankAccount::select(
            'id',
            'cash_or_bank_account_name',
            'account_type',
            'account_holder_name',
            'current_balance',
            'status',
            'account_number',
        );

        return DataTables::of($accounts)
            ->addIndexColumn()
            ->addColumn('total_transaction', function ($row) {
                return number_format($row->transactions_count, 2); // or count only
            })
            ->addColumn('account_number', function ($row) {
                return $row->account_number ?? 'N/A';
            })

            ->addColumn('status', function ($row) {
                $checked = $row->status == 0 ? 'checked' : '';
                return '
                <div class="button r" id="button-1">
                    <input type="checkbox" class="checkbox toggle-status" data-id="' . $row->id . '" ' . $checked . '>
                    <div class="knobs"></div>
                    <div class="layer"></div>
                </div>';
            })
            ->addColumn('actions', function ($row) {
                return '
                <a href="#" class="action-btn-info me-1 edit-account-btn" title="Edit" data-id="' . $row->id . '">
                    <i class="bx bxs-edit"></i>
                </a>
                <a href="#" class="action-btn-danger delete-account-btn" title="Delete" data-id="' . $row->id . '">
                    <i class="bx bxs-trash"></i>
                </a>';
            })
            ->rawColumns(['status', 'actions'])
            ->make(true);
    }

    public function cashAccountStore(Request $request)
    {
        $accountType = $request->input('account_type');

        $rules = [
            'account_type' => 'required|string|max:255',
            'coa_account' => 'required|exists:chart_of_accounts,id',
        ];

        switch ($accountType) {
            case 'cash':
                $rules = array_merge($rules, [
                    'cash_account_name' => 'required|string|max:255',
                    'cash_account_holder' => 'required|string|max:255',
                    'cash_opening_date' => 'nullable|date',
                    'cash_opening_balance' => 'nullable|numeric|min:0',
                ]);
                break;

            case 'bank':
                $rules = array_merge($rules, [

                    'bank_account_name' => 'required|string|max:255',
                    'bank_account_holder' => 'required|string|max:255',
                    'bank_name' => 'required|string|max:255',
                    'account_type' => 'required|string|max:255',
                    'bank_account_number' => 'required|string|max:255',
                    'bank_branch_name' => 'nullable|string|max:255',
                    'routing_number' => 'nullable|string|max:255',
                    'bank_phone' => 'nullable|string|max:20',
                    'bank_email' => 'nullable|email|max:255',
                    'opening_date' => 'nullable|date',
                    'opening_balance' => 'nullable|numeric|min:0',
                ]);
                break;

            case 'wallet':
                $rules = array_merge($rules, [
                    'wallet_account_name' => 'required|string|max:255',
                    'account_type' => 'required|string|max:255',
                    'wallet_number' => 'required|string|max:20',
                    'opening_date' => 'nullable|date',
                ]);
                break;

            default:
                return back()->withErrors(['account_type' => 'Invalid account type.']);
        }

        // Run validation
        $validated = $request->validate($rules);

        // Proceed with saving
        $account = new CashAndBankAccount();
        $account->account_type = $accountType;
        $account->coa_id = $request->coa_account;

        switch ($accountType) {
            case 'cash':
                $account->cash_or_bank_account_name = $request->cash_account_name;
                $account->account_holder_name = $request->cash_account_holder;
                $account->phone = $request->cash_contact;
                $account->opening_date = $request->cash_opening_date;
                $account->opening_balance = $request->cash_opening_balance;
                $account->account_type = 'Cash Account';
                $account->current_balance = $request->opening_balance;
                break;

            case 'bank':
                $account->cash_or_bank_account_name = $request->bank_account_name;
                $account->account_holder_name = $request->bank_account_holder;
                $account->bank_name = $request->bank_name;
                $account->account_number = $request->bank_account_number;
                $account->bank_account_type = $request->bank_account_type;
                $account->phone = $request->bank_phone;
                $account->email = $request->bank_email;
                $account->branch_name = $request->bank_branch_name;
                $account->routing_number = $request->routing_number;
                $account->opening_date = $request->opening_date;
                $account->opening_balance = $request->opening_balance;
                $account->current_balance = $request->opening_balance;
                $account->account_type = 'Bank Account';
                break;

            case 'wallet':
                $account->cash_or_bank_account_name = $request->wallet_account_name;
                $account->bank_name = $request->wallet_account_type;
                $account->account_number = $request->wallet_number;
                $account->bank_account_type = $request->other_account_type;
                $account->opening_date = $request->other_opening_date;
                $account->account_type = 'Mobile Wallet';
                break;
        }

        $account->save();

        return redirect()->route('cash-and-bank-accounts.index')->with('success', 'Account created successfully.');
    }

    public function cashAccountUpdate(Request $request, $id)
    {
        $request->validate([
            'cash_or_bank_account_name' => 'nullable|string|max:255',
            'account_type' => 'nullable|string|max:255',
            'account_holder_name' => 'nullable|string|max:255',
            'opening_date' => 'nullable|date',
            'opening_balance' => 'nullable|numeric|min:0',
        ]);

        $account = CashAndBankAccount::findOrFail($id);
        $account->cash_or_bank_account_name = $request->cash_or_bank_account_name;
        $account->account_type = $request->account_type;
        $account->account_holder_name = $request->account_holder_name;
        $account->opening_date = $request->opening_date;
        $account->opening_balance = $request->opening_balance;
        $account->save();

        return redirect()->route('cash-and-bank-accounts.index')->with('success', 'Cash Account updated successfully.');
    }

    private function handleFileUpload($file, $path)
    {
        $fileName = time() . '.' . $file->getClientOriginalExtension();
        return $file->storeAs('uploads/' . $path, $fileName, 'public');
    }
    private function handleFileDelete($filePath)
    {
        if ($filePath && Storage::exists('public/' . $filePath)) {
            Storage::delete('public/' . $filePath);
        }
    }

    public function bankAccountStore(Request $request)
    {
        $request->validate([
            'cash_or_bank_account_name' => 'nullable|string|max:255',
            'account_type' => 'nullable|string|max:255',
            'bank_name' => 'nullable|string|max:255',
            'account_holder_name' => 'nullable|string|max:255',
            'account_number' => 'nullable|string|max:255',
            'bank_account_type' => 'nullable|string|max:255',
            'branch_name' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'opening_date' => 'nullable|date',
            'opening_balance' => 'nullable|numeric|min:0',
            'bank_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $bankAccount = new CashAndBankAccount();
        $bankAccount->cash_or_bank_account_name = $request->cash_or_bank_account_name;
        $bankAccount->branch_name = $request->branch_name;
        $bankAccount->phone = $request->phone;
        $bankAccount->account_type = $request->account_type;
        $bankAccount->bank_name = $request->bank_name;
        $bankAccount->account_number = $request->account_number;
        $bankAccount->bank_account_type = $request->bank_account_type;
        $bankAccount->account_holder_name = $request->account_holder_name;
        $bankAccount->email = $request->email;
        $bankAccount->opening_date = $request->opening_date;
        $bankAccount->opening_balance = $request->opening_balance;

        if ($request->hasFile('bank_logo')) {
            $bankAccount->bank_logo = $this->handleFileUpload($request->file('bank_logo'), 'logos');
        }
        $bankAccount->save();

        return redirect()->route('cash-and-bank-accounts.index')->with('success', 'Bank account created successfully.');
    }
    public function bankAccountUpdate(Request $request, $id)
    {
        $request->validate([
            'cash_or_bank_account_name' => 'nullable|string|max:255',
            'account_type' => 'nullable|string|max:255',
            'bank_name' => 'nullable|string|max:255',
            'account_holder_name' => 'nullable|string|max:255',
            'account_number' => 'nullable|string|max:255',
            'bank_account_type' => 'nullable|string|max:255',
            'branch_name' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'opening_date' => 'nullable|date',
            'opening_balance' => 'nullable|numeric|min:0',
            'bank_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $bankAccount = CashAndBankAccount::findOrFail($id);
        $bankAccount->cash_or_bank_account_name = $request->cash_or_bank_account_name;
        $bankAccount->branch_name = $request->branch_name;
        $bankAccount->phone = $request->phone;
        $bankAccount->account_type = $request->account_type;
        $bankAccount->bank_name = $request->bank_name;
        $bankAccount->account_number = $request->account_number;
        $bankAccount->bank_account_type = $request->bank_account_type;
        $bankAccount->account_holder_name = $request->account_holder_name;
        $bankAccount->email = $request->email;
        $bankAccount->opening_date = $request->opening_date;
        $bankAccount->opening_balance = $request->opening_balance;

        if ($request->hasFile('bank_logo')) {
            $this->handleFileDelete($bankAccount->bank_logo);
            $bankAccount->bank_logo = $this->handleFileUpload($request->file('bank_logo'), 'logos');
        }
        $bankAccount->save();

        return redirect()->route('cash-and-bank-accounts.index')->with('success', 'Bank account updated successfully.');
    }

    public function updateStatus($id)
    {
        $cnb = CashAndBankAccount::findOrFail($id);
        $cnb->status = !$cnb->status;
        $cnb->save();
        return response()->json([
            'status' => $cnb->status,
            'message' => 'Account status updated successfully.',
        ]);
    }

    public function getBoxViewHtml()
    {
        $accounts = CashAndBankAccount::all(); // Or whatever data source you're using
        return view('admin.investment.accounting.cash-and-bank-accounts.box_view', compact('accounts'));
    }

    public function counter(Request $request)
    {
        $total_accounts = CashAndBankAccount::count();

        $balances = CashAndBankAccount::select('account_type', DB::raw('SUM(current_balance) as total'))
            ->whereIn('account_type', ['Cash Account', 'Bank Account', 'Mobile Wallet'])
            ->groupBy('account_type')
            ->pluck('total', 'account_type');

        return response()->json([
            'total_accounts' => $total_accounts,
            'balances' => $balances,
        ]);
    }
    public function destroy($id)
    {
    $account = CashAndBankAccount::findOrFail($id);
    $account->delete();

    return response()->json([
        'status' => 200,
        'message' => 'Account deleted successfully!'
    ]);
    }


    public function editCashAndBankAccounts( $id)
    {
        $account = CashAndBankAccount::findOrFail($id);

        // $data = [
        //     'coa_account_id' => $account->coa_account,
        //     'account_type' => $account->account_type,
        // ];

        // if ($account->account_type === 'Cash Account') {
        //     $data += [
        //         'cash_account_name' => $account->cash_account_name,
        //         'cash_account_holder' => $account->cash_account_holder,
        //         'cash_contact' => $account->cash_contact,
        //         'cash_opening_date' => $account->cash_opening_date,
        //         'cash_opening_balance' => $account->cash_opening_balance,
        //     ];
        // } elseif ($account->account_type === 'Bank Account') {
        //     $data += [
        //         'bank_account_name' => $account->bank_account_name,
        //         'bank_name' => $account->bank_name,
        //         'bank_branch_name' => $account->bank_branch_name,
        //         'bank_account_holder' => $account->bank_account_holder,
        //         'bank_account_number' => $account->bank_account_number,
        //         'bank_opening_date' => $account->bank_opening_date,
        //         'bank_opening_balance' => $account->bank_opening_balance,
        //     ];
        // } elseif ($account->account_type === 'Mobile Wallet') {
        //     $data += [
        //         'wallet_account_name' => $account->wallet_account_name,
        //         'wallet_account_type' => $account->wallet_account_type,
        //         'wallet_number' => $account->wallet_number,
        //         'other_opening_date' => $account->other_opening_date,
        //     ];
        // }

        return response()->json($account);
    }


    public function update(Request $request, $id)
    {

        $accountType = $request->input('account_type');

        $rules = [
            'account_type' => 'required|string|max:255',
            'coa_account' => 'required|exists:chart_of_accounts,id',
        ];

        switch ($accountType) {
            case 'cash':
                $rules = array_merge($rules, [
                    'cash_account_name' => 'required|string|max:255',
                    'cash_account_holder' => 'required|string|max:255',
                    'cash_opening_date' => 'nullable|date',
                    'edit_cash_opening_balance' => 'nullable|numeric|min:0',
                ]);
                break;


            case 'bank':
                $rules = array_merge($rules, [

                    'edit_bank_account_name' => 'required|string|max:255',
                    'edit_bank_account_holder' => 'required|string|max:255',
                    'edit_bank_name' => 'required|string|max:255',
                    'edit_bank_account_number' => 'required|string|max:255',
                    'edit_bank_branch_name' => 'nullable|string|max:255',
                    'edit_bank_opening_date' => 'nullable|date',
                    'edit_bank_opening_balance' => 'nullable|numeric|min:0',
                ]);
                break;

            case 'wallet':

                $rules = array_merge($rules, [
                    'coa_account' => 'required|string|max:255',
                    'wallet_account_type' => 'required|string|max:255',
                    'wallet_number' => 'required|string|max:20',
                    'wallet_opening_date' => 'nullable|date',
                ]);
                break;

            default:
                return response()->json(['error' => 'Invalid account type.'], 422);
        }

        $validated = $request->validate($rules);

        $account = CashAndBankAccount::findOrFail($id);
        $account->account_type = $accountType;
        $account->coa_id = $request->coa_account;

        switch ($accountType) {
            case 'cash':
                $account->cash_or_bank_account_name = $request->cash_account_name;
                $account->account_holder_name = $request->cash_account_holder;
                $account->phone = $request->cash_contact;
                $account->opening_date = $request->cash_opening_date;
                $account->opening_balance = $request->edit_cash_opening_balance;
                $account->account_type = 'Cash Account';
                break;

            case 'bank':
                $account->cash_or_bank_account_name = $request->edit_bank_account_name;
                $account->account_holder_name = $request->edit_bank_account_holder;
                $account->bank_name = $request->edit_bank_name;
                $account->account_number = $request->edit_bank_account_number;
                $account->branch_name = $request->edit_bank_branch_name;
                $account->opening_date = $request->edit_bank_opening_date;
                $account->opening_balance = $request->edit_bank_opening_balance;

                $account->account_type = 'Bank Account';
                break;

            case 'wallet':
                $account->cash_or_bank_account_name = $request->account_name;
                $account->bank_name = $request->wallet_account_type;
                $account->account_number = $request->wallet_number;
                $account->opening_date = $request->wallet_opening_date;
                $account->account_type = 'Mobile Wallet';
                break;
        }
        $account->save();

        return response()->json(['success' => 'Account updated successfully.']);
    }

}
