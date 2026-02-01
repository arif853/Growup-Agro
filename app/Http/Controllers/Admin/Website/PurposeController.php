<?php

namespace App\Http\Controllers\Admin\Website;

use App\Http\Controllers\Controller;
use App\Models\Website\Purpose;
use Illuminate\Http\Request;

class PurposeController extends Controller
{
    public function index() {
        $purposes = Purpose::all();

        return view('admin.website.about-us.purpose.index',[
            'purposes' => $purposes,
        ]);
    }

    public function toggleStatus($id)
    {
        $purpose = Purpose::findOrFail($id);
        $purpose->status = !$purpose->status;
        $purpose->save();
        return redirect()->route('purpose.index')->with('success', 'Purpose status updated successfully.');
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);
        $purpose = Purpose::findOrFail($id);
        $purpose->title = $request->title;
        $purpose->description = $request->description;

        $purpose->save();
        return redirect()->route('purpose.index')->with('success', 'Purpose updated successfully.');
    }
}
