<?php

namespace App\Models\Admin\SystemConfiguration;

use Illuminate\Database\Eloquent\Model;
use App\Models\Admin\Investment\InvestorNominee;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Relation extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'status',
    ];

    public function investorNominees()
    {
        return $this->belongsTo(InvestorNominee::class);
    }
}
