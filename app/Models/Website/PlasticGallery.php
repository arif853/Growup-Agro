<?php

namespace App\Models\Website;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlasticGallery extends Model
{
    use HasFactory;
    protected $fillable = [
        'plastic_album_id',
        'gallery_image',
        'status',
    ];
    public function plasticAlbum()
    {
        return $this->belongsTo(PlasticAlbum::class);
    }
}
