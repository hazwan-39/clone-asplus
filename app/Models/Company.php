<?php

namespace App\Models;

use App\Support\HasAdvancedFilter;
use App\Traits\Tenantable;
use Carbon\Carbon;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Company extends Model implements HasMedia
{
    use HasFactory, HasAdvancedFilter, SoftDeletes, Tenantable, InteractsWithMedia;

    public $table = 'companies';

    protected $appends = [
        'logo',
    ];

    protected $casts = [
        'is_billing'  => 'boolean',
        'is_shipping' => 'boolean',
    ];

    protected $dates = [
        'financial_year_end',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public $filterable = [
        'id',
        'code',
        'name',
        'registration_no',
        'email',
        'phone_no',
        'website',
        'address',
        'city',
        'state',
        'poscode',
        'country',
        'financial_year_end',
        'prefix_invoice',
        'prefix_quotation',
        'prefix_receipt',
        'prefix_purchase_order',
        'prefix_purchase_bill,'
    ];

    protected $guarded = [];

    public $orderable = [
        'id',
        'code',
        'name',
        'registration_no',
        'email',
        'phone_no',
        'website',
        'address',
        'city',
        'state',
        'poscode',
        'country',
        'is_billing',
        'is_shipping',
        'financial_year_end',
        'prefix_invoice',
        'prefix_quotation',
        'prefix_receipt',
        'prefix_purchase_order',
        'prefix_purchase_bill,'
    ];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function registerMediaConversions(Media $media = null): void
    {
        $thumbnailWidth  = 50;
        $thumbnailHeight = 50;

        $thumbnailPreviewWidth  = 120;
        $thumbnailPreviewHeight = 120;

        $this->addMediaConversion('thumbnail')
            ->width($thumbnailWidth)
            ->height($thumbnailHeight)
            ->fit('crop', $thumbnailWidth, $thumbnailHeight);
        $this->addMediaConversion('preview_thumbnail')
            ->width($thumbnailPreviewWidth)
            ->height($thumbnailPreviewHeight)
            ->fit('crop', $thumbnailPreviewWidth, $thumbnailPreviewHeight);
    }

    public function getLogoAttribute()
    {
        return $this->getMedia('company_logo')->map(function ($item) {
            $media                      = $item->toArray();
            $media['url']               = $item->getUrl();
            $media['thumbnail']         = $item->getUrl('thumbnail');
            $media['preview_thumbnail'] = $item->getUrl('preview_thumbnail');

            return $media;
        });
    }

    public function getFinancialYearEndAttribute($value)
    {
        return $value ? Carbon::parse($value)->format(config('project.date_format')) : null;
    }

    public function setFinancialYearEndAttribute($value)
    {
        $this->attributes['financial_year_end'] = $value ? Carbon::createFromFormat(config('project.date_format'), $value)->format('Y-m-d') : null;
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

    public function subscription()
    {
        return $this->belongsTo(Subscription::class, 'company_id');
    }

    public function activeSubscription()
    {
        return $this->hasOne(Subscription::class)
            ->latest()
            ->where('status', 'active');
    }

    public function latestSubscription()
    {
        return $this->hasOne(Subscription::class)
            ->latest();
    }
    
    public function lastSubscribed()
    {
        return $this->hasOne(Subscription::class)
            ->whereIn('status', ['active', 'inactive'])
            ->latest();
    }

    public function totalEmployees()
    {
        return $this->hasMany(User::class)
            ->count();
    }
}