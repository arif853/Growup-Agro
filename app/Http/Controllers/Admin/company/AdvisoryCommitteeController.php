<?php

namespace App\Http\Controllers\Admin\company;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Website\AdvisoryCommittee;

class AdvisoryCommitteeController extends Controller
{
    public function index()
    {
        $members = AdvisoryCommittee::orderBy('sl_no')->get();
        return view('admin.company.advisory-committee.index', compact('members'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:200',
            'designation' => 'required|string|max:100',
            'sl_no' => 'required|integer',
            'address' => 'required|string|max:300',
            'email' => 'nullable|email|max:150',
            'contact_no' => 'required|string|max:50',
            'status' => 'required|boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->except('image');

        if ($request->hasFile('image')) {
            $data['image'] = uploadFile($request->file('image'), 'images/advcommittee');
        }

        AdvisoryCommittee::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Committee member added successfully'
        ]);
    }

    public function edit(AdvisoryCommittee $advisoryCommittee)
    {
        return response()->json($advisoryCommittee);
    }

    public function update(Request $request, AdvisoryCommittee $advisoryCommittee)
    {
        $request->validate([
            'name' => 'required|string|max:200',
            'designation' => 'required|string|max:100',
            'sl_no' => 'required|integer',
            'address' => 'required|string|max:300',
            'email' => 'nullable|email|max:150',
            'contact_no' => 'required|string|max:50',
            'status' => 'required|boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->except('image');

        if ($request->hasFile('image')) {
            if ($advisoryCommittee->image) {
                deleteFile($advisoryCommittee->image);
            }
            $data['image'] = uploadFile($request->file('image'), 'images/advcommittee');
        }

        $advisoryCommittee->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Committee member updated successfully'
        ]);
    }

    public function destroy(AdvisoryCommittee $advisoryCommittee)
    {
        if ($advisoryCommittee->image) {
            deleteFile($advisoryCommittee->image);
        }

        $advisoryCommittee->delete();

        return response()->json([
            'success' => true,
            'message' => 'Committee member deleted successfully'
        ]);
    }

    public function toggleStatus($id)
    {
        $advisoryCommittee = AdvisoryCommittee::findOrFail($id);
        $advisoryCommittee->status = $advisoryCommittee->status == 1 ? 0 : 1;
        $advisoryCommittee->save();

        return response()->json(['success' => true, 'status' => $advisoryCommittee->status]);
    }
}
