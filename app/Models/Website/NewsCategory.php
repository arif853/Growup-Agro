<?php

namespace App\Models\Website;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NewsCategory extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'status',
    ];

    public function news()
    {
        return $this->hasMany(News::class);
    }
}
