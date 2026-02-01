<?php

namespace App\Models\Admin\Investment;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use App\Models\Investment\GrowUp\Project;
use App\Models\Investment\GrowUp\ProjectInvestment;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Investment\ChartOfAccount\ChartOfAccount;

class WalletTransaction extends Model
{
    use HasFactory, Notifiable;
    protected $fillable = [
        'project_id',
        'invoice_no',
        'trx_id',
        'wallet_id',
        'type',
        'amount',
        'direction',
        'credit_account_id',
        'debit_account_id',
        'note',
        'recharge_id',
        'deposit_request_id',
        'withdraw_request_id'
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function wallet()
    {
        return $this->belongsTo(Wallet::class);
    }

    public function creaditAccount()
    {
        return $this->belongsTo(ChartOfAccount::class, 'credit_account_id');
    }
    public function debitAccount()
    {
        return $this->belongsTo(ChartOfAccount::class, 'debit_account_id');
    }
    public function recharge()
    {
        return $this->belongsTo(Recharge::class,'recharge_id');
    }

    public function depositRequest()
    {
        return $this->belongsTo(DepositRequest::class, 'deposit_request_id');
    }
    public function withdrawRequest()
    {
        return $this->belongsTo(WithdrawRequest::class, 'withdraw_request_id');
    }

    public function projectInvestment()
    {
        return $this->belongsTo(ProjectInvestment::class, 'invoice_no', 'invoice_no');
    }


}
