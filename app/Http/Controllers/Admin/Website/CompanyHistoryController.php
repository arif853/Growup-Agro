<?php

namespace App\Http\Controllers\Admin\Website;

use App\Http\Controllers\Controller;
use App\Models\Website\CompanyHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CompanyHistoryController extends Controller
{
    public function index() {
        $historys = CompanyHistory::all();
        return view('admin.website.about-us.company-history.index',[
            'historys' => $historys,
        ]);
    }
    private function handleFileUpload($file, $path)
    {
        $fileName = uniqid() . '.' . $file->getClientOriginalExtension();
        return $file->storeAs('uploads/' . $path, $fileName, 'public');
    }

    private function handleFileDelete($filePath)
    {
        if ($filePath && Storage::exists('public/' . $filePath)) {
            Storage::delete('public/' . $filePath);
        }

    }
    public function store(Request $request) {

        $request->validate([
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'year' => 'nullable|digits:4|integer|min:1900|max:' . date('Y'),
            'image' => 'nullable|image|mimes:jpg,svg,jpeg,png,jpg,gif|max:2048',
        ]);

        $history = new CompanyHistory();
        $history->title = $request->title;
        $history->description = $request->description;
        $history->year = $request->year;
        if ($request->hasFile('image')) {
            $history->image = $this->handleFileUpload($request->file('image'), 'company-history');
        }
        $history->save();
        return redirect()->route('company-history.index')->with('success', 'Company History created successfully.');
    }

    public function toggleStatus($id)
    {
        $history = CompanyHistory::findOrFail($id);
        $history->status = !$history->status;
        $history->save();
        return redirect()->route('company-history.index')->with('success', 'Company History status updated successfully.');
    }

    public function update(Request $request, $id)
    {

        $request->validate([
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'year' => 'nullable|digits:4|integer|min:1900|max:' . date('Y'),
            'image' => 'nullable|image|mimes:jpg,svg,jpeg,png,jpg,gif|max:2048',
        ]);
        $history = CompanyHistory::findOrFail($id);
        $history->title = $request->title;
        $history->description = $request->description;
        $history->year = $request->year;
        if ($request->hasFile('image')) {
            $this->handleFileDelete($history->image);
            $history->image = $this->handleFileUpload($request->file('image'), 'company-history');
        }
        $history->save();
        return redirect()->route('company-history.index')->with('success', 'Company History updated successfully.');
    }

    public function destroy($id)
    {
        $history = CompanyHistory::findOrFail($id);
        $this->handleFileDelete($history->image);
        $history->delete();
        return redirect()->route('company-history.index')->with('success', 'Company History deleted successfully.');
    }
}
