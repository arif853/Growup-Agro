<?php

namespace App\Models\Investment\ChartOfAccount;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChartOfAccountInvestor extends Model
{
    use HasFactory;
    protected $table = 'chart_of_account_investor';

    protected $fillable = [
        'investor_id',
        'chart_of_account_id',
    ];
}
