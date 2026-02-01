<?php

namespace App\Models\Admin\Investment;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Admin\SystemConfiguration\ProjectSecurityInformation;

class ProjectDescSecurInfo extends Model
{
    use HasFactory;
    protected $fillable = [
        'project_description_id',
        'project_security_information_id',
    ];
    public function projectDescription()
    {
        return $this->belongsTo(ProjectDetail::class, 'project_description_id');
    }
    public function projectSecurityInformation()
    {
        return $this->belongsTo(ProjectSecurityInformation::class, 'project_security_information_id');
    }
}
