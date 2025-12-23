<?php

namespace App\Models;

use App\Support\HasAdvancedFilter;
use Carbon\Carbon;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AccountType extends Model
{
    use HasFactory, HasAdvancedFilter, SoftDeletes;

    public $table = 'account_types';

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $fillable = [
        'code',
        'name',
        'description',
        'system_type_id',
        'classification',
    ];

    public $orderable = [
        'id',
        'code',
        'name',
        'description',
        'system_type.name',
        'classification',
    ];

    public $filterable = [
        'id',
        'code',
        'name',
        'description',
        'system_type.name',
        'classification',
    ];

    public const CLASSIFICATION_SELECT = [
        'Operation' => 'Operation',
        'Investing' => 'Investing',
        'Financing' => 'Financing',
        'None'      => 'None',
    ];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function systemType()
    {
        return $this->belongsTo(SystemType::class);
    }

    public function getClassificationLabelAttribute($value)
    {
        return static::CLASSIFICATION_SELECT[$this->classification] ?? null;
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
}
