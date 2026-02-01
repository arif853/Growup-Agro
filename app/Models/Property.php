<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    use HasFactory;
    protected $fillable = [
        'property_name',
        'slug',
        'location',
        'image',
        'logo',
        'serial_no',
        'status',
    ];

    public function package()
    {
        return $this->hasMany(PropertyPackage::class);
    }

}
