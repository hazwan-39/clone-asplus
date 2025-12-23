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

class JournalEntryItem extends Model
{
    use HasFactory, HasAdvancedFilter, SoftDeletes, Tenantable, Auditable;

    public $table = 'journal_entry_items';

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    // protected $fillable = [
    //     'journal_entry_id',
    //     'account_id',
    //     'contact_id',
    //     'description',
    //     'debit_amount',
    //     'credit_amount',
    //     'transaction_id',
    //     'team_id',
    //     'is_openbalance',
    //     'is_carry_monthly',
    //     'invoice_id',
    //     'receipt_id',
    //     'payment_id',
    // ];

    protected $guarded = [];

    public $orderable = [
        'id',
        'journal_entry.reference_number',
        'account.name',
        'description',
        'debit_amount',
        'credit_amount',
        'is_openbalance',
        'invoice_id',
        'receipt_id',
        'payment_id',
    ];

    public $filterable = [
        'id',
        'journal_entry.reference_number',
        'account.name',
        'description',
        'debit_amount',
        'credit_amount',
        'is_openbalance',
        'invoice_id',
        'payment_id',
    ];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function journalEntry()
    {
        return $this->belongsTo(JournalEntry::class);
    }

    public function account()
    {
        return $this->belongsTo(Account::class);
    }

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }

    public function contact()
    {
        return $this->belongsTo(Contact::class);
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
