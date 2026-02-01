<?php

namespace App\Models\Investment\ChartOfAccount;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ExpensePurchaseCategory extends Model
{
    use HasFactory;
    protected $fillable = [
        'type',            // 'expense' or 'purchase'
        'name',            // Category name
        'parent_head_id',  // Foreign key to account_heads or parent_heads
        'child_node_id',   // Foreign key to ledger heads
        'description',     // Description of the category
        'status'          // 'active' or 'inactive'
    ];



    public function expense()
    {
        return $this->hasMany(Expense::class,'expense_category_id');
    }
}
