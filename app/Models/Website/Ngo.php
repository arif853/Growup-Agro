<?php

namespace App\Models\Website;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ngo extends Model
{
    use HasFactory;
    protected $fillable = [
        'news_category_id',
        'title',
        'slug',
        'description',
        'location',
        'tags',
        'image',
        'date',
        'status',
    ];
}
