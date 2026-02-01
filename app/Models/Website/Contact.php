<?php

namespace App\Models\Website;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;
    protected $fillable = [
        'branch',
        'address',
        'email',
        'phone',
        'whatsapp',
        'map',
        'status',

    ];
}
