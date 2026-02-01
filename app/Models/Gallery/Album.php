<?php

namespace App\Models\Gallery;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Album extends Model
{
    use HasFactory;
     protected $fillable = [
        'album_name',
        'slug',
        'album_image',
        'status',
    ];

    public function gallery()
    {
        return $this->hasMany(Gallery::class);
    }
}
