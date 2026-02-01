<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Investment\GrowUp\Project;
    use Carbon\Carbon;

class ProjectController extends Controller
{
    //

public function allprojects(Request $request)
{
  $baseUrl = url('/');

    // Fetch and group regular projects
    $projects = Project::with('investmentType')
        ->withSum('projectInvestment as raised', 'amount')
        ->where([['can_invest', 1]])
        ->orderBy('project_start_date', 'desc')
        ->get()
        ->map(function ($project) use ($baseUrl) {
            // Fix image path
            if ($project->image) {
                $relativePath = str_replace('/public', '/storage/public', $project->image);
                $project->image_url = $baseUrl . '/storage/' . $relativePath;
            } else {
                $project->image_url = null;
            }

            // Calculate remaining opportunity days
            if ($project->project_start_date && $project->investment_opportunity_days) {
                // Define and normalize dates to the beginning of the day, just like in the JS
                $startDate = \Carbon\Carbon::parse($project->project_start_date)->startOfDay();
                $today = \Carbon\Carbon::now()->startOfDay();
                $opportunityDays = (int) $project->investment_opportunity_days;
        
                // Calculate the end date
                $endDate = $startDate->copy()->addDays($opportunityDays);
        
                $remainingDays = 0;
        
                if ($today->lt($startDate)) {
                    // Case 1: The investment period hasn't started yet.
                    // Remaining days = (days until start) + (total opportunity days).
                    $daysUntilStart = $today->diffInDays($startDate);
                    $remainingDays = $daysUntilStart + $opportunityDays;
                } else if ($today->gte($endDate)) {
                    // Case 2: The investment period has ended.
                    $remainingDays = 0;
                } else {
                    // Case 3: We are within the investment period.
                    // Remaining days = days from today until the end date.
                    $remainingDays = $today->diffInDays($endDate);
                }
        
                $project->remaining_opportunity_days = $remainingDays;
            } else {
                $project->remaining_opportunity_days = 0;
            }

            // Raised & remaining goal
            $project->raised = (float) $project->raised;
            $investmentGoal = (float) $project->investment_goal;
            $project->remaining_goal = max(0, $investmentGoal - $project->raised);

            return $project;
        })
        ->groupBy(fn($p) => $p->investmentType?->name ?? 'Unknown');

         $durationThreshold = 150;

    // Fetch live projects
    $liveProjects = Project::with(['businessType', 'projectInvestment', 'projectCategory'])
        ->where('project_start_date', '>', now())
        ->where(function ($query) {
            $query->whereNull('project_duration_actual')
                ->orWhere(function ($q) {
                    $q->whereNotNull('project_duration_actual')
                        ->whereRaw('DATE_ADD(project_start_date, INTERVAL project_duration_actual DAY) >= ?', [now()]);
                });
        })
        ->where('status', 1)
        ->latest()
        ->get()
        ->map(function ($project) use ($baseUrl) {
            // Reuse same transformation logic as above
            if ($project->image) {
                $relativePath = str_replace('/public', '/storage/public', $project->image);
                $project->image_url = $baseUrl . '/storage/' . $relativePath;
            } else {
                $project->image_url = null;
            }

            if ($project->project_start_date && $project->investment_opportunity_days) {
                // Define and normalize dates to the beginning of the day, just like in the JS
                $startDate = \Carbon\Carbon::parse($project->project_start_date)->startOfDay();
                $today = \Carbon\Carbon::now()->startOfDay();
                $opportunityDays = (int) $project->investment_opportunity_days;
        
                // Calculate the end date
                $endDate = $startDate->copy()->addDays($opportunityDays);
        
                $remainingDays = 0;
        
                if ($today->lt($startDate)) {
                    // Case 1: The investment period hasn't started yet.
                    // Remaining days = (days until start) + (total opportunity days).
                    $daysUntilStart = $today->diffInDays($startDate);
                    $remainingDays = $daysUntilStart + $opportunityDays;
                } else if ($today->gte($endDate)) {
                    // Case 2: The investment period has ended.
                    $remainingDays = 0;
                } else {
                    // Case 3: We are within the investment period.
                    // Remaining days = days from today until the end date.
                    $remainingDays = $today->diffInDays($endDate);
                }
        
                $project->remaining_opportunity_days = $remainingDays;
            } else {
                $project->remaining_opportunity_days = 0;
            }

            $project->raised = (float) $project->projectInvestment->sum('amount');
            $investmentGoal = (float) $project->investment_goal;
            $project->remaining_goal = max(0, $investmentGoal - $project->raised);

            return $project;
        });


    $LongTermProjects = Project::with(['businessType', 'projectInvestment', 'projectCategory'])
        ->where('project_duration_actual', '>', $durationThreshold)
        // ->where(function ($query) {
        //     $query->whereNull('project_duration_actual')
        //         ->orWhere(function ($q) {
        //             $q->whereNotNull('project_duration_actual')
        //                 ->whereRaw('DATE_ADD(project_start_date, INTERVAL project_duration_actual DAY) >= ?', [now()]);
        //         });
        // })
        // ->where('status', 1)
        ->latest()
        ->orderBy('project_start_date', 'asc')
        ->get()
        ->map(function ($project) use ($baseUrl) {
            // Reuse same transformation logic as above
            if ($project->image) {
                $relativePath = str_replace('/public', '/storage/public', $project->image);
                $project->image_url = $baseUrl . '/storage/' . $relativePath;
            } else {
                $project->image_url = null;
            }

            if ($project->project_start_date && $project->investment_opportunity_days) {
                // Define and normalize dates to the beginning of the day, just like in the JS
                $startDate = \Carbon\Carbon::parse($project->project_start_date)->startOfDay();
                $today = \Carbon\Carbon::now()->startOfDay();
                $opportunityDays = (int) $project->investment_opportunity_days;
        
                // Calculate the end date
                $endDate = $startDate->copy()->addDays($opportunityDays);
        
                $remainingDays = 0;
        
                if ($today->lt($startDate)) {
                    // Case 1: The investment period hasn't started yet.
                    // Remaining days = (days until start) + (total opportunity days).
                    $daysUntilStart = $today->diffInDays($startDate);
                    $remainingDays = $daysUntilStart + $opportunityDays;
                } else if ($today->gte($endDate)) {
                    // Case 2: The investment period has ended.
                    $remainingDays = 0;
                } else {
                    // Case 3: We are within the investment period.
                    // Remaining days = days from today until the end date.
                    $remainingDays = $today->diffInDays($endDate);
                }
        
                $project->remaining_opportunity_days = $remainingDays;
            } else {
                $project->remaining_opportunity_days = 0;
            }

            $project->raised = (float) $project->projectInvestment->sum('amount');
            $investmentGoal = (float) $project->investment_goal;
            $project->remaining_goal = max(0, $investmentGoal - $project->raised);

            return $project;
        });

    $ShortTermProjects = Project::with(['businessType', 'projectInvestment', 'projectCategory'])
        ->where('project_duration_actual', '<=', $durationThreshold)
        // ->where(function ($query) {
        //     $query->whereNull('project_duration_actual')
        //         ->orWhere(function ($q) {
        //             $q->whereNotNull('project_duration_actual')
        //                 ->whereRaw('DATE_ADD(project_start_date, INTERVAL project_duration_actual DAY) >= ?', [now()]);
        //         });
        // })
        // ->where('status', 1)
        ->latest()
        ->get()
        ->map(function ($project) use ($baseUrl) {
            // Reuse same transformation logic as above
            if ($project->image) {
                $relativePath = str_replace('/public', '/storage/public', $project->image);
                $project->image_url = $baseUrl . '/storage/' . $relativePath;
            } else {
                $project->image_url = null;
            }

            if ($project->project_start_date && $project->investment_opportunity_days) {
                // Define and normalize dates to the beginning of the day, just like in the JS
                $startDate = \Carbon\Carbon::parse($project->project_start_date)->startOfDay();
                $today = \Carbon\Carbon::now()->startOfDay();
                $opportunityDays = (int) $project->investment_opportunity_days;
        
                // Calculate the end date
                $endDate = $startDate->copy()->addDays($opportunityDays);
        
                $remainingDays = 0;
        
                if ($today->lt($startDate)) {
                    // Case 1: The investment period hasn't started yet.
                    // Remaining days = (days until start) + (total opportunity days).
                    $daysUntilStart = $today->diffInDays($startDate);
                    $remainingDays = $daysUntilStart + $opportunityDays;
                } else if ($today->gte($endDate)) {
                    // Case 2: The investment period has ended.
                    $remainingDays = 0;
                } else {
                    // Case 3: We are within the investment period.
                    // Remaining days = days from today until the end date.
                    $remainingDays = $today->diffInDays($endDate);
                }
        
                $project->remaining_opportunity_days = $remainingDays;
            } else {
                $project->remaining_opportunity_days = 0;
            }

            $project->raised = (float) $project->projectInvestment->sum('amount');
            $investmentGoal = (float) $project->investment_goal;
            $project->remaining_goal = max(0, $investmentGoal - $project->raised);

            return $project;
        });

    // Append live projects to the grouped list under a custom investment type name
    $projects['Live Projects'] = $liveProjects;
    $projects['Long Term'] = $LongTermProjects;
    $projects['Short Term'] = $ShortTermProjects;


    return response()->json([
        'message' => 'List of projects',
        'projects' => $projects,
    ]);
}


}
