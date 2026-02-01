<?php

namespace App\Models\Investment\ChartOfAccount;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CashAndBankAccount extends Model
{
    use HasFactory;
    protected $fillable = [
        'cash_or_bank_account_name',
        'account_type',
        'bank_name',
        'account_number',
        'bank_account_type',
        'account_holder_name',
        'phone',
        'email',
        'opening_date',
        'opening_balance',
        'current_balance',
        'bank_logo',
        'status',
        'coa_id',
        'routing_number'
    ];

}
