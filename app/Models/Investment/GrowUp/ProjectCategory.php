<?php

namespace App\Models\Investment\GrowUp;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectCategory extends Model
{
    use HasFactory;
    protected $fillable = [
        'project_category_name',
        'project_category_id',
        'create_date',
        'thumbnail_image',
        'status',
    ];
    public function projects()
    {
        return $this->hasMany(Project::class);
    }
    // public function packages()
    // {
    //     return $this->hasMany(Package::class);
    // }
}
