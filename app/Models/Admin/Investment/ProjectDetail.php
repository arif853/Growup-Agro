<?php

namespace App\Models\Admin\Investment;

use Illuminate\Database\Eloquent\Model;
use App\Models\Investment\GrowUp\Project;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Admin\SystemConfiguration\ProjectSecurityInformation;

class ProjectDetail extends Model
{
    use HasFactory;
    protected $fillable = [
        'project_id',
        'project_overview',
        'project_overview_check',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function projectDescSecurInfo()
    {
        return $this->hasMany(ProjectDescSecurInfo::class, 'project_description_id');
    }

    public function securityInformation()
    {
        return $this->belongsToMany(
            ProjectSecurityInformation::class,
            'project_desc_secur_infos', // Pivot table
            'project_description_id',   // Foreign key on pivot table for this model
            'project_security_information_id' // Foreign key on pivot table for the related model
        )->withTimestamps(); // Optional, only if you have timestamps in pivot
    }


}
