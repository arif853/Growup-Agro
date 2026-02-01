<?php

namespace App\Models\Investment\ChartOfAccount;

use Illuminate\Database\Eloquent\Model;
use App\Models\Investment\GrowUp\Project;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Investment\ChartOfAccount\AccountParty;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ChartOfAccount extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'chart_of_accounts';

    protected $fillable = [
        'account_name',
        'account_code',
        'account_group',
        'parent_id',
        'is_transaction_head',
        'account_type',
        'created_by',
        'updated_by',
        'deleted_by',
        'status',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($account) {
            // Only assign if account_code is not manually set
            if (empty($account->account_code)) {
                $account->account_code = self::generateChartOfAccountCode(
                    $account->account_group,
                    $account->parent_id
                );
            }
        });
    }

    public static function generateChartOfAccountCode($groupId, $parentId = null)
    {
        $groupCode = str_pad($groupId, 2, '0', STR_PAD_LEFT);

        if (is_null($parentId)) {
            $siblingsCount = self::where('account_group', $groupId)
                ->whereNull('parent_id')
                ->count();

            return $groupCode . str_pad($siblingsCount + 1, 2, '0', STR_PAD_LEFT);
        } else {
            $parent = self::find($parentId);
            if (!$parent) throw new \Exception('Invalid parent account');

            $parentCode = $parent->account_code;

            $siblingsCount = self::where('parent_id', $parentId)->count();

            return $parentCode . str_pad($siblingsCount + 1, 2, '0', STR_PAD_LEFT);
        }
    }

    public function party()
    {
        return $this->hasOne(AccountParty::class, 'chart_of_account_id');
    }

    public function parent()
    {
        return $this->belongsTo(ChartOfAccount::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(ChartOfAccount::class, 'parent_id');
    }

    public function childrenRecursive()
    {
        return $this->hasMany(self::class, 'parent_id')->with('childrenRecursive');
    }

    public function projects()
    {
        return $this->belongsToMany(Project::class);
    }

}
