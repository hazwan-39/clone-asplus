<?php

namespace App\Models;

use App\Support\HasAdvancedFilter;
use App\Traits\Tenantable;
use Carbon\Carbon;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tax extends Model
{
    use HasFactory, HasAdvancedFilter, SoftDeletes, Tenantable;

    public $table = 'taxes';

    protected $casts = [
        'is_compound' => 'boolean',
    ];

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public const STATUS_SELECT = [
        'Active'   => 'Active',
        'Inactive' => 'Inactive',
    ];

    public const TAX_TYPE_SELECT = [
        'PERCENTAGE' => 'PERCENTAGE',
        'FIXED'      => 'FIXED',
    ];

    public $filterable = [
        'id',
        'code',
        'tax_name',
        'tax_rate',
        'tax_type',
        'description',
        'status',
    ];

    protected $fillable = [
        'code',
        'tax_name',
        'tax_rate',
        'tax_type',
        'is_compound',
        'description',
        'status',
    ];

    public $orderable = [
        'id',
        'code',
        'tax_name',
        'tax_rate',
        'tax_type',
        'is_compound',
        'description',
        'status',
    ];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function getTaxTypeLabelAttribute($value)
    {
        return static::TAX_TYPE_SELECT[$this->tax_type] ?? null;
    }

    public function getStatusLabelAttribute($value)
    {
        return static::STATUS_SELECT[$this->status] ?? null;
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
