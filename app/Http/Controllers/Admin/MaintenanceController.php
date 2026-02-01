<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Artisan;

class MaintenanceController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:View Maintenance',['only'=>['index']]);
    }
    public function index() {
        return view('admin.maintenance');
    }

    public function clearCache()
    {
        Artisan::call('route:clear');
        Artisan::call('cache:clear');
        Artisan::call('config:clear');
        Artisan::call('optimize:clear');
        return redirect()->back()->with('success', 'Cache cleared!!');
    }

    public function storageLink()
    {
        Artisan::call('storage:link');
        return redirect()->back()->with('success', 'Storage link recreated successfully!');
    }
}
