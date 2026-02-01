<?php

namespace App\Models\Ecommerce;

use App\Models\Admin\Investment\Investor;
use App\Models\Ecommerce\Product\Product;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_no',
        'total_order_price',
        'shipping_charge',
        'coupon_code_id',
        'coupon_code',
        'coupon_start_date',
        'coupon_end_date',
        'coupon_flat_price',
        'coupon_percentage',
        'flat_or_prcent',
        'discount',
        'total_payable',
        'total_paid',
        'delivery_address',
        'delivery_area',
        'contact_no',
        'payment_type',
        'comment',
        'order_completed_at',
        'order_status',
        'investor_id',
        'customer_id',
        'product_id',
        'user_id',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function investor()
    {
        return $this->belongsTo(Investor::class);
    }

     public function product()
    {
        return $this->belongsTo(Product::class);
    }

}
