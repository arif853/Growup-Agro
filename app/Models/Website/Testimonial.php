<?php

namespace App\Models\Website;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    use HasFactory;
    protected $fillable = [
        'customer_name',
        'customer_designation',
        'customer_organization',
        'title',
        'description',
        'image',
        'status',
    ];
}
