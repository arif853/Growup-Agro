<?php

namespace App\Models\Ecommerce\Product;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    protected $fillable = [
        'product_name',
        'slug',
        'product_code',
        'brand_id',
        'category_id',
        'sub_category_id',
        'sku',
        'purchase_price',
        'selling_price',
        'min_quantity',
        'max_quantity',
        'stock_quantity',
        'unit',
        'description',
        'meta_description',
        'tags',
        'status',
        'video_url'
    ];
    public function productCategory()
    {
        return $this->belongsTo(Category::class,'category_id');
    }
    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }
    public function images()
    {
        return $this->hasMany(ProductMedia::class);
    }

    public function subCategory()
{
    return $this->belongsTo(Category::class, 'sub_category_id');
}

}
