<?php

namespace App\Models\Investment\GrowUp;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvestmentType extends Model
{
    use HasFactory;
     protected $fillable = [
        'parent_type',
        'name',
        'code',
        'create_date',
        'status',
    ];
     public function projects()
    {
        return $this->hasMany(Project::class);
    }
     public function parent()
    {
        return $this->hasOne(InvestmentType::class,'id','parent_type');
    }

}
