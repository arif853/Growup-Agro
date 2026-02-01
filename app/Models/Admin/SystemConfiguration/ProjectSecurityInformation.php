<?php

namespace App\Models\Admin\SystemConfiguration;

use Illuminate\Database\Eloquent\Model;
use App\Models\Investment\GrowUp\Project;
use App\Models\Admin\Investment\ProjectDetail;
use App\Models\Admin\Investment\ProjectDescSecurInfo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProjectSecurityInformation extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'status',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
    public function projectDescSecurInfo()
    {
        return $this->hasMany(ProjectDescSecurInfo::class, 'project_security_information_id');
    }

    public function projectDetails()
    {
        return $this->belongsToMany(
            ProjectDetail::class,
            'project_desc_secur_infos',
            'project_security_information_id',
            'project_description_id'
        )->withTimestamps(); // Optional
    }

}
