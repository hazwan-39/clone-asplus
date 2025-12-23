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

class Account extends Model
{
    use HasFactory, HasAdvancedFilter, SoftDeletes, Tenantable, Auditable;

    public $table = 'accounts';

    protected $casts = [
        'is_default' => 'boolean',
    ];

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public const IS_ACTIVE_SELECT = [
        'active'   => 'Active',
        'inactive' => 'Inactive',
    ];

    public $filterable = [
        'id',
        'code',
        'account_type.name',
        'type.name',
        'bank_account.name',
        'parent_account.name',
        'name',
        'description',
        'balance',
        'is_active',
    ];

    protected $guarded = [];

    public $orderable = [
        'id',
        'code',
        'account_type.name',
        'type.name',
        'bank_account.name',
        'parent_account.name',
        'name',
        'admin_name',
        'description',
        'balance',
        'is_default',
        'is_active',
    ];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function accountType()
    {
        return $this->belongsTo(AccountType::class);
    }

    public function type()
    {
        return $this->belongsTo(AccountCategory::class);
    }

    public function bankAccount()
    {
        return $this->belongsTo(BankAccount::class);
    }

    public function parentAccount()
    {
        return $this->belongsTo(self::class, 'parent_account_id');
    }

    public function isParentAccountExist()
    {
        return $this->parentAccount()->exists();
    }

    public function isParentAccount()
    {
        return $this->subaccounts()->count() > 0;
    }

    public static function getParentAccountIds()
    {
        return self::has('subaccounts')->pluck('id')->toArray();
    }

    public function subaccounts()
    {
        return $this->hasMany(Account::class, 'parent_account_id', 'id');
    }

    public function journalItems()
    {
        return $this->hasMany(JournalEntryItem::class)->join('journal_entries', 'journal_entry_items.journal_entry_id', '=', 'journal_entries.id')
        ->orderBy('journal_entries.date');
    }

    public function totalJournalItemsDebit($year, $month)
    {
        $startMonth = Carbon::createFromFormat('F', $this->team->owner->company->financial_start);
        $startMonthNumber = $startMonth->month;

        $endMonth = Carbon::createFromFormat('F', $this->team->owner->company->financial_end);
        $endMonthNumber = $endMonth->month;

        $dateFrom = Carbon::create($year, $startMonthNumber, 1)->subYear()->startOfDay();
        $dateTo = Carbon::create($year, $endMonthNumber, 1)->endOfMonth()->endOfDay();

        if ($startMonthNumber == 1) {
            if ($year == Carbon::now()->format('Y')){
                $dateFrom = Carbon::now()->startOfYear()->format('Y-m-d');
                $dateTo = Carbon::now()->endOfYear()->format('Y-m-d');
            } else {

                if ($month == 'all') {
                    // Set the year and month if a specific month is provided
                    $dateFrom = Carbon::now()->setYear($year)->startOfYear()->format('Y-m-d');
                    $dateTo = Carbon::now()->setYear($year)->endOfYear()->format('Y-m-d');
                } else {
                    // Set the start of the year if 'all' is provided
                    $dateFrom = Carbon::now()->setYear($year)->setMonth($month + 1)->startOfMonth()->format('Y-m-d');
                    $dateTo = Carbon::now()->setYear($year)->setMonth($month + 1)->endOfMonth()->format('Y-m-d');
                }
            }
        }

        return $this->hasMany(JournalEntryItem::class)
            ->join('journal_entries', 'journal_entry_items.journal_entry_id', '=', 'journal_entries.id')
            ->whereBetween('journal_entries.date', [$dateFrom, $dateTo])
            ->orWhere(function ($query) {
                // Include all rows when is_openbalance is 0, regardless of the status
                $query->where('journal_entry_items.is_openbalance', 0);
            })
            ->orWhere(function ($query) {
                // Include all rows when is_openbalance is 0, regardless of the status
                $query->where('journal_entry_items.is_openbalance', 1)
                ->where('journal_entries.status', 'complete');
            })
            ->sum('journal_entry_items.debit_amount');
    }

    public function totalJournalItemsCredit($year, $month)
    {
        $startMonth = Carbon::createFromFormat('F', $this->team->owner->company->financial_start);
        $startMonthNumber = $startMonth->month;

        $endMonth = Carbon::createFromFormat('F', $this->team->owner->company->financial_end);
        $endMonthNumber = $endMonth->month;

        $dateFrom = Carbon::create($year, $startMonthNumber, 1)->subYear()->startOfDay();
        $dateTo = Carbon::create($year, $endMonthNumber, 1)->endOfMonth()->endOfDay();

        if ($startMonthNumber == 1) {
            if ($year == Carbon::now()->format('Y')){
                $dateFrom = Carbon::now()->startOfYear()->format('Y-m-d');
                $dateTo = Carbon::now()->endOfYear()->format('Y-m-d');
            } else {

                if ($month == 'all') {
                    // Set the year and month if a specific month is provided
                    $dateFrom = Carbon::now()->setYear($year)->startOfYear()->format('Y-m-d');
                    $dateTo = Carbon::now()->setYear($year)->endOfYear()->format('Y-m-d');
                } else {
                    // Set the start of the year if 'all' is provided
                    $dateFrom = Carbon::now()->setYear($year)->setMonth($month + 1)->startOfMonth()->format('Y-m-d');
                    $dateTo = Carbon::now()->setYear($year)->setMonth($month + 1)->endOfMonth()->format('Y-m-d');
                }
            }
        }

        return $this->hasMany(JournalEntryItem::class)
            ->join('journal_entries', 'journal_entry_items.journal_entry_id', '=', 'journal_entries.id')
            ->whereBetween('journal_entries.date', [$dateFrom, $dateTo])
            ->orWhere(function ($query) {
                // Include all rows when is_openbalance is 0, regardless of the status
                $query->where('journal_entry_items.is_openbalance', 0);
            })
            ->orWhere(function ($query) {
                // Include all rows when is_openbalance is 0, regardless of the status
                $query->where('journal_entry_items.is_openbalance', 1)
                ->where('journal_entries.status', 'complete');
            })
            ->sum('journal_entry_items.credit_amount');
    }

    public function getIsActiveLabelAttribute($value)
    {
        return static::IS_ACTIVE_SELECT[$this->is_active] ?? null;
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
