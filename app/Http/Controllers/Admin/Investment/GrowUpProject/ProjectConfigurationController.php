<?php

namespace App\Http\Controllers\Admin\Investment\GrowUpProject;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Investment\GrowUp\Project;
use App\Models\Investment\GrowUp\BusinessType;
use App\Models\Investment\GrowUp\InvestmentType;

class ProjectConfigurationController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:View ProjectConfig',['only'=>['index']]);
    }
    public function index()
    {
        $businesstypes = BusinessType::all();
        return view('admin.investment.growup-projects.project-config.index', compact('businesstypes'));
    }
    public function investmenttypesindex()
    {
        $investmenttypes = InvestmentType::all();
        return view('admin.investment.growup-projects.project-config.investmentindex', compact('investmenttypes'));
    }

    public function getBusinessTypeProjects(Request $request)
    {
        $businessTypeId = $request->input('business_type_id');

        $projects = Project::where('business_type_id', $businessTypeId)->get();

        return response()->json([
            'success' => true,
            'data' => $projects
        ]);
    }

    public function getInvestmentTypeProjects(Request $request)
    {
        $investmentTypeId = $request->input('investment_type_id');

        $projects = Project::where('investment_type_id', $investmentTypeId)->get();

        return response()->json([
            'success' => true,
            'data' => $projects
        ]);
    }


}
