<?php

namespace App\Http\Livewire\Userview\Purchase\PurchaseBill;


use Livewire\Component;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\JournalEntry;
use App\Models\JournalEntryItem;
use App\Models\Account;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\File;
use App\Jobs\GenerateJournalEntryForPurchasePayment;
use App\Jobs\GenerateJournalEntryForPurchaseBill;
use App\Models\PurchaseBill;
use App\Models\PurchasePayment;
use Illuminate\Support\Facades\Response;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Carbon\Carbon;
use Livewire\WithFileUploads;

class Show extends Component
{
    use WithFileUploads;

    public PurchaseBill $purchaseBill;

    public $payments;

    public $payment_date, $amount, $method, $account, $notes, $payment_id, $file, $hasFile = false, $hasPayment;

    public $showPaymentModal = false;

    public array $listsForFields = [];

    public function mount(PurchaseBill $purchaseBill)
    {
        $this->purchaseBill = $purchaseBill;
        $this->payments = PurchasePayment::where('purchase_order_id', $this->purchaseBill->id)->orderBy('payment_date')->get();
        $this->initListsForFields();
    }

    public function savePaymentRecord()
    {
        $this->validate([
            'payment_date' => [
                'required',
                'after_or_equal:'. Carbon::parse($this->purchaseBill->order_date)->format('Y-m-d'),
            ],
            // 'amount' => [
            //     'required',
            //     'numeric',
            //     'gt:0',
            //     // 'max:'.$this->countBalance(),
            // ],
            'amount' => [
                'required_without:payment_id', // Require amount only if payment_id is not provided
                'numeric',
                'gt:0',
                function ($attribute, $value, $fail) {
                    if (!isset($this->payment_id) && $value > $this->countBalance()) {
                        $fail($attribute.' is greater than available balance.');
                    }
                },
            ],
            'method' => [
                'required',
            ],
            'account' => [
                'required',
            ],
            'file' => [
                'nullable',
                'mimes:png,jpg,jpeg,pdf',
                'max:1024',
            ],
        ], [
            'payment_date.required' => 'The date is required.',
            'payment_date.after_or_equal' => 'The payment date must be a date after or equal to bills created date.',
            'amount.required' => 'The amount is required.',
            'amount.numeric' => 'The amount must be a number.',
            'amount.gt' => 'The amount must be greater than 0.',
            'amount.max' => 'The amount cannot exceed the maximum value RM '. $this->countBalance(),
            'method.required' => 'The method is required.',
            'account.required' => 'The account is required.',
            'file.mimes' => 'The file upload format must in png, jpg, jpeg or pdf only.',
        ]);

        $date = Carbon::parse($this->payment_date)
                    ->setTime(Carbon::now()->hour, Carbon::now()->minute, Carbon::now()->second);

        $paymentData = [
            'payment_date' => $date,
            'payment_amount' => $this->amount,
            'payment_method' => $this->method,
            'payment_reference' => $this->notes,
            'status' => 'paid', // Set a default value for the status, adjust as needed
            'purchase_order_id' => $this->purchaseBill->id,
            'payment_account_id' => $this->account,
            'team_id' => $this->purchaseBill->team_id,
        ];

        // Generate random number only when creating
        if (!$this->payment_id) {
            $paymentData['random_number'] = $this->generateRandomCode();
        }

        $payment = PurchasePayment::updateOrCreate(['id' => $this->payment_id], $paymentData);

        if ($this->file)
        {
            $payment->addMedia($this->file)->toMediaCollection('purchase_payment_file');
        }

        // Dispatch the job to generate account default
        GenerateJournalEntryForPurchasePayment::dispatch($payment->id, $this->account);

        // $this->purchaseBill->status = $status;
        // $this->purchaseBill->save();
        $this->checkingBalanceBill();

        $this->resetState();

        session()->flash('success', 'Purchase Payment Bill recorded!');
        return redirect()->route('user.purchases.purchase-bills.show', $this->purchaseBill);
    }

    public function generateRandomCode()
    {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $codeLength = 6; // Adjust the length as needed
        $codePrefix = 'PP-'; // Prefix for the code

        do {
            // Generate a random code
            $randomCode = $codePrefix;
            for ($i = 0; $i < $codeLength; $i++) {
                $randomCode .= $characters[rand(0, strlen($characters) - 1)];
            }

            // Check if the generated code already exists in the database
            $exists = PurchasePayment::where('random_number', $randomCode)->exists();
        } while ($exists);

        return $randomCode;
    }

