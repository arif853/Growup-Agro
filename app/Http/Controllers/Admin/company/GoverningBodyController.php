<?php

namespace App\Http\Controllers\Admin\company;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Website\GoverningBody;

class GoverningBodyController extends Controller
{
    public function index()
    {
        $members = GoverningBody::orderBy('sl_no')->get();
        return view('admin.company.governing-body.index', compact('members'));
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
            $data['image'] = uploadFile($request->file('image'), 'images/govtbody');
        }

        GoverningBody::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Committee member added successfully'
        ]);
    }

    public function edit(GoverningBody $governingBody)
    {
        return response()->json($governingBody);
    }

    public function update(Request $request, GoverningBody $governingBody)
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
            if ($governingBody->image) {
                deleteFile($governingBody->image);
            }
            $data['image'] = uploadFile($request->file('image'), 'images/govtbody');
        }

        $governingBody->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Member updated successfully'
        ]);
    }

    public function destroy(GoverningBody $governingBody)
    {
        if ($governingBody->image) {
            deleteFile($governingBody->image);
        }

        $governingBody->delete();

        return response()->json([
            'success' => true,
            'message' => 'Member deleted successfully'
        ]);
    }

    public function toggleStatus($id)
    {
        $governingBody = GoverningBody::findOrFail($id);
        $governingBody->status = $governingBody->status == 1 ? 0 : 1;
        $governingBody->save();

        return response()->json(['success' => true, 'status' => $governingBody->status]);
    }
}
