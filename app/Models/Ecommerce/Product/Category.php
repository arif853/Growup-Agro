<?php

namespace App\Models\Ecommerce\Product;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;
    protected $fillable = [
        'category_name',
        'slug',
        'product_category_id',
        'category_id',
        'icon',
        'status',
    ];
    public function children()
    {
        return $this->hasMany(Category::class, 'category_id');
    }
    public function parent()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
     public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function subCategoryProducts()
    {
        return $this->hasMany(Product::class, 'sub_category_id');
    }

}
