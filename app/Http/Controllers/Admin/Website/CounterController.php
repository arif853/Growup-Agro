<?php

namespace App\Http\Controllers\Admin\Website;

use App\Http\Controllers\Controller;
use App\Models\Website\Counter;
use Illuminate\Http\Request;

class CounterController extends Controller
{
    public function index() {
        $counters = Counter::all();
        return view('admin.website.counter.index',[
            'counters' => $counters,
        ]);
    }
    public function toggleStatus($id)
    {
        $counter = counter::findOrFail($id);
        $counter->status = !$counter->status;
        $counter->save();
        return redirect()->route('counter')->with('success', 'Counter status updated successfully.');
    }

    public function update(Request $request, $id)
    {

        $request->validate([
            'title_1' => 'nullable|string|max:255',
            'amount_1' => ['nullable'],
            'title_2' => 'nullable|string|max:255',
            'amount_2' => ['nullable'],
            'title_3' => 'nullable|string|max:255',
            'amount_3' => ['nullable'],


        ]);

        $counter = counter::findOrFail($id);
        $counter->title_1 = $request->title_1;
        $counter->amount_1 = $request->amount_1;
        $counter->title_2 = $request->title_2;
        $counter->amount_2 = $request->amount_2;
        $counter->title_3 = $request->title_3;
        $counter->amount_3 = $request->amount_3;
        $counter->save();
        return redirect()->route('counter')->with('success', 'Counter updated successfully.');
    }

}
