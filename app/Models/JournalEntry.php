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

class JournalEntry extends Model implements HasMedia
{
    use HasFactory, HasAdvancedFilter, SoftDeletes, Tenantable, InteractsWithMedia, Auditable;

    protected $appends = [
        'file',
    ];

    public $table = 'journal_entries';

    public const STATUS_SELECT = [
        'draft' => 'Draft',
        'post'  => 'Post',
    ];

    protected $dates = [
        // 'date',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    // protected $fillable = [
    //     'code',
    //     'date',
    //     'description',
    //     'reference_number',
    //     'amount',
    //     'contact_id',
    //     'remark',
    //     'status',
    //     'transaction_id',
    //     'is_openbalance',
    //     'is_carry_monthly',
    //     'invoice_id',
    //     'receipt_id',
    //     'payment_id',
    //     'team_id',
    // ];

    protected $guarded = [];

    public $orderable = [
        'id',
        'code',
        'date',
        'description',
        'amount',
        'reference_number',
        'contact.company_name',
        'remark',
        'status',
        'is_openbalance',
        'invoice_id',
        'receipt_id',
        'payment_id',
        'team_id',
    ];

    public $filterable = [
        'id',
        'code',
        'date',
        'description',
        'amount',
        'reference_number',
        'contact.company_name',
        'remark',
        'status',
        'is_openbalance',
        'invoice_id',
        'payment_id',
        'team_id',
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

    public function contact()
    {
        return $this->belongsTo(Contact::class);
    }

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }

    public function getFileAttribute()
    {
        return $this->getMedia('journal_entry_files')->map(function ($item) {
            $media        = $item->toArray();
            $media['url'] = $item->getUrl();

            return $media;
        });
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

    public function journalEntryItems()
    {
        return $this->hasMany(JournalEntryItem::class);
    }

    public function team()
    {
        return $this->belongsTo(Team::class);
    }
}
