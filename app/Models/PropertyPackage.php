<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PropertyPackage extends Model
{
    use HasFactory;
    protected $fillable = [
        'property_id',
        'package_name',
        'slug',
        'description',
        'image',
        'serial_no',
        'status',
    ];
    public function property()
    {
        return $this->belongsTo(Property::class);
    }
}
