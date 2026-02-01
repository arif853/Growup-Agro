<?php

namespace App\Models\Investment\ChartOfAccount;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Investment\ChartOfAccount\ChartOfAccount;

class AccountParty extends Model
{
    use HasFactory,SoftDeletes;

    protected $guarded = [];

    public function chartOfAccount()
    {
        return $this->belongsTo(ChartOfAccount::class,'chart_of_account_id');
    }
}
