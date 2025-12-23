<?php

namespace App\Models;

use App\Support\HasAdvancedFilter;
use App\Traits\Tenantable;
use Carbon\Carbon;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PurchaseOrder extends Model
{
    use HasFactory, HasAdvancedFilter, SoftDeletes, Tenantable;

    public $table = 'purchase_orders';

    protected $dates = [
        'order_date',
        'expected_delivery_date',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public const STATUS_SELECT = [
        'Pending'   => 'Pending',
        'Received'  => 'Received',
        'Partial'   => 'Partial',
        'Cancelled' => 'Cancelled',
    ];

    protected $fillable = [
        'code',
        'supplier_id',
        'order_number',
        'order_date',
        'expected_delivery_date',
        'total_amount',
        'status',
        'title',
        'notes',
        'terms',
    ];

    public $orderable = [
        'id',
        'code',
        'supplier.company_name',
        'order_number',
        'order_date',
        'expected_delivery_date',
        'total_amount',
        'status',
        'title',
        'notes',
        'terms',
    ];

    public $filterable = [
        'id',
        'code',
        'supplier.company_name',
        'order_number',
        'order_date',
        'expected_delivery_date',
        'total_amount',
        'status',
        'title',
        'notes',
        'terms',
    ];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public static function generatePurchaseOrderNumber($teamId, $number)
    {
        $company = Company::where('team_id', $teamId)->first();
        $prefix = $company ? $company->prefix_purchase_order : 'PO';

        return $prefix . str_pad($number, 5, '0', STR_PAD_LEFT);
    }

    public function supplier()
    {
        return $this->belongsTo(Contact::class);
    }

    // public function getOrderDateAttribute($value)
    // {
    //     return $value ? Carbon::parse($value)->format(config('project.date_format')) : null;
    // }

    // public function setOrderDateAttribute($value)
    // {
    //     $this->attributes['order_date'] = $value ? Carbon::createFromFormat(config('project.date_format'), $value)->format('Y-m-d') : null;
    // }

    // public function getExpectedDeliveryDateAttribute($value)
    // {
    //     return $value ? Carbon::parse($value)->format(config('project.date_format')) : null;
    // }

    // public function setExpectedDeliveryDateAttribute($value)
    // {
    //     $this->attributes['expected_delivery_date'] = $value ? Carbon::createFromFormat(config('project.date_format'), $value)->format('Y-m-d') : null;
    // }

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

    public function purchaseOrderItems()
    {
        return $this->hasMany(PurchaseOrderItem::class);
    }
}
