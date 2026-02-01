<?php

namespace App\Models\Investment\GrowUp;

use App\Models\Invoice;
use Illuminate\Database\Eloquent\Model;
use App\Models\Admin\Investment\Investor;
use App\Models\Admin\Investment\WalletTransaction;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Admin\Investment\ProjectInvestorRoiShowing;

class ProjectInvestment extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'investor_id',
        'amount',
        'investment_date',
        'invoice_no',
        'investment_media',
        'roi_disbursement',
        'run_roi_calc',
    ];

    // Relationships
    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id');
    }

    public function investor()
    {
        return $this->belongsTo(Investor::class, 'investor_id');
    }

    public function roiShowings()
    {
        return $this->hasMany(ProjectInvestorRoiShowing::class, 'investor_id', 'investor_id')
            ->where('project_id', $this->project_id);
    }

    public function invoice() {
         return $this->belongsTo(Invoice::class);
    }
    // keep this (do not remove)
    public function walletTransaction()
    {
        return $this->hasOne(WalletTransaction::class, 'invoice_no', 'invoice_no');
    }
    // keep this also (do not remove)
    public function walletTransactions()
    {
        return $this->hasMany(WalletTransaction::class, 'project_id');
    }


}
