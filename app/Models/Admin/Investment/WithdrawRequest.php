<?php

namespace App\Models\Admin\Investment;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class WithdrawRequest extends Model
{
    use HasFactory;
    protected $fillable = [
        'amount',
        'invoice_no',
        'investor_id',
        'status',
        'withdraw_media',
        'send_money_at',
        'send_money_mob_number',
        'send_money_mobile_media',
        'send_money_bank_info',
        'actioned_by',
        'note',
    ];

    public function investor()
    {
        return $this->belongsTo(Investor::class);
    }

    public function actionedBy()
    {
        return $this->belongsTo(User::class, 'actioned_by');
    }

    public function walletTransaction()
    {
        return $this->hasOne(WalletTransaction::class, 'withdraw_request_id');
    }
}
