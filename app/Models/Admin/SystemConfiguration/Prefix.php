<?php

namespace App\Models\Admin\SystemConfiguration;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prefix extends Model
{
    use HasFactory;
    protected $fillable = [
        'prefix_name',
        'prefix_style',
        'prefix_format',
        'prefix_code',
        'separators',
        'digit_limit',
    ];
}
