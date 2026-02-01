<?php

namespace App\Models\Admin\Investment;

use Illuminate\Database\Eloquent\Model;
use App\Models\Investment\GrowUp\Project;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProjectMedia extends Model
{
    use HasFactory;
     protected $fillable = [
        'project_id',
        'youtube_embed_link',
        'meta_description',
        'thumbnil_image',
        'status',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}
