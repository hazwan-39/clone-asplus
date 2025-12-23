<?php

namespace App\Models;

use App\Support\HasAdvancedFilter;
use App\Traits\Auditable;
use Carbon\Carbon;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AccountDefault extends Model
{
    use HasFactory, HasAdvancedFilter, SoftDeletes, Auditable;

    public $table = 'account_defaults';

    protected $casts = [
        'is_default' => 'boolean',
    ];

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public const IS_ACTIVE_SELECT = [
        'active'   => 'Active',
        'inactive' => 'Inactive',
    ];

    public $filterable = [
        'id',
        'code',
        'account_type.name',
        'type.name',
        'parent_account.name',
        'name',
        'description',
        'balance',
        'is_active',
    ];

    protected $fillable = [
        'code',
        'account_type_id',
        'type_id',
        'parent_account_id',
        'name',
        'description',
        'balance',
        'is_default',
        'is_active',
    ];

    public $orderable = [
        'id',
        'code',
        'account_type.name',
        'type.name',
        'parent_account.name',
        'name',
        'description',
        'balance',
        'is_default',
        'is_active',
    ];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function accountType()
    {
        return $this->belongsTo(AccountType::class);
    }

    public function type()
    {
        return $this->belongsTo(AccountCategory::class);
    }

    public function parentAccount()
    {
        return $this->belongsTo(self::class);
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
}
