<?php

namespace App\Models\Investment\GrowUp;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BusinessType extends Model
{
    use HasFactory;
     protected $fillable = [
        'name',
        'code',
        'create_date',
        'status',
    ];
     public function projects()
    {
        return $this->hasMany(Project::class);
    }
}
