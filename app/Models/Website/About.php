<?php

namespace App\Models\Website;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class About extends Model
{
    use HasFactory;
    protected $fillable = [
        'title',
        'sub_title',
        'quotes',
        'description',
        'year_of_experience',
        'image',
        'status',
    ];
}
