<?php

namespace App\Http\Controllers\Admin\Website;

use App\Http\Controllers\Controller;
use App\Models\Website\Achievement;
use Illuminate\Http\Request;

class AchievementController extends Controller
{
    public function index() {
        $achievements = Achievement::all();
        return view('admin.website.achievement.index',[
            'achievements' => $achievements,
        ]);
    }
    public function store(Request $request) {

        $request->validate([
            'title' => 'nullable|string|max:255',
             'amount' => ['nullable', 'regex:/^(\d{1,3}(,\d{3})*|\d+)$/'],
        ]);

        $achievement = new Achievement();
        $achievement->title = $request->title;
        $achievement->amount = $request->amount;
        $achievement->save();
        return redirect()->route('achievement')->with('success', 'Achievement created successfully.');
    }

    public function toggleStatus($id)
    {
        $achievement = Achievement::findOrFail($id);
        $achievement->status = !$achievement->status;
        $achievement->save();
        return redirect()->route('achievement')->with('success', 'Achievement status updated successfully.');
    }

    public function update(Request $request, $id)
    {

        $request->validate([
            'title' => 'nullable|string|max:255',
            'amount' => ['nullable', 'regex:/^(\d{1,3}(,\d{3})*|\d+)$/'],
        ]);

        $achievement = Achievement::findOrFail($id);
        $achievement->title = $request->title;
        $achievement->amount = $request->amount;


        $achievement->save();
        return redirect()->route('achievement')->with('success', 'Achievement updated successfully.');
    }

    public function destroy($id)
    {
        $achievement = Achievement::findOrFail($id);
        $achievement->delete();
        return redirect()->route('achievement')->with('success', 'Achievement deleted successfully.');
    }
}
