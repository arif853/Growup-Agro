<?php

namespace App\Models\Admin\Investment;

use Illuminate\Database\Eloquent\Model;
use App\Models\Admin\Investment\Investor;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class InvestorBank extends Model
{
    use HasFactory;
    protected $fillable = [
        'investor_id',
        'bank_account_name',
        'bank_name',
        'branch_name',
        'routing_no',
        'account_number',
        'bkash_number',
        'rocket_number',
        'nagad_number',
    ];

    public function investor()
    {
        return $this->belongsTo(Investor::class);
    }
}
