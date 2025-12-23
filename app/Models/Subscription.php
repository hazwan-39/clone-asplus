<?php

namespace App\Models;

use App\Support\HasAdvancedFilter;
use Carbon\Carbon;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Subscription extends Model
{
    use HasFactory, HasAdvancedFilter, SoftDeletes;

    public $table = 'subscriptions';

    // protected $fillable = [
    //     'user_id',
    //     'package_id',
    //     'start_date',
    //     'end_date',
    //     'status',
    // ];

    protected $guarded = [];
    
    protected $dates = [
        'start_date',
        'end_date',
        'created_at',
        'updated_at',
        'deleted_at',
        'payment_paid_at',
    ];

    // public const STATUS_SELECT = [
    //     'active'   => 'active',
    //     'expired'  => 'expired',
    //     'canceled' => 'canceled',
    // ];

    public $orderable = [
        'id',
        'user.name',
        'package.name',
        'start_date',
        'end_date',
        'status',
    ];

    public $filterable = [
        'id',
        'user.name',
        'package.name',
        'start_date',
        'end_date',
        'status',
    ];

    // protected function serializeDate(DateTimeInterface $date)
    // {
    //     return $date->format('Y-m-d H:i:s');
    // }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function package()
    {
        return $this->belongsTo(Package::class);
    }

    public function discountCode()
    {
        return $this->belongsTo(DiscountCode::class);
    }

    // public function getStartDateAttribute($value)
    // {
    //     return $value ? Carbon::parse($value)->format(config('project.date_format')) : null;
    // }

    // public function setStartDateAttribute($value)
    // {
    //     $this->attributes['start_date'] = $value ? Carbon::createFromFormat(config('project.date_format'), $value)->format('Y-m-d') : null;
    // }

    // public function getEndDateAttribute($value)
    // {
    //     return $value ? Carbon::parse($value)->format(config('project.date_format')) : null;
    // }

    // public function setEndDateAttribute($value)
    // {
    //     $this->attributes['end_date'] = $value ? Carbon::createFromFormat(config('project.date_format'), $value)->format('Y-m-d') : null;
    // }

    // public function getStatusLabelAttribute($value)
    // {
    //     return static::STATUS_SELECT[$this->status] ?? null;
    // }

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
}
