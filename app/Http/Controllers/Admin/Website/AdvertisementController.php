<?php

namespace App\Http\Controllers\Admin\Website;

use App\Http\Controllers\Controller;
use App\Models\Website\Advertisement;
use Illuminate\Http\Request;

class AdvertisementController extends Controller
{
    public function index() {
        $advertisements = Advertisement::all();
        return view('admin.website.advertisement.index',[
            'advertisements' => $advertisements,
        ]);
    }
    public function toggleStatus($id)
    {
        $advertisement = Advertisement::findOrFail($id);
        $advertisement->status = !$advertisement->status;
        $advertisement->save();
        return redirect()->route('advertisement')->with('success', 'Advertisement status updated successfully.');
    }

    public function update(Request $request, $id)
    {

        $request->validate([
            'title' => 'nullable|string|max:255',
        ]);

        $advertisement = Advertisement::findOrFail($id);
        $advertisement->title = $request->title;


        $advertisement->save();
        return redirect()->route('advertisement')->with('success', 'Advertisement updated successfully.');
    }

    public function destroy($id)
    {
        $advertisement = Advertisement::findOrFail($id);
        $advertisement->delete();
        return redirect()->route('advertisement')->with('success', 'Advertisement deleted successfully.');
    }
}
