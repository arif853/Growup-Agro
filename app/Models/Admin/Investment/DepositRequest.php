<?php

namespace App\Models\Admin\Investment;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Investment\ChartOfAccount\ChartOfAccount;

class DepositRequest extends Model
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'investor_id',
        'amount',
        'payment_method',
        'bank_name',
        'bank_payment_slip',
        'mobile_number',
        'mobile_transaction_id',
        'status',
        'actioned_by',
        'actioned_at',
        'note',
        'taken',
    ];

    public function investor()
    {
        return $this->belongsTo(Investor::class, 'investor_id');
    }

    public function actionedBy()
    {
        return $this->belongsTo(User::class, 'actioned_by');
    }

    public function walletTransaction()
    {
        return $this->hasOne(WalletTransaction::class);
    }
}
