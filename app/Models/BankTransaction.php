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

class BankTransaction extends Model
{
    use HasFactory, HasAdvancedFilter, SoftDeletes, Tenantable, Auditable;

    public $table = 'bank_transactions';

    protected $dates = [
        'transaction_date',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public const TRANSACTION_TYPE_SELECT = [
        'Deposit'    => 'Deposit',
        'Withdrawal' => 'Withdrawal',
        'Transfer'   => 'Transfer',
    ];

    protected $fillable = [
        'bank_account_id',
        'transaction_date',
        'description',
        'amount',
        'transaction_type',
        'related_journal_entry_id',
    ];

    public $orderable = [
        'id',
        'bank_account.bank_name',
        'transaction_date',
        'description',
        'amount',
        'transaction_type',
        'related_journal_entry.reference_number',
    ];

    public $filterable = [
        'id',
        'bank_account.bank_name',
        'transaction_date',
        'description',
        'amount',
        'transaction_type',
        'related_journal_entry.reference_number',
    ];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function bankAccount()
    {
        return $this->belongsTo(BankAccount::class);
    }

    public function getTransactionDateAttribute($value)
    {
        return $value ? Carbon::parse($value)->format(config('project.date_format')) : null;
    }

    public function setTransactionDateAttribute($value)
    {
        $this->attributes['transaction_date'] = $value ? Carbon::createFromFormat(config('project.date_format'), $value)->format('Y-m-d') : null;
    }

    public function getTransactionTypeLabelAttribute($value)
    {
        return static::TRANSACTION_TYPE_SELECT[$this->transaction_type] ?? null;
    }

    public function relatedJournalEntry()
    {
        return $this->belongsTo(JournalEntry::class);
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
