<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Admin\Investment\Investor;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LoyaltyPoints extends Model
{
    use HasFactory;
    protected $fillable = [
        'investor_id',
        'total_points',
        'first_time_use',
    ];

    public function investor()
    {
        return $this->belongsTo(Investor::class);
    }


}
