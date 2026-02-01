<?php

namespace App\Models\Website;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    use HasFactory;
    protected $fillable = [
        'blog_category_id',
        'title',
        'blog_url',
        'slug',
        'description',
        'image',
        'date',
        'author',
        'tags',
        'status',
    ];
    public function blogCategory()
    {
        return $this->belongsTo(BlogCategory::class);
    }
}
