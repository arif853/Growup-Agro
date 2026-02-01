<?php

namespace App\Models\Admin\Investment;


use App\Models\Upazila;
use App\Models\District;
use App\Models\LoyaltyPoints;
use Laravel\Sanctum\HasApiTokens;
use App\Models\LoyaltyPointsRecords;
use App\Models\Ecommerce\ProductOrder;
use Illuminate\Notifications\Notifiable;
use App\Models\Investment\GrowUp\ProjectInvestment;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Investor extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $guard_name = 'investor';
    // public $incrementing = false;
    protected $fillable = [
        'id',
        'name',
        'investor_code',
        'phone',
        'nid',
        'nid_front',
        'nid_back',
        'email',
        'image',
        'district_id',
        'upazila_id',
        'address',
        'raw_password',
        'password',
        'status',
        'created_by',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function bankinginfo()
    {
        return $this->hasOne(InvestorBank::class);
    }
    public function nomineeinfo()
    {
        return $this->hasOne(InvestorNominee::class);
    }
    public function district()
    {
        return $this->belongsTo(District::class);
    }
    public function upazila()
    {
        return $this->belongsTo(Upazila::class);
    }
    public function wallet()
    {
        return $this->hasOne(Wallet::class);
    }

    public function recharges()
    {
        return $this->hasMany(Recharge::class);
    }

    public function investments()
    {
        return $this->hasMany(ProjectInvestment::class);
    }

    public function roiShowings()
    {
        return $this->hasMany(ProjectInvestorRoiShowing::class);
    }
    public function withdraws()
    {
        return $this->hasMany(WithdrawRequest::class);
    }

    public function productOrders()
    {
        return $this->hasMany(ProductOrder::class);
    }

    public function loyaltyPoints()
    {
        return $this->belongsTo(LoyaltyPoints::class, 'id', 'investor_id');
    }

    public function loyaltyPointsRecords()
    {
        return $this->hasMany(LoyaltyPointsRecords::class);
    }
}
