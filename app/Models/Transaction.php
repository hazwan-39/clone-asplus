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

class Transaction extends Model implements HasMedia
{
    use HasFactory, HasAdvancedFilter, SoftDeletes, Tenantable, InteractsWithMedia, Auditable;

    public $table = 'transactions';

    protected $appends = [
        'file',
    ];

    protected $dates = [
        // 'date',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public const TRANSACTION_TYPE_SELECT = [
        'income'  => 'Income',
        'expense' => 'Expense',
    ];

    protected $fillable = [
        'code',
        'date',
        'account_id',
        'contact_id',
        'description',
        'reference_number',
        'amount',
        'payment_account_id',
        'contact_id',
        'total_amount',
        'transaction_type',
    ];

    public $orderable = [
        'id',
        'code',
        'date',
        'account.name',
        'description',
        'reference_number',
        'amount',
        'payment_account.name',
        'contact.company_name',
        'total_amount',
        'transaction_type',
    ];

    public $filterable = [
        'id',
        'code',
        'date',
        'account.name',
        'description',
        'reference_number',
        'amount',
        'payment_account.name',
        'contact.company_name',
        'total_amount',
        'transaction_type',
    ];

    // protected function serializeDate(DateTimeInterface $date)
    // {
    //     return $date->format('Y-m-d H:i:s');
    // }

    // public function getDateAttribute($value)
    // {
    //     return $value ? Carbon::parse($value)->format(config('project.date_format')) : null;
    // }

    // public function setDateAttribute($value)
    // {
    //     $this->attributes['date'] = $value ? Carbon::createFromFormat(config('project.date_format'), $value)->format('Y-m-d') : null;
    // }

    public function account()
    {
        return $this->belongsTo(Account::class);
    }

    public function contact()
    {
        return $this->belongsTo(Contact::class);
    }

    public function paymentAccount()
    {
        return $this->belongsTo(Account::class);
    }

    public function getTransactionTypeLabelAttribute($value)
    {
        return static::TRANSACTION_TYPE_SELECT[$this->transaction_type] ?? null;
    }

    public function getFileAttribute()
    {
        return $this->getMedia('transaction_files')->map(function ($item) {
            $media        = $item->toArray();
            $media['url'] = $item->getUrl();

            return $media;
        });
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
}
