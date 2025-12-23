<?php

namespace App\Models;

use App\Support\HasAdvancedFilter;
use App\Traits\Tenantable;
use Carbon\Carbon;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Asset extends Model
{
    use HasFactory, HasAdvancedFilter, SoftDeletes, Tenantable;

    public $table = 'assets';

    public const IS_ACTIVE_SELECT = [
        'active'   => 'Active',
        'inactive' => 'Inactive',
    ];

    protected $dates = [
        'purchase_date',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public const USEFUL_LIFE_SELECT = [
        'Active'   => 'Active',
        'Disposed' => 'Disposed',
        'Sold'     => 'Sold',
    ];

    public const DEPRECIATION_METHOD_SELECT = [
        'Straight Line'    => 'Straight Line',
        'Double Declining' => 'Double Declining',
    ];

    protected $fillable = [
        'code',
        'name',
        'asset_type_id',
        'purchase_date',
        'purchase_price',
        'current_value',
        'depreciation_method',
        'useful_life',
        'location',
        'description',
        'is_active',
    ];

    public $orderable = [
        'id',
        'code',
        'name',
        'asset_type.name',
        'purchase_date',
        'purchase_price',
        'current_value',
        'depreciation_method',
        'useful_life',
        'location',
        'description',
        'is_active',
    ];

    public $filterable = [
        'id',
        'code',
        'name',
        'asset_type.name',
        'purchase_date',
        'purchase_price',
        'current_value',
        'depreciation_method',
        'useful_life',
        'location',
        'description',
        'is_active',
    ];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function assetType()
    {
        return $this->belongsTo(AssetType::class);
    }

    public function getPurchaseDateAttribute($value)
    {
        return $value ? Carbon::parse($value)->format(config('project.date_format')) : null;
    }

    public function setPurchaseDateAttribute($value)
    {
        $this->attributes['purchase_date'] = $value ? Carbon::createFromFormat(config('project.date_format'), $value)->format('Y-m-d') : null;
    }

    public function getDepreciationMethodLabelAttribute($value)
    {
        return static::DEPRECIATION_METHOD_SELECT[$this->depreciation_method] ?? null;
    }

    public function getUsefulLifeLabelAttribute($value)
    {
        return static::USEFUL_LIFE_SELECT[$this->useful_life] ?? null;
    }

    public function getIsActiveLabelAttribute($value)
    {
        return static::IS_ACTIVE_SELECT[$this->is_active] ?? null;
    }

    public function getCreatedAtAttribute($value)
    {
        return $value ? Carbon::createFromFormat('Y-m-d H:i:s', $value)->format(config('project.datetime_format')) : null;
    }

    public function getUpdatedAtAttribute($value)
    {
        return $value ? Carbon::createFromFormat('Y-m-d H:i:s', $value)->format(config('project.datetime_format')) : null;
    }

    public function getDeletedAtAttribute($value)
    {
        return $value ? Carbon::createFromFormat('Y-m-d H:i:s', $value)->format(config('project.datetime_format')) : null;
    }

    public function team()
    {
        return $this->belongsTo(Team::class);
    }
}
