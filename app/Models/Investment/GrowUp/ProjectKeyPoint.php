<?php

namespace App\Models\Investment\GrowUp;

use Illuminate\Database\Eloquent\Model;
use App\Models\Investment\GrowUp\Project;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProjectKeyPoint extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'project_id',
        'title',
        'description',
    ];

    /**
     * Get the project that this key point belongs to.
     */
    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}
