<?php

namespace App\Models;

use App\Support\HasAdvancedFilter;
use App\Traits\Auditable;
use App\Traits\Tenantable;
use Carbon\Carbon;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Contact extends Model
{
    use HasFactory, HasAdvancedFilter, SoftDeletes, Tenantable, Auditable;

    public $table = 'contacts';

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $casts = [
        'is_billing'  => 'boolean',
        'is_shipping' => 'boolean',
    ];

    public const IS_ACTIVE_SELECT = [
        'active'   => 'Active',
        'inactive' => 'Inactive',
    ];

    public const TYPE_SELECT = [
        'Customer' => 'Customer',
        'Supplier' => 'Supplier',
        'Employee' => 'Employee',
        'Other' => 'Other',
    ];

    public $filterable = [
        'id',
        'code',
        'company_name',
        'name',
        'registration_no',
        'type',
        'email',
        'phone_no',
        'address',
        'city',
        'state',
        'postcode',
        'country',
        'remark',
        'is_active',
        'department',
        'employee_id'
    ];

    protected $fillable = [
        'code',
        'company_name',
        'name',
        'registration_no',
        'type',
        'email',
        'phone_no',
        'address',
        'city',
        'state',
        'postcode',
        'country',
        'is_billing',
        'is_shipping',
        'remark',
        'is_active',
        'department',
        'employee_id'
    ];

    public $orderable = [
        'id',
        'code',
        'company_name',
        'name',
        'registration_no',
        'type',
        'email',
        'phone_no',
        'address',
        'city',
        'state',
        'postcode',
        'country',
        'is_billing',
        'is_shipping',
        'remark',
        'is_active',
        'department',
        'employee_id'
    ];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function getTypeLabelAttribute($value)
    {
        return static::TYPE_SELECT[$this->type] ?? null;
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
    
    public function getEmailAttribute($value)
    {
        return strtolower($value);
    }

    public function team()
    {
        return $this->belongsTo(Team::class);
    }
}