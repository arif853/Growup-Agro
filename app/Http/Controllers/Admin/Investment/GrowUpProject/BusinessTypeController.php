<?php

namespace App\Http\Controllers\Admin\Investment\GrowUpProject;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Investment\GrowUp\BusinessType;

class BusinessTypeController extends Controller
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
            'name' => 'required|string|max:255|unique:business_types,name',
            'code' => 'nullable|string|max:255|unique:business_types,code',
            'create_date' => 'nullable|string|max:255',
            'status' => 'nullable|string|max:255',
        ]);

        try {
            DB::beginTransaction();
            $businessType = BusinessType::create([
                'name' => $request->name,
                'code' => $request->code,
                'create_date' => $request->create_date,
                'status' => $request->status,
            ]);
            DB::commit();

            return redirect()->route('investment.growup.project.config.business-type.index')->with('success', 'Type Created Successfully');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'An error occurred while creating the business type. Please try again.');
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:business_types,name,' . $id,
            'code' => 'nullable|string|max:255|unique:business_types,code,' . $id,
            'create_date' => 'nullable|string|max:255',
            'status' => 'nullable|string|max:255',
        ]);

        try {
            DB::beginTransaction();
            $businessType = BusinessType::findOrFail($id);
            $businessType->update([
                'name' => $request->name,
                'code' => $request->code,
                'create_date' => $request->create_date,
                'status' => $request->status,
            ]);
            DB::commit();

            return redirect()->route('investment.growup.project.config.business-type.index')->with('success', 'Type Updated Successfully');

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()->withInput()->with('error', 'An error occurred while updating the business type. Please try again.');
        }
    }

    public function quickAdd(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:business_types,name',
        ]);


        $businessType = BusinessType::create([
            'name' => $request->name,
        ]);

        return response()->json($businessType);
    }

    public function toggleStatus($id)
    {
        $business_type = BusinessType::findOrFail($id);
        $business_type->status = !$business_type->status;
        $business_type->save();
        return redirect()->back()->with('success', 'Business Type status updated successfully!');
    }

    public function destroy($id)
    {
        try {
            $businessType = BusinessType::findOrFail($id);
            $businessType->delete();
            return redirect()->back()->with('success', 'Business Type deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('success', 'Failed to delete Business Type.');
        }
    }

}
