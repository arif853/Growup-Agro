<?php

namespace App\Models\Investment\ChartOfAccount;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExpenseItem extends Model
{
    use HasFactory;
    protected $fillable = [
        'expense_id',
        'domain_id',
        'hosting_server_id',
        'item_id',
        'currency',
        'amount',
        'qty',
        'rate',
    ];
}
