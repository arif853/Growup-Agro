<?php

namespace App\Models\Admin\Investment;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Investment\ChartOfAccount\ChartOfAccount;

class Recharge extends Model
{
    use HasFactory;
    protected $fillable = [
        'recharge_by',
        'investor_id',
        'amount',
        'chart_of_account_id',
        'note'
    ];

    public function rechargeBy()
    {
        return $this->belongsTo(User::class, 'recharge_by');
    }

    public function investor()
    {
        return $this->belongsTo(Investor::class);
    }

    public function chartOfAccount()
    {
        return $this->belongsTo(ChartOfAccount::class);
    }

     public function walletTransaction()
    {
        return $this->belongsTo(WalletTransaction::class, 'recharge_id');
    }
}
