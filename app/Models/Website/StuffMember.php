<?php

namespace App\Models\Website;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StuffMember extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'sl_no',
        'user_id',
        'designation',
        'address',
        'email',
        'contact_no',
        'status',
        'image',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
