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

class Quotation extends Model implements HasMedia
{
    use HasFactory, HasAdvancedFilter, SoftDeletes, Tenantable, InteractsWithMedia, Auditable;

    public $table = 'quotations';

    protected $appends = [
        'file',
    ];

    protected $dates = [
        'issue_date',
        'expiry_date',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public const STATUS_SELECT = [
        'Pending'  => 'Pending',
        'Accepted' => 'Accepted',
        'Declined' => 'Declined',
    ];

    protected $fillable = [
        'code',
        'quotation_number',
        'customer_id',
        'issue_date',
        'expiry_date',
        'payment_term_id',
        'status',
        'total_amount',
        'description',
        'remark',
        'random_number',
    ];

    public $orderable = [
        'id',
        'code',
        'quotation_number',
        'customer.company_name',
        'issue_date',
        'expiry_date',
        'payment_term.name',
        'status',
        'total_amount',
        'description',
        'remark',
    ];

    public $filterable = [
        'id',
        'code',
        'quotation_number',
        'customer.company_name',
        'issue_date',
        'expiry_date',
        'payment_term.name',
        'status',
        'total_amount',
        'description',
        'remark',
    ];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function customer()
    {
        return $this->belongsTo(Contact::class);
    }

    // public function getIssueDateAttribute($value)
    // {
    //     return $value ? Carbon::parse($value)->format(config('project.date_format')) : null;
    // }

    // public function setIssueDateAttribute($value)
    // {
    //     $this->attributes['issue_date'] = $value ? Carbon::createFromFormat(config('project.date_format'), $value)->format('Y-m-d') : null;
    // }

    // public function getExpiryDateAttribute($value)
    // {
    //     return $value ? Carbon::parse($value)->format(config('project.date_format')) : null;
    // }

    // public function setExpiryDateAttribute($value)
    // {
    //     $this->attributes['expiry_date'] = $value ? Carbon::createFromFormat(config('project.date_format'), $value)->format('Y-m-d') : null;
    // }

    public static function generateQuotationNumber($teamId, $number)
    {
        $company = Company::where('team_id', $teamId)->first();
        $prefix = $company ? $company->prefix_quotation : 'Q';

        return $prefix . str_pad($number, 5, '0', STR_PAD_LEFT);
    }

    public function paymentTerm()
    {
        return $this->belongsTo(PaymentTerm::class);
    }

    public function getStatusLabelAttribute($value)
    {
        return static::STATUS_SELECT[$this->status] ?? null;
    }

    public function getFileAttribute()
    {
        return $this->getMedia('quotation_file')->map(function ($item) {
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

    public function quotationItems()
    {
        return $this->hasMany(QuotationItem::class);
    }
}
