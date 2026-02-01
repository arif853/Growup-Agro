<?php

namespace App\Models\Ecommerce\Product;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    use HasFactory;
     protected $fillable = [
        'brand_name',
        'slug',
        'brand_id',
        'image',
        'status',
    ];
     public function products()
    {
        return $this->hasMany(Product::class);
    }
}
