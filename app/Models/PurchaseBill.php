<?php

namespace App\Models;

use App\Support\HasAdvancedFilter;
use App\Traits\Tenantable;
use Carbon\Carbon;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PurchaseBill extends Model
{
    use HasFactory, HasAdvancedFilter, SoftDeletes, Tenantable;

    public $table = 'purchase_bills';

    protected $guarded = [];

    public $orderable = [
        'id',
        'code',
        'supplier.company_name',
        'order_number',
        'order_date',
        'expected_delivery_date',
        'total_amount',
        'status',
        'title',
        'notes',
        'terms',
    ];

    public $filterable = [
        'id',
        'code',
        'supplier.company_name',
        'order_number',
        'order_date',
        'expected_delivery_date',
        'total_amount',
        'status',
        'title',
        'notes',
        'terms',
    ];

    public static function generatePurchaseBillNumber($teamId, $number)
    {
        $company = Company::where('team_id', $teamId)->first();
        $prefix = $company ? $company->prefix_purchase_bill : 'B';

        return $prefix . str_pad($number, 5, '0', STR_PAD_LEFT);
    }

    public function supplier()
    {
        return $this->belongsTo(Contact::class);
    }

    public function journal()
    {
        return $this->belongsTo(JournalEntry::class);
    }

    public function payments()
    {
        return $this->hasMany(PurchasePayment::class, 'purchase_order_id');
    }

    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function purchaseBillItems()
    {
        return $this->hasMany(PurchaseBillItem::class);
    }
}
