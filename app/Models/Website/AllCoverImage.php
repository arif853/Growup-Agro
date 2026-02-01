<?php

namespace App\Models\Website;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AllCoverImage extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'cover_image',
        'status',
    ];
}
