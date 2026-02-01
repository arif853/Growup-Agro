<?php

namespace App\Http\Controllers\Admin\Investment\ChartOfAccount;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;
use App\Models\Investment\ChartOfAccount\ChartOfAccount;
use App\Models\Investment\ChartOfAccount\ExpensePurchaseCategory;
use PhpOffice\PhpSpreadsheet\Chart\Chart;

class ExpenseCategoryController extends Controller
{
    public function updateStatus(Request $request, $id)
    {
        // log::info($id);
        $paymentMethod = ExpensePurchaseCategory::findOrFail($id);
        $paymentMethod->status = $request->status;
        $paymentMethod->save();

        return response()->json([
            'status' => 200,
            'message' => 'Category status updated successfully.'
        ]);
    }

    public function accountingSetup()
    {
        $parent_heads= DB::table('coa_account_types')->where([['id', 1], ['status', 1]])->orwhere([['id', 5], ['status', 1]])->get();
        return view('admin.investment.accounting.expense.accounting-setup',compact('parent_heads'));
    }

     private function getLeafAccounts($groupId)
    {

        $children = ChartOfAccount::where('account_group', $groupId)->where('status', true)->orderBy('account_name','asc')->get();
        $leafAccounts = collect();

        foreach ($children as $child) {
            if ($child->is_transaction_head == 1) {
                $leafAccounts->push($child);
            }
        }

        return $leafAccounts;
    }
     public function get_child_nodes(Request $request)
    {
        $groupId = $request->group_id;
        // dd($parent);
        if(!$groupId) {
            return response()->json([
                'status' => 400,
                'messege' => 'Parent node is required',
            ]);
        }
        $child =$this->getLeafAccounts($groupId);
        if($child){
            return response()->json([
                'status' => 200,
                'messege' => 'Child nodes fetched successfully',
                'child' => $child,
            ]);
        }
            return response()->json([
                'status' => 404,
                'messege' => 'No child nodes found',
            ]);

    }



    public function ep_category_store(Request $request)
    {
        // log::info($request->all());
        $request->validate([
            'name' => 'required|string',
            'parent_head' => 'required|integer',
            'child_nodes' => 'required|integer',
            'status' => 'required|string|in:active,inactive,0,1',
            'type' => 'required|in:expense,purchase'
        ]);

        DB::beginTransaction();

        try {

            // Create ExpensePurchaseCategory
            ExpensePurchaseCategory::create([
                'type' => $request->type,
                'name' => $request->name,
                'parent_head_id' => $request->parent_head,
                'child_node_id' => $request->child_nodes,
                'description' => $request->description,
                'status' => $request->status,

            ]);

            DB::commit();

            return response()->json(['message' => 'Category created successfully.'], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Category save error: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to save category.'], 500);
        }
    }






public function fetchAll(Request $request)
{
    $categories = DB::table('expense_purchase_categories as epc')
    ->leftJoin('coa_account_types as parent', 'epc.parent_head_id', '=', 'parent.id')
    ->leftJoin('chart_of_accounts as child', 'epc.child_node_id', '=', 'child.id')
    ->leftJoin('expenses', 'expenses.expense_category', '=', 'epc.id')
    ->select(
        'epc.id',
        'epc.name',
        'epc.type',
        'epc.description',
        'parent.account_type as parent_name',
        'child.account_name as child_name',
        'epc.status',
        DB::raw('IFNULL(SUM(expenses.expense_amount), 0) as total_expense')
    )
    ->groupBy('epc.id', 'epc.name', 'epc.type', 'epc.description', 'parent.account_type', 'child.account_name','epc.status')
    ->orderByDesc('epc.id');
        if (!empty($request->s_name)) {
            $categories->where('name', 'LIKE', '%' . $request->s_name . '%');
        }
        if (!empty($request->coa_type)) {
            $categories->where('parent_head_id', $request->coa_type );
        }
        if (!empty($request->filtertype)) {
            $categories->where('type', $request->filtertype );
        }

    return DataTables::of($categories)
        ->addIndexColumn()

        ->addColumn('linked_account', function ($row) {
            return $row->parent_name . ' → ' . $row->child_name;
        })
        ->addColumn('total_expense', function ($row) {
            return number_format($row->total_expense, 2) . ' BDT';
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
                <a href="#" class="action-btn-success me-1" title="View Details"
                   data-bs-toggle="modal" data-bs-target="#categoryDetailsModal" data-id="' . $row->id . '">
                    <i class="bx bx-show-alt"></i>
                </a>
                <a href="#" class="action-btn-info me-1 edit-expense-btn" title="Edit" data-id="' . $row->id . '">
                    <i class="bx bxs-edit"></i>
                </a>
                <a href="#" class="action-btn-danger delete-expense-btn" title="Delete" data-id="' . $row->id . '">
                    <i class="bx bxs-trash"></i>
                </a>';
        })

        ->rawColumns(['status', 'actions'])
        ->make(true);
}




public function destroy($id)
{
    $category = ExpensePurchaseCategory::findOrFail($id);
    $category->delete();

    return response()->json(['message' => 'Category deleted successfully']);
}
public function update(Request $request, $id)
{
    $category = ExpensePurchaseCategory::findOrFail($id);
    $category->update([
        'name' => $request->expense_name,
        'parent_head_id' => $request->parent_head,
        'child_node_id' => $request->child_nodes,
        'status' => $request->status,
        'description' => $request->description,
        'type' => $request->type,
    ]);

    return response()->json(['message' => 'Updated successfully']);
}
    public function edit($id)
    {
        $category = ExpensePurchaseCategory::findOrFail($id);
        return response()->json($category);
    }

    public function ep_counters()
    {
       $counts = ExpensePurchaseCategory::select(
        DB::raw("COUNT(*) as total"),
        DB::raw("SUM(CASE WHEN type = 'expense' THEN 1 ELSE 0 END) as expense"),
        DB::raw("SUM(CASE WHEN type = 'purchase' THEN 1 ELSE 0 END) as purchase"),
            )->first();
    $count= ExpensePurchaseCategory::where('status', 1)->count();
    return response()->json([
        'total' => $counts->total,
        'expense' => $counts->expense,
        'purchase' => $counts->purchase,
        'active' => $count,
    ]);

    }
}
