<?php

namespace App\Models;

use App\Models\Admin\Investment\Investor;
use Illuminate\Database\Eloquent\Model;
use App\Models\Investment\GrowUp\Project;
use App\Models\Investment\GrowUp\ProjectInvestment;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Invoice extends Model
{
    use HasFactory;


    protected $fillable = [
        'invoice_no',
        'type',
        'amount',
        'investor_id',
        'farmer_id',
        'project_id',
        'investment_id',
        'property_order_id',
    ];

    // Relationships (optional, if you have related models)
    public function investor()
    {
        return $this->belongsTo(Investor::class, 'investor_id'); // assuming User model
    }

    // public function farmer()
    // {
    //     return $this->belongsTo(User::class, 'farmer_id'); // assuming User model
    // }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function investment()
    {
        return $this->belongsTo(ProjectInvestment::class, 'investment_id');
    }

    // public function propertyOrder()
    // {
    //     return $this->belongsTo(PropertyOrder::class);
    // }
}
