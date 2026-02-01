<?php

namespace App\Models\Website;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Counter extends Model
{
    use HasFactory;
    protected $fillable = [
        'title_1',
        'amount_1',
        'title_2',
        'amount_2',
        'title_3',
        'amount_3',
        'status',
    ];
}
