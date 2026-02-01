<?php

namespace App\Http\Controllers\Admin\Website;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Website\TermAndCondition;

class TermsAndConditionsController extends Controller
{
    public function index()
    {
        $term = TermAndCondition::first();
        return view('admin.website.terms-and-conditions.index',compact(
            'term'
        ));
    }

    public function update(Request $request)
    {
        $request->validate([
            'description' => 'required|string',
        ]);

        $term = TermAndCondition::first();
        $term->update([
            'description' => $request->description,
        ]);

        return redirect()->back()->with('success', 'Terms and Conditions updated successfully.');
    }
}
