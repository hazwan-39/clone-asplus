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
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class PurchasePayment extends Model implements HasMedia
{
    use HasFactory, HasAdvancedFilter, SoftDeletes, Tenantable, InteractsWithMedia, Auditable;

    public $table = 'purchase_payments';

    protected $appends = [
        'file',
    ];

    protected $dates = [
        'payment_date',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public const STATUS_SELECT = [
        'Completed' => 'Completed',
        'Pending'   => 'Pending',
        'Failed'    => 'Failed',
    ];

    public const PAYMENT_METHOD_SELECT = [
        'Cash'          => 'Cash',
        'Credit Card'   => 'Credit Card',
        'Cheque'        => 'Cheque',
        'Bank Transfer' => 'Bank Transfer',
    ];

    // protected $fillable = [
    //     'purchase_order_id',
    //     'payment_date',
    //     'payment_amount',
    //     'payment_method',
    //     'payment_reference',
    //     'payment_account_id',
    //     'status',
    //     'remarks',
    // ];

    protected $guarded = [];

    public $orderable = [
        'id',
        'purchase_order.order_number',
        'payment_date',
        'payment_amount',
        'payment_method',
        'payment_reference',
        'payment_account.name',
        'status',
        'remarks',
    ];

    public $filterable = [
        'id',
        'purchase_order.order_number',
        'payment_date',
        'payment_amount',
        'payment_method',
        'payment_reference',
        'payment_account.name',
        'status',
        'remarks',
    ];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function purchaseBill()
    {
        return $this->belongsTo(PurchaseBill::class, 'purchase_order_id');
    }

    // public function getPaymentDateAttribute($value)
    // {
    //     return $value ? Carbon::parse($value)->format(config('project.date_format')) : null;
    // }

    // public function setPaymentDateAttribute($value)
    // {
    //     $this->attributes['payment_date'] = $value ? Carbon::createFromFormat(config('project.date_format'), $value)->format('Y-m-d') : null;
    // }

    // public function getPaymentMethodLabelAttribute($value)
    // {
    //     return static::PAYMENT_METHOD_SELECT[$this->payment_method] ?? null;
    // }

    public function paymentAccount()
    {
        return $this->belongsTo(Account::class);
    }

    public function getStatusLabelAttribute($value)
    {
        return static::STATUS_SELECT[$this->status] ?? null;
    }

    // public function getCreatedAtAttribute($value)
    // {
    //     return $value ? Carbon::createFromFormat('Y-m-d H:i:s', $value)->format(config('project.datetime_format')) : null;
    // }

    // public function getUpdatedAtAttribute($value)
    // {
    //     return $value ? Carbon::createFromFormat('Y-m-d H:i:s', $value)->format(config('project.datetime_format')) : null;
    // }

    // public function getDeletedAtAttribute($value)
    // {
    //     return $value ? Carbon::createFromFormat('Y-m-d H:i:s', $value)->format(config('project.datetime_format')) : null;
    // }

    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function getFileAttribute()
    {
        return $this->getMedia('purchase_payment_file')->map(function ($item) {
            $media        = $item->toArray();
            $media['url'] = $item->getUrl();

            return $media;
        });
    }
}
