<?php

namespace App\Models\Investment\GrowUp;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use App\Models\Admin\Investment\ProjectMedia;
use App\Models\Admin\Investment\ProjectDetail;
use App\Models\Investment\GrowUp\BusinessType;
use App\Models\Investment\GrowUp\InvestmentType;
use App\Models\Investment\GrowUp\ProjectCategory;
use App\Models\Investment\GrowUp\ProjectKeyPoint;
use App\Models\Admin\Investment\WalletTransaction;
use App\Models\Investment\GrowUp\ProjectInvestment;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Investment\ChartOfAccount\ChartOfAccount;
use App\Models\Admin\Investment\ProjectInvestorRoiShowing;
use App\Models\Admin\SystemConfiguration\ProjectSecurityInformation;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_name',
        'slug',
        'project_short_name',
        'project_code',
        'project_area',
        'projected',
        'project_duration_actual',
        'project_duration_viewer',
        'project_category_id',
        'project_id',
        'business_type_id',
        'project_type',
        'can_invest',
        'investment_type_id',
        'image',
        'investment_goal',
        'min_investment_amount',
        'risk_factor',
        'repayment_per_year',
        'annual_roi',
        'investor_roi',
        'project_start_date',
        'project_end_date',
        'roi_start_date',
        'investment_opportunity_days',
        'status',
        'is_long_term',
        'roi_cycle'
    ];

    protected $appends = [
        'projectCategory_name',
        'investmentType_name',
        'businessType_name',
        'total_investment'
    ];

    // Accessors
    public function getProjectCategoryNameAttribute()
    {
        return $this->projectCategory?->project_category_name;
    }

    public function getInvestmentTypeNameAttribute()
    {
        return $this->investmentType?->name;
    }

    public function getBusinessTypeNameAttribute()
    {
        return $this->businessType?->name;
    }

    public function projectCategory()
    {
        return $this->belongsTo(ProjectCategory::class);
    }
    public function investmentType()
    {
        return $this->belongsTo(InvestmentType::class);
    }
    public function businessType()
    {
        return $this->belongsTo(BusinessType::class);
    }
    public function getTotalInvestmentAttribute()
{
    return number_format($this->projectInvestment?->sum('amount') ?? 0, 2);
}
    public function children()
    {
        return $this->hasMany(Project::class, 'project_id');
    }
    public function parent()
    {
        return $this->belongsTo(Project::class, 'project_id');
    }

    public function chartOfAccounts()
    {
        return $this->belongsToMany(ChartOfAccount::class, 'chart_of_account_project', 'project_id', 'chart_of_account_id');
    }

    public function projectMedia()
    {
        return $this->hasOne(ProjectMedia::class);
    }
    public function projectSecurityInformation()
    {
        return $this->hasMany(ProjectSecurityInformation::class);
    }
    public function projectDetail()
    {
        return $this->hasOne(ProjectDetail::class);
    }
    public function projectInvestment()
    {
        return $this->hasMany(ProjectInvestment::class, 'project_id');
    }

    public function securityInformation()
    {
        return $this->belongsToMany(
            ProjectSecurityInformation::class,
            'project_desc_secur_infos', // pivot table name
            'project_description_id',   // this model's foreign key on pivot
            'project_security_information_id' // related model's key on pivot
        )->withTimestamps();
    }

    public function calculateProgress()
    {
        if (!$this->project_start_date || !$this->project_duration_actual) {
            return 0;
        }
        $startDate = Carbon::parse($this->project_start_date);
        $endDate = $startDate->copy()->addDays($this->project_duration_actual);
        $today = now();
        if ($today < $startDate) {
            return 0;
        }
        if ($today >= $endDate) {
            return 100;
        }
        $totalDays = $this->project_duration_actual;
        $elapsedDays = $startDate->diffInDays($today);
        $progress = ($elapsedDays / $totalDays) * 100;
        return min(100, max(0, round($progress, 2)));
    }

    public function roiShowings()
    {
        return $this->hasMany(ProjectInvestorRoiShowing::class);
    }

    public function activeInvestments()
    {
        return $this->hasMany(ProjectInvestment::class)
            ->where('run_roi_calc', true);
    }

    public function keyPoints()
    {
        return $this->hasMany(ProjectKeyPoint::class);
    }

    public function walletTransactions()
    {
        return $this->hasMany(WalletTransaction::class);
    }
    public function capitalReturns()
    {
        return $this->hasMany(WalletTransaction::class, 'project_id')
            ->where('type', 'project_capital_back_to_wallet');
    }

}
