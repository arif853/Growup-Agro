<?php

namespace App\Models\Website;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyHistory extends Model
{
    use HasFactory;
    protected $fillable = [
        'title',
        'description',
        'year',
        'image',
        'status',
    ];
}
