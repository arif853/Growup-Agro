<?php

namespace App\Models\Admin\Investment;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvestorNomineeBank extends Model
{
    use HasFactory;
    protected $table = 'investor_nominee_banks';
    protected $fillable = [
        'investor_nominee_id',
        'bank_account_name',
        'bank_name',
        'branch_name',
        'account_number',
        'account_type',
        'routing_number',
        'swift_code',
        'iban',
        'created_at',
        'updated_at'
    ];
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
    public function nominee()
    {
        return $this->belongsTo(InvestorNominee::class, 'investor_nominee_id');
    }
    public function getAccountTypeAttribute($value)
    {
        return $value ? ucwords(str_replace('_', ' ', $value)) : null;
    }
}
