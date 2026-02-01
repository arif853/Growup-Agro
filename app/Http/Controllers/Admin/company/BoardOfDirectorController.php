<?php

namespace App\Http\Controllers\Admin\company;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Website\BoardOfDirector;

class BoardOfDirectorController extends Controller
{
public function index()
    {
        $members = BoardOfDirector::orderBy('sl_no')->get();
        return view('admin.company.board-of-director.index', compact('members'));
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
            $data['image'] = uploadFile($request->file('image'), 'images/directors');
        }

        BoardOfDirector::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Member added successfully'
        ]);
    }

    public function edit(BoardOfDirector $boardOfDirector)
    {
        return response()->json($boardOfDirector);
    }

    public function update(Request $request, BoardOfDirector $boardOfDirector)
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
            if ($boardOfDirector->image) {
                deleteFile($boardOfDirector->image);
            }
            $data['image'] = uploadFile($request->file('image'), 'images/directors');
        }

        $boardOfDirector->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Member updated successfully'
        ]);
    }

    public function destroy(BoardOfDirector $boardOfDirector)
    {
        if ($boardOfDirector->image) {
            deleteFile($boardOfDirector->image);
        }

        $boardOfDirector->delete();

        return response()->json([
            'success' => true,
            'message' => 'Member deleted successfully'
        ]);
    }

    public function toggleStatus(BoardOfDirector $boardOfDirector)
    {
        $boardOfDirector->update(['status' => !$boardOfDirector->status]);

        return response()->json([
            'success' => true,
            'message' => 'Status updated successfully',
            'status' => $boardOfDirector->status
        ]);
    }
}
