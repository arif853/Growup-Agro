<?php

namespace App\Http\Controllers\Admin\Investment\ChartOfAccount;

use id;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Models\Investment\GrowUp\Project;
use App\Models\Investment\ChartOfAccount\ChartOfAccount;

class ChartOfAccountController extends Controller
{
    public function __construct()
    {
        // examples:
        $this->middleware('permission:Create MasterChartOfAccount',['only'=>['store']]);
        $this->middleware('permission:Update MasterChartOfAccount',['only'=>['update']]);
        $this->middleware('permission:Delete MasterChartOfAccount',['only'=>['destroy']]);
        $this->middleware('permission:View MasterChartOfAccount',['only'=>['index']]);

        $this->middleware('permission:Update AssignProjectCOA',['only'=>['assignCoasToProject']]);
        $this->middleware('permission:View MasterChartOfAccount',['only'=>['assignCOA']]);
    }
    public function index()
    {
        $accountTypes = DB::table('coa_account_types')->get();

        // Get root nodes for each group
        $coaTreeByGroup = [];
        foreach ($accountTypes as $groupId => $label) {
                $groupId = $groupId + 1;
            $coaTreeByGroup[] = [
                'group_id' => $groupId,
                'group_name' => $label,
                'accounts' => ChartOfAccount::where('account_group', $groupId)
                    ->whereNull('parent_id')
                    ->with('childrenRecursive')
                    ->get()
            ];
        }
        // dd($coaTreeByGroup);
        $chartofaccounts = ChartOfAccount::whereNot('is_transaction_head', 1)->where('status',1)->get();

        return view('admin.investment.chart-of-account.master-coa.index',compact('accountTypes','chartofaccounts', 'coaTreeByGroup'));
    }

    public function ajaxTree()
    {
        $accountTypes = DB::table('coa_account_types')->get(); // id, account_type

        $tree = [];

        foreach ($accountTypes as $type) {
            $groupId = $type->id;

            $accounts = ChartOfAccount::where('account_group', $groupId)
                ->whereNull('parent_id')
                ->with('childrenRecursive')
                ->get();

            $tree[] = [
                'id' => 'group_' . $groupId,
                'text' => str_pad($groupId, 2, '0', STR_PAD_LEFT) . ' - ' . $type->account_type,
                'icon' => 'bi bi-folder-fill text-primary',
                'children' => $accounts->map(fn ($account) => $this->formatJsTreeNode($account))->toArray()
            ];
        }

        return response()->json($tree);
    }

    protected function formatJsTreeNode($node)
    {
        $hasChildren = $node->childrenRecursive->isNotEmpty();

        // Icon logic based on account type
        $iconMap = [
            '1' => 'bi bi-cash-coin text-success',       // Cash in Hand
            '2' => 'bi bi-bank text-primary',            // Cash at Bank
            '3' => 'bi bi-building text-info',           // Fixed Asset
            '4' => 'bi bi-box-arrow-in-right text-warning', // Accounts Receivable
            '5' => 'bi bi-box-arrow-left text-danger',   // Accounts Payable
        ];

        $icon = $hasChildren
            ? 'bi bi-folder2-open text-muted' // default parent folder
            : ($iconMap[$node->account_type] ?? 'bi bi-dot text-secondary');

        return [
            'id' => $node->id,
            'text' => "{$node->account_code} - {$node->account_name}",
            'icon' => $icon,
            'children' => $hasChildren
                ? $node->childrenRecursive->map(fn ($child) => $this->formatJsTreeNode($child))->toArray()
                : false,
            'data' => [
                'type' => $hasChildren ? 'parent' : 'leaf',
                'code' => $node->account_code,
                'name' => $node->account_name,
                'type_label' => $this->getAccountTypeLabel($node->account_type)
            ]
        ];
    }

    protected function getAccountTypeLabel($type)
    {
        return match ($type) {
            '1' => 'Cash in Hand',
            '2' => 'Cash at Bank',
            '3' => 'Fixed Asset',
            '4' => 'Accounts Receivable',
            '5' => 'Accounts Payable',
            default => 'Other'
        };
    }

    /**
     * Show the form for creating a new resource.
     */
    public function getCoasByType($typeId)
    {
        $coas = ChartOfAccount::whereNot('is_transaction_head', 1)
                ->where('status',1)
                ->where('account_group', $typeId)
                ->get(['id', 'account_code', 'account_name']);
        return response()->json($coas);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());

