<?php

namespace App\Models\Admin\Investment;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Wallet extends Model
{
    use HasFactory, Notifiable;
    protected $fillable = ['investor_id', 'balance', 'last_updated_at'];

    public function investor()
    {
        return $this->belongsTo(Investor::class);
    }
    public function walletTransactions()
    {
        return $this->hasMany(WalletTransaction::class);
    }
}
