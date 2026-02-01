<?php

namespace App\Http\Controllers\Admin\Investment\GrowUpProject;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Investment\GrowUp\InvestmentType;

class InvestmentTypeController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:Create ProjectConfig',['only'=>['store']]);
        $this->middleware('permission:Update ProjectConfig',['only'=>['update']]);
        $this->middleware('permission:Delete ProjectConfig',['only'=>['destroy']]);
        $this->middleware('permission:Toggle ProjectConfig',['only'=>['toggleStatus']]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:investment_types,name',
            'code' => 'nullable|string',
            'create_date' => 'nullable|string|max:255',
            'status' => 'nullable|string|max:255',
        ]);

        try {
            DB::beginTransaction();
            $investmentType = InvestmentType::create([
                'parent_type' => $request->parent_type,
                'name' => $request->name,
                'code' => $request->code,
                'create_date' => $request->create_date,
                'status' => $request->status,
            ]);
            DB::commit();

            return redirect()->route('investment.growup.project.config.investment-type.index')->with('success', 'Investment Type Created Successfully');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'An error occurred while creating the investment type. Please try again.');
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:investment_types,name,' . $id, // Ignore current name
            'code' => 'nullable|string|max:255|unique:investment_types,name,' . $id,
            'create_date' => 'nullable|string|max:255',
            'status' => 'nullable|string|max:255',
        ]);

        try {
            DB::beginTransaction();
            $investmentType = InvestmentType::findOrFail($id);
            $investmentType->update([
                'parent_type' => $request->parent_type,
                'name' => $request->name,
                'code' => $request->code,
                'create_date' => $request->create_date,
                'status' => $request->status,
            ]);
            DB::commit();

            return redirect()->route('investment.growup.project.config.investment-type.index')->with('success', 'Investment Type Updated Successfully');

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()->withInput()->with('error', 'An error occurred while updating the investment type. Please try again.');
        }
    }

    public function quickAdd(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:investment_types,name',
        ]);


        $investmentType = InvestmentType::create([
            'name' => $request->name,
        ]);

        return response()->json($investmentType);
    }

    public function toggleStatus($id)
    {
        $investment_type = InvestmentType::findOrFail($id);
        $investment_type->status = !$investment_type->status;
        $investment_type->save();
        return redirect()->back()->with('success', 'Investment Type status updated successfully!');
    }

    public function destroy($id)
    {
        try {
            $investment_type = InvestmentType::findOrFail($id);
            $investment_type->delete();
            return redirect()->back()->with('success', 'Investment Type deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('success', 'Failed to delete Investment Type.');
        }
    }
}
