<?php

namespace App\Http\Controllers\Admin\Website;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Website\PrivacyPolicy;

class PrivacyPolicyController extends Controller
{
    public function index()
    {
        $privacy = PrivacyPolicy::first();
        return view('admin.website.privacy-and-policy.index',compact(
            'privacy'
        ));
    }

    public function update(Request $request)
    {
        $request->validate([
            'description' => 'required|string',
        ]);

        $privacy = PrivacyPolicy::first();
        $privacy->update([
            'description' => $request->description,
        ]);

        return redirect()->back()->with('success', 'Privacy and Policy updated successfully.');
    }
}
