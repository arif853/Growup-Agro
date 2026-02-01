<?php

namespace App\Http\Controllers;

use App\Models\Farmer;
use App\Models\District;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class FarmerController extends Controller
{

    public function __construct()
    {
        $this->middleware('permission:View Farmers',['only'=>['index']]);
        $this->middleware('permission:Create Farmers',['only'=>['store']]);
        $this->middleware('permission:Update Farmers',['only'=>['update']]);
        $this->middleware('permission:Delete Farmers',['only'=>['destroy']]);
        $this->middleware('permission:Toggle Farmers',['only'=>['updateStatus']]);
    }
    public function index()
    {
        $districts = District::get();
        return view('admin.investment.farmer.index', compact('districts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'contact_number' => 'required|string',
            'district' => 'nullable|string',
            'address' => 'nullable|string',
            'gender' => 'nullable|string',
            'email' => 'nullable|email',
            'nid_number' => 'nullable|string',
            'status' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
        ]);

        $farmer = new Farmer();
        $farmer->name = $request->name;
        $farmer->contact_number = $request->contact_number;
        $farmer->district = $request->district;
        $farmer->address = $request->address;
        $farmer->gender = $request->gender;
        $farmer->email = $request->email;
        $farmer->nid_number = $request->nid_number;
        $farmer->status = $request->status;

        // if ($request->hasFile('image')) {
        //     $farmer->image = $request->file('image')->store('farmer_images', 'public');
        // }
        if ($request->hasFile('image')) {
            $path = uploadFile($request->file('image'), 'farmer/images');
            $farmer->image = $path;
        }

        $farmer->save();

        return response()->json(['status' => 201, 'message' => 'Farmer created successfully']);
    }
    public function list(Request $request)
    {
        if ($request->ajax()) {
            $farmers = Farmer::get(); // adjust if needed

            return DataTables::of($farmers)
                ->addColumn('id', function($row) {
                    return $row->id;
                })

                ->addColumn('name', function ($row) {
                    return view('admin.investment.farmer.partials.name', ['row' => $row])->render();
                })

                ->addColumn('contact', function ($row) {
                    return view('admin.investment.farmer.partials.contact', ['row' => $row])->render();
                })

                // ->addColumn('projects', function ($row) {
                //     return view('admin.investment.farmer.partials.projects', ['row' => $row])->render();
                // })


                ->addColumn('status', function ($row) {
                    return view('admin.investment.farmer.partials.status', ['row' => $row])->render();
                })

                ->addColumn('actions', function ($row) {
                    return view('admin.investment.farmer.partials.actions', ['row' => $row])->render();
                })
                ->rawColumns(['image', 'name', 'contact', 'status', 'actions'])
                ->make(true);
        }
    }

    public function updateStatus(Request $request, $id)
    {
        $farmer = Farmer::findOrFail($id);
        $farmer->status = $request->status;
        $farmer->save();

        return response()->json(['message' => 'Farmer status updated successfully.']);
    }
    public function destroy($id)
    {
        $farmer = Farmer::findOrFail($id);
        $farmer->delete();

        return response()->json(['message' => 'Farmer deleted successfully.']);
    }
    public function edit($id)
    {
        $farmer = Farmer::findOrFail($id);
        return response()->json($farmer);
    }



    public function update(Request $request, $id)
    {
        $farmer = Farmer::findOrFail($id);

        $validatedData = $request->validate([
            'edit_name' => 'required|string|max:255',
            'edit_contact_number' => 'required|string|max:20',
            'edit_email' => 'nullable|email|max:255',
            'edit_address' => 'nullable|string|max:255',
            'edit_gender' => 'nullable|in:male,female,others',
            'edit_district' => 'nullable|string|max:100',
            'edit_nid_number' => 'nullable|string|max:50',
            'edit_status' => 'required|in:0,1',
            'edit_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $farmer->name = $validatedData['edit_name'];
        $farmer->contact_number = $validatedData['edit_contact_number'];
        $farmer->email = $validatedData['edit_email'];
        $farmer->address = $validatedData['edit_address'];
        $farmer->gender = $validatedData['edit_gender'];
        $farmer->district = $validatedData['edit_district'];
        $farmer->nid_number = $validatedData['edit_nid_number'];
        $farmer->status = $validatedData['edit_status'];

        // Handle Image Upload
        if ($request->hasFile('edit_image')) {
            $imagePath = $request->file('edit_image')->store('farmers', 'public');
            $farmer->image = $imagePath;
        }

        $farmer->save();

        return response()->json([
            'message' => 'Farmer updated successfully.',
            'data' => $farmer
        ]);
    }

}