        $validated = $request->validate([
            'accountName' => 'required|string|max:255',
            'ledgerType' => 'required|exists:coa_account_types,id',
            'parentLedger' => 'nullable|exists:chart_of_accounts,id',
            'accountType' => 'required|numeric',

            'receivableName' => 'nullable|string',
            'receivableAddress' => 'nullable|string',
            'receivablePhone' => 'nullable|string',
            'receivableEmail' => 'nullable|string',
            'receivableWebsite' => 'nullable|string',
            'payableName' => 'nullable|string',
            'payableAddress' => 'nullable|string',
            'payablePhone' => 'nullable|string',
            'payableEmail' => 'nullable|string',
            'payableWebsite' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();
            $chartofaccount = ChartOfAccount::create([
                'account_name' => $request->accountName,
                'account_code' => $request->ledgerCode,
                'account_group' => $request->ledgerType,
                'parent_id' => $request->parentLedger,
                'account_type' => $request->accountType,
                'is_transaction_head' => $request->is_transaction_head ? 1 : 0,
                'status' => 1,
                'created_by' => auth()->user()->id
            ]);

            if (in_array($request->accountType, [4, 5])) {
                $partyType = $request->accountType == 4 ? 'receivable' : 'payable';

                $party = $chartofaccount->party()->create([
                            'type' => $partyType,
                            'name' => $request->input("{$partyType}Name"),
                            'address' => $request->input("{$partyType}Address"),
                            'phone' => $request->input("{$partyType}Phone"),
                            'email' => $request->input("{$partyType}Email"),
                            'website' => $request->input("{$partyType}Website"),
                        ]);
            }

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Chart of Account created successfully!',
                'coa_id' => $chartofaccount->id
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::alert("Error creating chart of account: " . $e->getMessage());
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $coa = ChartOfAccount::with('party')->findOrFail($id);

        // Replace account_group with just the account_type string
        $accountGroup = DB::table('coa_account_types')->where('id', $coa->account_group)->value('account_type');
        $coa->account_group = $accountGroup;

        // Replace parent_id with parent's name if it exists
        if ($coa->parent) {
            $coa->parent = $coa->parent->account_name;
        }

        if($coa->projects()->exists()) {
            $coa->projects = $coa->projects;
        }

        return response()->json($coa);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $coa = ChartOfAccount::with('party')->findOrFail($id);

        // Replace account_group with just the account_type string
        $accountGroup = DB::table('coa_account_types')->where('id', $coa->account_group)->value('account_type');
        $coa->account_group = $accountGroup;

        // Replace parent_id with parent's name if it exists
        if ($coa->parent) {
            $coa->parent = $coa->parent->account_name;
        }

        return response()->json($coa);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $chartofaccount = ChartOfAccount::findOrFail($id);

        $validated = $request->validate([
            'accountName' => 'required|string|max:255',
            'accountType' => 'required|numeric',

            'receivableName' => 'nullable|string',
            'receivableAddress' => 'nullable|string',
            'receivablePhone' => 'nullable|string',
            'receivableEmail' => 'nullable|string',
            'receivableWebsite' => 'nullable|string',
            'payableName' => 'nullable|string',
            'payableAddress' => 'nullable|string',
            'payablePhone' => 'nullable|string',
            'payableEmail' => 'nullable|string',
            'payableWebsite' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();
            $chartofaccount->update([
                'account_name' => $request->accountName,
                'account_type' => $request->accountType,
                'is_transaction_head' => $request->is_transaction_head ? 1 : 0,
                'updated_by' => auth()->user()->id
            ]);

            if (in_array($request->accountType, [4, 5])) {
                $partyType = $request->accountType == 4 ? 'receivable' : 'payable';

                $partyData = [
                    'type' => $partyType,
                    'name' => $request->input("{$partyType}Name"),
                    'address' => $request->input("{$partyType}Address"),
                    'phone' => $request->input("{$partyType}Phone"),
                    'email' => $request->input("{$partyType}Email"),
                    'website' => $request->input("{$partyType}Website"),
                ];

                if ($chartofaccount->party) {
                    $chartofaccount->party->update($partyData);
                } else {
                    $chartofaccount->party()->create($partyData);
                }
            }

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Chart of Account updated successfully!',
                'data' => $chartofaccount->fresh() // Optionally return the updated model
            ],200);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::alert("Error updating chart of account: " . $e->getMessage());
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $chartofaccount = ChartOfAccount::findOrFail($id);

        if ($chartofaccount->children()->exists()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Cannot delete an account with child accounts!'
            ], 400);
        }
        $chartofaccount->party()?->delete(); // Safe delete if relation exists
        if ($chartofaccount->projects()->exists()) {
            $chartofaccount->projects()->detach();
        }
        $chartofaccount->delete();
        return response()->json([
            'success' => true,
            'message' => 'Chart of Account deleted successfully!'
        ]);
    }


    public function getAssignedCoas($id)
    {
        $project = Project::with('chartOfAccounts')->findOrFail($id);
        $assignedIds = $project->chartOfAccounts->pluck('id');
        return response()->json($assignedIds);
    }

    public function assignCOA()
    {
        $accountTypes = DB::table('coa_account_types')->get();

        // Get root nodes for each group
        $coaTreeByGroup = [];
        foreach ($accountTypes as $groupId => $label) {
            $groupId = $groupId + 1;
            $coaTreeByGroup[] = [
                'group_id' => $groupId,
                'group_name' => $label,
                'accounts' => ChartOfAccount::where('account_group', $groupId)
                    ->whereNull('parent_id')
                    ->with('childrenRecursive')
                    ->get()
            ];
        }
        // dd($coaTreeByGroup);
        $chartofaccounts = ChartOfAccount::whereNot('is_transaction_head', 1)->where('status',1)->get();
        $projects = Project::where('status',1)->get();

        return view('admin.investment.chart-of-account.assign-project-coa.assign-coa',compact('accountTypes','chartofaccounts', 'coaTreeByGroup','projects'));
    }

    public function assignCoasToProject(Request $request, Project $project)
    {
         $request->validate([
            'coa_ids' => 'array',
            'coa_ids.*' => 'exists:chart_of_accounts,id'
        ]);

        // Sync project with selected COAs
        $project->chartOfAccounts()->sync($request->coa_ids ?? []);

        return response()->json(['message' => 'COA assignments updated successfully.']);
    }
}
