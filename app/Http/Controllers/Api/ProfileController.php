<?php

namespace App\Http\Controllers\Api;

use Log;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Admin\Investment\Investor;
use App\Models\Admin\Investment\InvestorBank;
use App\Models\Admin\Investment\InvestorNominee;
use Illuminate\Support\Facades\Storage;
class ProfileController extends Controller
{
    //


    public function updateProfileBank(Request $request)
    {

        // Validate the request

        $request->validate([
            'bank_account_name' => 'nullable|string',
            'bank_name'         => 'nullable|string',
            'branch_name'       => 'nullable|string',
            'account_number'    => 'nullable|string',
            'routing_no'    => 'nullable|string',
            'bkash_number'      => 'nullable|string',
            'rocket_number'     => 'nullable|string',
            'nagad_number'      => 'nullable|string',
        ]);
        $id= Investor::where('investor_code', $request->investor_code)->value('id');

        if (!$id) {
            return response()->json([
                'success' => false,
                'message' => 'Investor bank information not found'
            ], 404);
        }
        $bankInfo = InvestorBank::where('investor_id',$id)->latest()->first();

        if (!$bankInfo) {
            $bankInfo = new InvestorBank();
            $bankInfo->investor_id = $id;
        }
        $bankInfo->bank_account_name = $request->bank_account_name;
        $bankInfo->bank_name = $request->bank_name;
        $bankInfo->branch_name = $request->branch_name;
        $bankInfo->account_number = $request->account_number;
        $bankInfo->routing_no = $request->routing_no;
        $bankInfo->bkash_number = $request->bkash_number;
        $bankInfo->rocket_number = $request->rocket_number;
        $bankInfo->nagad_number = $request->nagad_number;
        $bankInfo->save();


        return response()->json([
            'success' => true,
            'data' => $bankInfo,
            'message' => 'Profile updated successfully'
        ]);
    }

    public function updateNomineeInformationApi(Request $request)
{

    $request->validate([
        'nominee_id'    => 'required|exists:investor_nominees,id',
        'name'          => 'required|string|max:255',
        'contact'       => 'required|string|max:15',
        'nid'           => 'required|string|max:50',
        'relation'      => 'nullable|string|max:255',
        'address'       => 'nullable|string|max:500',
    ]);

    try {
        $investorId = Investor::where('investor_code', $request->investor_code)->value('id');

        if (!$investorId) {
            return response()->json([
                'success' => false,
                'message' => 'Nominee not found for the provided investor.'
            ], 404);
        }
        $nominee = InvestorNominee::where('investor_id', $investorId)
                                  ->first();
 if (!$nominee) {
            $nominee = new InvestorNominee();
            $nominee->investor_id = $investorId;
        }

        $nominee->name        = $request->name;
        $nominee->contact     = $request->contact;
        $nominee->nid         = $request->nid;
        $nominee->relation_id = $request->relation;
        $nominee->address     = $request->address;
        $nominee->save();

        return response()->json([
            'success' => true,
            'data'    => $nominee,
            'message' => 'Nominee information updated successfully.'
        ]);

    } catch (\Exception $e) {
        Log::error('Nominee update failed:', ['error' => $e->getMessage()]);
        return response()->json([
            'success' => false,
            'message' => 'Something went wrong. Please try again.'
        ], 500);
    }
}


public function updateInvestorProfile(Request $request)
{
    // Validate request
    $request->validate([
        // 'name'         => 'nullable|string',
        'phone'        => 'nullable|string|max:15',
        'email'        => 'nullable|email|max:255',
        'district_id'  => 'nullable|exists:districts,id',
        'upazila_id'   => 'nullable|exists:upazilas,id',
        'nid'          => 'nullable|string|max:20',
        'address'      => 'nullable|string',
        'image'        => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    $baseUrl = url('/');

    // Get investor by code
    $investor = Investor::where('investor_code', $request->investor_code)->first();

    if (!$investor) {
        return response()->json([
            'success' => false,
            'message' => 'Investor not found.'
        ], 404);
    }

    // Set image to current image by default
    $image = $investor->image;

    // If new image uploaded, replace old one
    if ($request->hasFile('image')) {
        if ($investor->image && Storage::exists('public/' . $investor->image)) {
            Storage::delete('public/' . $investor->image);
        }

        $file = $request->file('image');
        $fileName = uniqid() . '.' . $file->getClientOriginalExtension();
        $image = $file->storeAs('uploads/investor/image', $fileName, 'public');
    }

    // Update investor details
    $investor->update([
        // 'name'        => $request->name,
        'phone'       => $request->phone,
        'email'       => $request->email,
        'district_id' => $request->district_id,
        'upazila_id'  => $request->upazila_id,
        'nid'         => $request->nid,
        'address'     => $request->address,
        'image'       => $image
    ]);

    return response()->json([
        'success'    => true,
        'message'    => 'Investor profile updated successfully.',
        'data'       => $investor,
        'image_url'  => $baseUrl . '/storage/' . $investor->image
    ]);
}


public function updateInvestorMobileBanking(Request $request)
{
    // Log the request

    // Validate input
    $request->validate([
        'investor_code'   => 'required|exists:investors,investor_code',
        'bkash_number'    => 'nullable|string|max:20',
        'rocket_number'   => 'nullable|string|max:20',
        'nagad_number'    => 'nullable|string|max:20',
    ]);

    // Get the investor ID
    $investorId = Investor::where('investor_code', $request->investor_code)->value('id');

    if (!$investorId) {
        return response()->json([
            'success' => false,
            'message' => 'Investor not found.'
        ], 404);
    }

    // Get or create bank info record
    $bankInfo = InvestorBank::firstOrNew(['investor_id' => $investorId]);

    // Update mobile banking info
    $bankInfo->bkash_number  = $request->bkash_number;
    $bankInfo->rocket_number = $request->rocket_number;
    $bankInfo->nagad_number  = $request->nagad_number;
    $bankInfo->save();

    return response()->json([
        'success' => true,
        'message' => 'Mobile banking information updated successfully.',
        'data'    => $bankInfo
    ]);
}



}
