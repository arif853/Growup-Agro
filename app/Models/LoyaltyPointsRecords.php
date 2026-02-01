<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use App\Models\LoyaltyPoints;
use Illuminate\Database\Eloquent\Model;
use App\Models\Admin\Investment\Investor;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LoyaltyPointsRecords extends Model
{
    use HasFactory;
    protected $fillable = [
        'investor_id',
        'source_id',
        'source_type',
        'points',
    ];
    public function investor()
    {
        return $this->belongsTo(Investor::class);
    }

    protected static function boot()
    {
        parent::boot();

        static::created(function ($record) {
            // Increment investor total points
            \App\Models\LoyaltyPoints::updateOrCreate(
                ['investor_id' => $record->investor_id],
                ['total_points' => DB::raw('total_points + ' . $record->points)]
            );
        });
    }
}
