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

class AccountTransfer extends Model
{
    use HasFactory, HasAdvancedFilter, SoftDeletes, Tenantable, Auditable;

    public $table = 'account_transfers';

    protected $dates = [
        'transfer_date',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public const STATUS_SELECT = [
        'Pending'   => 'Pending',
        'Completed' => 'Completed',
        'Failed'    => 'Failed',
        'Reversed'  => 'Reversed',
    ];

    protected $fillable = [
        'code',
        'from_account_id',
        'to_account_id',
        'transfer_date',
        'amount',
        'description',
        'status',
        'related_journal_entry_id',
    ];

    public $orderable = [
        'id',
        'code',
        'from_account.name',
        'to_account.name',
        'transfer_date',
        'amount',
        'description',
        'status',
        'related_journal_entry.reference_number',
    ];

    public $filterable = [
        'id',
        'code',
        'from_account.name',
        'to_account.name',
        'transfer_date',
        'amount',
        'description',
        'status',
        'related_journal_entry.reference_number',
    ];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function fromAccount()
    {
        return $this->belongsTo(Account::class);
    }

    public function toAccount()
    {
        return $this->belongsTo(Account::class);
    }

    public function getTransferDateAttribute($value)
    {
        return $value ? Carbon::parse($value)->format(config('project.date_format')) : null;
    }

    public function setTransferDateAttribute($value)
    {
        $this->attributes['transfer_date'] = $value ? Carbon::createFromFormat(config('project.date_format'), $value)->format('Y-m-d') : null;
    }

    public function getStatusLabelAttribute($value)
    {
        return static::STATUS_SELECT[$this->status] ?? null;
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