    public function resetState()
    {
        $this->payment_id = null;
        $this->payment_date = Carbon::now()->format('Y-m-d');
        $this->amount = null;
        $this->method = null;
        $this->notes = null;
        $this->account = null;
        $this->hasFile = false;
        $this->hasPayment = null;
    }

    public function paymentModalEdit($payment_id)
    {
        $payment = PurchasePayment::find($payment_id);

        $this->payment_id = $payment_id;
        $this->payment_date = Carbon::parse($payment->payment_date)->format('Y-m-d');
        // $this->payment_date = $payment->payment_date;
        $this->amount = $payment->payment_amount;
        $this->method = $payment->payment_method;
        $this->notes = $payment->payment_reference;
        $this->account = $payment->payment_account_id;
        $this->hasFile = $payment->getMedia('purchase_payment_file')->count() > 0 ? true : false;
        $this->hasPayment = $payment;
        $this->showPaymentModal = true;
    }

    public function checkingBalanceBill()
    {
        if ($this->purchaseBill->status !== 'draft') {
            $payment_balance = PurchasePayment::where('purchase_order_id', $this->purchaseBill->id)->orderBy('payment_date')->count();
            $this->purchaseBill->status = 'partially';

            if ($payment_balance == 0)
            {
                $now = Carbon::now();
                $dueDate = Carbon::parse($this->purchaseBill->expected_delivery_date);

                $this->purchaseBill->status = 'new';
                if ($now->gt($dueDate)) {
                    $this->purchaseBill->status = 'overdue';
                }

                $this->purchaseBill->save();
            } else {
                $payment = PurchasePayment::where('purchase_order_id', $this->purchaseBill->id)->whereIn('status', ['paid','partially'])->sum('payment_amount');
                $total = $this->purchaseBill->total_amount - $payment;

                if (!$total > 0){
                    $this->purchaseBill->status = 'paid';
                }
            }

            $this->purchaseBill->save();
        }
    }

    public function paymentModalDelete($payment_id)
    {
        $payment = PurchasePayment::find($payment_id)->delete();

        $journalEntry = JournalEntry::where('purchase_payment_id', $payment_id)->delete();

        $this->checkingBalanceBill();

        session()->flash('success', 'Purchase Payment deleted!');
        return redirect()->route('user.purchases.purchase-bills.show', $this->purchaseBill);
    }

    public function approveInvoice()
    {
        $this->purchaseBill->status = 'new';
        $this->purchaseBill->save();

        // Dispatch the job to generate account default
        GenerateJournalEntryForPurchaseBill::dispatch($this->purchaseBill->id);

        session()->flash('success', 'Bill approved!');
        return redirect()->route('user.purchases.purchase-bills.show', $this->purchaseBill);
    }

    public function paymentModal($value)
    {
        $this->showPaymentModal = $value;

        if ($this->purchaseBill->total_amount - $this->payments->sum('payment_amount')) {
            $this->amount = $this->purchaseBill->total_amount - $this->payments->sum('payment_amount');
        }
    }

    public function countBalance()
    {
        $payment = PurchasePayment::where('purchase_order_id', $this->purchaseBill->id)->whereIn('status', ['paid','partially'])->sum('payment_amount');
        $total = $this->purchaseBill->total_amount - $payment;

        return $total;
    }

    public function showPdf()
    {
        $purchaseBill = $this->purchaseBill;

        $data = compact('purchaseBill');

        $pdf = PDF::loadView('userview.purchase.purchase-bill.pdf', $data);

        $filename = 'Bills ' .
                $this->purchaseBill->order_number .
                '.pdf';

        // Set headers for PDF response
        $headers = [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $filename . '"',
        ];

        // Output the PDF directly to the browser
        return Response::stream(
            function () use ($pdf) {
                echo $pdf->output();
            },
            200,
            $headers
        );
    }

    public function sendEmail()
    {
        session()->flash('success', 'Invoice have been send email!');
        return redirect()->route('user.sales.purchaseBills.show', $this->purchaseBill);
    }

    protected function initListsForFields(): void
    {
        $this->listsForFields['payment_account'] = Account::where('type_id', 1)->pluck('name', 'id')->toArray();
    }

    public function render()
    {
        $this->checkingBalanceBill();
        $this->countBalance();
        return view('livewire.userview.purchase.purchase-bill.show');
    }
}
