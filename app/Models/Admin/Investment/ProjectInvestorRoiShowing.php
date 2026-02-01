<?php

namespace App\Models\Admin\Investment;

use App\Models\Admin\Investment\Investor;
use App\Models\Investment\GrowUp\Project;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProjectInvestorRoiShowing extends Model
{
    use HasFactory;
    protected $fillable = [
        'id',
        'project_id',
        'investor_id',
        'roi_amount',
        'counting_date',
        'paid_at',
        'created_at',
        'updated_at'
    ];

    // Relationship to Investor
    public function investor()
    {
        return $this->belongsTo(Investor::class, 'investor_id');
    }

    // Relationship to Project
    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id');
    }
}
