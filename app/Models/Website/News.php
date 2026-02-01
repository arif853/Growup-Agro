<?php

namespace App\Models\Website;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    use HasFactory;
    protected $fillable = [
        'news_category_id',
        'title',
        'news_url',
        'slug',
        'description',
        'image',
        'date',
        'author',
        'tags',
        'status',
    ];
    public function newsCategory()
    {
        return $this->belongsTo(NewsCategory::class);
    }
}
