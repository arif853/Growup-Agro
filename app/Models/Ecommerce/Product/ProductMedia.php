<?php

namespace App\Models\Ecommerce\Product;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductMedia extends Model
{
    use HasFactory;
     protected $fillable = ['product_id', 'image'];

    public function project()
    {
        return $this->belongsTo(Product::class);
    }

}

