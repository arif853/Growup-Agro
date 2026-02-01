<?php

namespace App\Models\Gallery;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    use HasFactory;
    protected $fillable = [
        'album_id',
        'gallery_image',
        'status',
    ];
    public function album()
    {
        return $this->belongsTo(Album::class);
    }


}
