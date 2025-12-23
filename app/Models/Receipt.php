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

class Receipt extends Model implements HasMedia
{
    use HasFactory, HasAdvancedFilter, SoftDeletes, Tenantable, InteractsWithMedia, Auditable;

    public $table = 'receipts';

    protected $appends = [
        'file',
    ];

    protected $guarded = [];

    public $orderable = [
        'random_number',
        'receipt_number',
        'date',
        'subtotal',
        'total_amount',
        'description',
        'remarks',
    ];

    public $filterable = [
        'random_number',
        'receipt_number',
        'date',
        'subtotal',
        'total_amount',
        'description',
        'remarks',
    ];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public static function generateReceiptNumber($teamId, $number)
    {
        $company = Company::where('team_id', $teamId)->first();
        $prefix = $company ? $company->prefix_receipt : 'R';

        return $prefix . str_pad($number, 5, '0', STR_PAD_LEFT);
    }

    public function customer()
    {
        return $this->belongsTo(Contact::class);
    }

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

    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function receiptItems()
    {
        return $this->hasMany(ReceiptItem::class);
    }
}
