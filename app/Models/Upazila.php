<?php

namespace App\Models;

use App\Models\Admin\Investment\Investor;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Upazila extends Model
{
    use HasFactory;
    protected $fillable = [
        'district_id',
        'name',
        'bn_name',
        'zone_charge',
        'url',
    ];
    public function district()
    {
        return $this->belongsTo(District::class);
    }
    public function investor()
    {
        return $this->belongsTo(Investor::class);
    }
}
