<?php

namespace App\Models\Investment\ChartOfAccount;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExpenseDocument extends Model
{
    use HasFactory;

    protected $fillable = [
        'expense_id',
        'document_path',
    ];
    public function expense()
    {
        return $this->belongsTo(Expense::class);
    }
}
