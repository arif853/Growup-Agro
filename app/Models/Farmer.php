<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Farmer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'contact_number',
        'district',
        'address',
        'gender',
        'email',
        'nid_number',
        'status',
        'image',
    ];
}
