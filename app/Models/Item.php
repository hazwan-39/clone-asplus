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

class Item extends Model
{
    use HasFactory, HasAdvancedFilter, SoftDeletes, Tenantable, Auditable;

    public $table = 'items';

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $casts = [
        'sell_this' => 'boolean',
        'buy_this'  => 'boolean',
    ];

    public const IS_ACTIVE_SELECT = [
        'Active'   => 'Active',
        'Inactive' => 'Inactive',
    ];

    public $filterable = [
        'id',
        'code',
        'name',
        'description',
        'price',
        'income_account.name',
        'expense_account.name',
        'sales_tax.tax_name',
        'is_active',
    ];

    protected $fillable = [
        'code',
        'name',
        'description',
        'price',
        'sell_this',
        'income_account_id',
        'buy_this',
        'expense_account_id',
        'sales_tax_id',
        'is_active',
    ];

    public $orderable = [
        'id',
        'code',
        'name',
        'description',
        'price',
        'sell_this',
        'income_account.name',
        'buy_this',
        'expense_account.name',
        'sales_tax.tax_name',
        'is_active',
    ];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function incomeAccount()
    {
        return $this->belongsTo(Account::class);
    }

    public function expenseAccount()
    {
        return $this->belongsTo(Account::class);
    }

    public function salesTax()
    {
        return $this->belongsTo(Tax::class);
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
