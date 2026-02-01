<?php

namespace App\Models\Website;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlasticAlbum extends Model
{
    use HasFactory;
    protected $fillable = [
        'album_name',
        'slug',
        'album_image',
        'status',
    ];

    public function plasticGallery()
    {
        return $this->hasMany(PlasticGallery::class);
    }
}
