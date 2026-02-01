<?php

namespace App\Http\Controllers\Admin\SystemConfiguration;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Admin\SystemConfiguration\Prefix;

class PrefixController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:View Prefix',['only'=>['index']]);
        $this->middleware('permission:Update Prefix',['only'=>['update']]);
    }

    public function index()
    {
        $prefixes = Prefix::all();
        return view('admin.system-configuration.prefix.index', compact('prefixes'));
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'prefix_style' => 'nullable|string',
            'prefix_format' => 'nullable|string',
            'prefix_code' => 'nullable|string',
            'separators' => 'nullable|string',
            'digit_limit' => 'nullable|integer',
        ]);

        $prefix = Prefix::findOrFail($id);
        $prefix->update($request->all());

        return redirect()->back()->with('success', 'Prefix updated successfully.');
    }
}
