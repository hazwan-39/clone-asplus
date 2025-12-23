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

class Invoice extends Model implements HasMedia
{
    use HasFactory, HasAdvancedFilter, SoftDeletes, Tenantable, InteractsWithMedia, Auditable;

    public $table = 'invoices';

    protected $appends = [
        'file',
    ];

    protected $dates = [
        'issue_date',
        'due_date',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public const STATUS_SELECT = [
        'Draft'    => 'Draft',
        'Issued'   => 'Issued',
        'Paid'     => 'Paid',
        'Overdue'  => 'Overdue',
        'Canceled' => 'Canceled',
    ];

    protected $fillable = [
        'invoice_number',
        'issue_date',
        'customer_id',
        'due_date',
        'payment_term_id',
        'subtotal',
        'total_amount',
        'remarks',
        'description',
        'status',
        'journal_id',
        'random_number',
    ];

    public $orderable = [
        'id',
        'invoice_number',
        'issue_date',
        'customer.company_name',
        'due_date',
        'payment_term.name',
        'subtotal',
        'total_amount',
        'remarks',
        'description',
        'status',
        'journal_id',
        'random_number',
    ];

    public $filterable = [
        'id',
        'invoice_number',
        'issue_date',
        'customer.company_name',
        'due_date',
        'payment_term.name',
        'subtotal',
        'total_amount',
        'remarks',
        'description',
        'status',
        'journal_id',
        'random_number',
    ];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public static function generateInvoiceNumber($teamId, $number)
    {
        $company = Company::where('team_id', $teamId)->first();
        $prefix = $company ? $company->prefix_invoice : 'INV';

        return $prefix . str_pad($number, 5, '0', STR_PAD_LEFT);
    }

    // public function getIssueDateAttribute($value)
    // {
    //     return $value ? Carbon::parse($value)->format(config('project.date_format')) : null;
    // }

    // public function setIssueDateAttribute($value)
    // {
    //     $this->attributes['issue_date'] = $value ? Carbon::createFromFormat(config('project.date_format'), $value)->format('Y-m-d') : null;
    // }

    public function customer()
    {
        return $this->belongsTo(Contact::class);
    }

    // public function getDueDateAttribute($value)
    // {
    //     return $value ? Carbon::parse($value)->format(config('project.date_format')) : null;
    // }

    // public function setDueDateAttribute($value)
    // {
    //     $this->attributes['due_date'] = $value ? Carbon::createFromFormat(config('project.date_format'), $value)->format('Y-m-d') : null;
    // }

    public function journal()
    {
        return $this->belongsTo(JournalEntry::class);
    }

    public function paymentTerm()
    {
        return $this->belongsTo(PaymentTerm::class);
    }

    public function getFileAttribute()
    {
        return $this->getMedia('invoice_file')->map(function ($item) {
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

    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function invoiceItems()
    {
        return $this->hasMany(InvoiceItem::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
