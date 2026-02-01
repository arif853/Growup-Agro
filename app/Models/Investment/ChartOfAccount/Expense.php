<?php

namespace App\Models\Investment\ChartOfAccount;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Investment\ChartOfAccount\ChartOfAccount;
use App\Models\Investment\ChartOfAccount\ExpenseDocument;
use App\Models\Investment\ChartOfAccount\CashAndBankAccount;

class Expense extends Model
{
    use HasFactory;

    protected $fillable = [
        'expense_category',
        'expense_category_id',
        'cash_and_bank_accounts_id',
        'transaction_date',
        'expense_amount',
        'expense_for',
        'expense_by',
        'created_by',
        'description',
        'status',
        'frequency',
        'total_cycles',
        'cycle_completed',
        'start_date',
        'last_run_date',
        'next_run_date',
        'updated_by',
        'deleted_by',
    ];
    public function expenseAccount()
    {
        return $this->belongsTo(ChartOfAccount::class, 'expense_category_id');
    }
    public function expenseDocuments()
    {
        return $this->hasMany(ExpenseDocument::class);
    }

    public function cashandbankaccount()
    {
        return $this->belongsTo(CashAndBankAccount::class, 'cash_and_bank_accounts_id');
    }
    public function expensetype()
    {
        return $this->belongsTo(ExpensePurchaseCategory::class, 'expense_category_id');
    }

    public function CreatedBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
    public function deletedBy()
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }
}
