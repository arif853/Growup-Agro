<?php

namespace App\Models\Admin\Investment;

use Illuminate\Database\Eloquent\Model;
use App\Models\Admin\Investment\Investor;
use App\Models\Admin\SystemConfiguration\Relation;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class InvestorNominee extends Model
{
    use HasFactory;
    protected $fillable = [
        'investor_id',
        'name',
        'relation_id',
        'contact',
        'nid',
        'address',
    ];

    // Optional: Define relationship if needed
    public function investor()
    {
        return $this->belongsTo(Investor::class);
    }

    public function relation()
    {
        return $this->belongsTo(Relation::class);
    }
}
