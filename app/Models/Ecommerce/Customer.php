<?php

namespace App\Models\Ecommerce;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Customer extends Authenticatable
{
    use HasFactory;

    protected $fillable = [
        'customer_code',
        'name',
        'phone',
        'email',
        'image',
        'address',
        'district_id',
        'upazila_id',
        'raw_password',
        'password',
        'remember_token',
        'status',
        'created_by'
    ];

    public function productOrders()
    {
        return $this->hasMany(ProductOrder::class);
    }

}
