<?php

namespace App\Models\Website;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdvisoryCommittee extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'designation',
        'sl_no',
        'address',
        'email',
        'contact_no',
        'status',
        'image'
    ];
}
