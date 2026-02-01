<?php

namespace App\Http\Controllers\Admin\company;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Website\StuffMember;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;

class StuffController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $members = StuffMember::orderBy('created_at', 'desc')->get();
        return view('admin.company.office-stuff.index', compact('members'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate([
            'name' => 'required|string|max:200',
            'designation' => 'required|string|max:100',
            'sl_no' => 'nullable|integer',
            'address' => 'nullable|string|max:300',
            'email' => 'nullable|email|max:150',
            'contact_no' => 'nullable|string|max:50',
            'status' => 'required|boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'username' => 'required|string|max:255',
            'password' => 'required|string|min:4',
        ]);

        DB::beginTransaction();
        try{
            $data = $request->except('image');

            if ($request->hasFile('image')) {
                $data['image'] = uploadFile($request->file('image'), 'images/govtbody');
            }

            $user =  User::create([
                'name' => $data['name'],
                'username' => $data['username'],  // Correctly map 'username' to the database field
                'phone' => $data['contact_no'],
                'email' => $data['email'],
                'status' => 0,
                'password' => Hash::make($data['password']),  // Hash the password
            ]);

            $data['user_id'] = $user->id;

            StuffMember::create($data);

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Stuff member added successfully'
            ]);
        }catch(\Exception $e){
            DB::rollBack();
            Log::error("message: " . $e->getMessage() . " File: " . $e->getFile() . " Line: " . $e->getLine());
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $stuffMember = StuffMember::findOrFail($id);
        // dd($stuffMember);
        $request->validate([
            'name' => 'required|string|max:200',
            'designation' => 'nullable|string|max:100',
            'sl_no' => 'nullable|integer',
            'address' => 'nullable|string|max:300',
            'email' => 'nullable|email|max:150',
            'contact_no' => 'nullable|string|max:50',
            'status' => 'required|boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        DB::beginTransaction();
        try{

            $data = $request->except('image');

            if ($request->hasFile('image')) {
                if ($stuffMember->image) {
                    deleteFile($stuffMember->image);
                }
                $data['image'] = uploadFile($request->file('image'), 'images/govtbody');
            }
            // dd($data);
            $stuffMember->update($data);

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Stuff Member updated successfully'
            ]);

        }catch(\Exception $e){
            DB::rollBack();
            Log::error("message: " . $e->getMessage() . " File: " . $e->getFile() . " Line: " . $e->getLine());
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $stuffMember = StuffMember::findOrFail($id);
        if ($stuffMember->image) {
            deleteFile($stuffMember->image);
        }

        $stuffMember->delete();

        return response()->json([
            'success' => true,
            'message' => 'Member deleted successfully'
        ]);
    }

     public function toggleStatus($id)
    {
        $stuffMember = StuffMember::findOrFail($id);
        $stuffMember->status = $stuffMember->status == 1 ? 0 : 1;
        $stuffMember->save();

        return response()->json(['success' => true, 'status' => $stuffMember->status]);
    }
}
