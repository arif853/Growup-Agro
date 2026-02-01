<?php

namespace App\Http\Controllers\Investor;

use App\Http\Controllers\Controller;
use App\Models\Investment\GrowUp\Project;
use App\Models\Investment\GrowUp\ProjectInvestment;
use Illuminate\Http\Request;

class InvestorCertificateController extends Controller
{
    //


    // Show a single certificate
    public function show(Project $project,$investor_id)
    {

        // Ensure logged-in user invested in this project
        $hasInvested = ProjectInvestment::where('investor_id', $investor_id)
            ->where('project_id', $project->id)
            ->exists();

        if (!$hasInvested) {
            abort(403, 'You do not have permission to view this certificate.');
        }

        return view('investor.certificates.show', compact('project'));
    }
}
