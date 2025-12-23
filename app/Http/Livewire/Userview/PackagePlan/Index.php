<?php

namespace App\Http\Livewire\Userview\PackagePlan;

use App\Models\Package;
use App\Models\Subscription;
use App\Models\DiscountCode;
use App\Support\BillPlz;
use Carbon\Carbon;
use Hashids\Hashids;
use Livewire\Component;
use App\Models\Module;

class Index extends Component
{
    public $type = 'monthly';

    public $package_user;

    public $selectedPackageId;

    public $discountCode = '';

    public $appliedDiscount;

    public $subtotal = 0.00;

    public $discountAmount = 0.00;

    public $total = 0.00;

    public array $listsForFields = [];

    public function mount()
    {
        if(auth()->user()->company->activeSubscription && auth()->user()->company->activeSubscription->package_type) {
             $this->package_user = auth()->user()->company->activeSubscription;
             $this->type = auth()->user()->company->activeSubscription->package_type;
        } else {
            $this->package_user = auth()->user()->company->latestSubscription;
            $this->type = auth()->user()->company->latestSubscription->package_type;
        }

        if($this->type == 'free')
        {
            $this->type = 'monthly';
        }
        $this->selectedPackageId = $this->package_user?->package_id;
        $this->initListsForFields();
        $this->recalculateTotals();
    }

    public function setType($type)
    {
        $this->type = $type;
        $this->recalculateTotals();
    }

    public function selectPackage($packageId)
    {
        $this->selectedPackageId = $packageId;
        $this->resetErrorBag('discountCode');
        $this->recalculateTotals();
    }

    public function packagePrice($package_id, $package_type)
    {
        $package = Package::find($package_id);

        if (! $package) {
            return 0;
        }

        if ($package_type == 'monthly') {
            $price = $package->price;
            if ($package->price_discount > 0) {
                $price = $package->price_discount;
            }
        } else {
            $price = $package->annual_price;
            if ($package->annual_price_discount > 0) {
                $price = $package->annual_price_discount;
            }
        }

        return $price;
    }

    public function applyDiscountCode()
    {
        $this->validate([
            'discountCode' => ['required', 'string'],
        ]);

        $code = DiscountCode::where('code', strtoupper(trim($this->discountCode)))->first();

        if (! $code) {
            $this->appliedDiscount = null;
            $this->addError('discountCode', 'Invalid discount code.');
            $this->recalculateTotals();

            return;
        }

        $message = $code->validationMessage();

        if ($message) {
            $this->appliedDiscount = null;
            $this->addError('discountCode', $message);
            $this->recalculateTotals();

            return;
        }

        $this->appliedDiscount = [
            'id' => $code->id,
            'code' => $code->code,
            'type' => $code->discount_type,
            'value' => $code->amount,
        ];

        $this->resetErrorBag('discountCode');
        $this->recalculateTotals();
    }

    public function removeDiscountCode()
    {
        $this->appliedDiscount = null;
        $this->discountCode = '';
        $this->recalculateTotals();
    }

    public function buyPlan()
    {
        $this->validate([
            'selectedPackageId' => ['required', 'integer', 'exists:packages,id'],
        ]);

        $package = Package::find($this->selectedPackageId);
        $package_type = $this->type;

        if ($package_type == 'monthly') {
            $price = $package->price;
            if ($package->price_discount > 0) {
                $price = $package->price_discount;
            }

            $start_date = Carbon::now()->startOfDay();
            $end_date = $start_date->copy()->addMonth()->startOfDay();
        } else {
            $price = $package->annual_price;
            if ($package->annual_price_discount > 0) {
                $price = $package->annual_price_discount;
            }

            $start_date = Carbon::now()->startOfDay();
            $end_date = $start_date->copy()->addYear()->startOfDay();
        }

        $discountAmount = $this->calculateDiscountAmount($price);
        $finalPrice = max($price - $discountAmount, 0);

        $subscription = Subscription::create([
            'start_date' => $start_date,
            'end_date' => $end_date,
            'user_id' => auth()->user()->id,
            'package_id' => $package->id,
            'price' => $finalPrice,
            'discount_amount' => $discountAmount,
            'company_id' => auth()->user()->company_id,
            'status_payment' => 'pending',
            'status' => 'pending',
            'package_type' => $package_type,
            'discount_code_id' => $this->appliedDiscount['id'] ?? null,
        ]);

        if ($this->appliedDiscount && ($discountCode = DiscountCode::find($this->appliedDiscount['id']))) {
            $discountCode->increment('used_count');
        }

        $subscription->order_ref = $this->getHashidNo($subscription->id);
        $subscription->save();

        // Billplz adapter
        $billplz_test = new BillPlz();
        if ($billplz_test->testConnection()) {
            $billplz = new BillPlz();
            $response = $billplz->createBill($subscription);
            $subscription->billing_id = $response->id;
            $subscription->gateway_charge = config('services.billplz.gateway_charge');
            $subscription->save();

            return redirect($response->url);
        }
    }

    public function getHashidNo($order_id)
    {
        $hashids = new Hashids('Akaunsimple', 8, '123456789abcdefghijklmnopqrstuvwxyz');
        $ids = round(microtime(true) * 1000);
        $reference_no = $hashids->encode((int)$ids);

        $checking = Subscription::where('order_ref', $reference_no)->first();

        if ($checking) {
            return $this->getHashidNo($order_id);
        }

        return $reference_no;
    }

    public function render()
    {
        $packages = Package::where('status', 'active')->orderByRaw('ISNULL(sort), sort')->get();

        return view('livewire.userview.package-plan.index', compact('packages'));
    }

    protected function initListsForFields(): void
    {
        $this->listsForFields['modules'] = Module::pluck('module_name', 'id')->toArray();
    }

    protected function recalculateTotals(): void
    {
        if (! $this->selectedPackageId) {
            $this->subtotal = 0;
            $this->discountAmount = 0;
            $this->total = 0;

            return;
        }

        $this->subtotal = $this->packagePrice($this->selectedPackageId, $this->type);
        $this->discountAmount = $this->calculateDiscountAmount($this->subtotal);
        $this->total = max($this->subtotal - $this->discountAmount, 0);
    }

    protected function calculateDiscountAmount(float $amount): float
    {
        if (! $this->appliedDiscount) {
            return 0;
        }

        if (isset($this->appliedDiscount['id'])) {
            $discountModel = DiscountCode::find($this->appliedDiscount['id']);

            if (! $discountModel || $discountModel->validationMessage()) {
                $this->appliedDiscount = null;
                $this->addError('discountCode', 'This discount code is no longer valid.');

                return 0;
            }

            return $discountModel->calculateDiscount($amount);
        }

        if ($this->appliedDiscount['type'] === DiscountCode::TYPE_PERCENT) {
            return round($amount * ($this->appliedDiscount['value'] / 100), 2);
        }

        return min(round($this->appliedDiscount['value'], 2), $amount);
    }
}
