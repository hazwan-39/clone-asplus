<?php

namespace App\Http\Livewire\Userview\Invoice;

use Livewire\Component;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\JournalEntry;
use App\Models\JournalEntryItem;
use App\Models\Account;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\File;
use App\Jobs\GenerateJournalEntryForPayment;
use App\Jobs\GenerateJournalEntryForInvoice;
use Illuminate\Support\Facades\Response;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Carbon\Carbon;
use Livewire\WithFileUploads;

class Show extends Component
{
    use WithFileUploads;

    public Invoice $invoice;

    public $payments;

    public $payment_date, $amount, $method, $account, $notes, $payment_id, $file, $hasFile = false, $hasPayment, $issue_date, $current_date;

    public $showPaymentModal = false;

    public array $listsForFields = [];

    public function mount(Invoice $invoice)
    {
        // dd(Carbon::createFromDate(2023, 1, 1));
        $this->invoice = $invoice;
        $this->payments = Payment::where('invoice_id', $this->invoice->id)->orderBy('payment_date')->get();
        $this->issue_date = Carbon::parse($this->invoice->issue_date)->format('Y-m-d');
        $this->current_date = Carbon::now()->format('Y-m-d');
        $this->initListsForFields();
    }

    public function updatedPaymentDate()
    {
        $this->validateOnly('payment_date', [
            'payment_date' => [
                'required',
                'date',
                'after_or_equal:' . $this->issue_date,
                'before_or_equal:' . $this->current_date,
            ],
        ], [
            'payment_date.required' => 'The date is required.',
            'payment_date.after_or_equal' => 'The payment date must be a date after or equal to invoice date.',
            'payment_date.before_or_equal' => 'The payment date cannot be after current date.',
        ]);
    }

    public function savePaymentRecord()
    {
        // dd($this->payment_date);
        // dd($this->invoice->issue_date);

        $this->validate([
            'payment_date' => [
                'required',
                'date',
                'after_or_equal:' . $this->issue_date,
                'before_or_equal:' . $this->current_date,
            ],
            'amount' => [
                'required_without:payment_id', // Require amount only if payment_id is not provided
                'numeric',
                'gt:0',
                function ($attribute, $value, $fail) {
                    if (!isset($this->payment_id) && $value > $this->countBalance()) {
                        $fail($attribute . ' is greater than available balance.');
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
            'payment_date.after_or_equal' => 'The payment date must be a date after or equal to invoice date.',
            'payment_date.before_or_equal' => 'The payment date cannot be after current date.',
            'amount.required' => 'The amount is required.',
            'amount.numeric' => 'The amount must be a number.',
            'amount.gt' => 'The amount must be greater than 0.',
            'amount.max' => 'The amount cannot exceed the maximum value RM ' . $this->countBalance(),
            'method.required' => 'The method is required.',
            'account.required' => 'The account is required.',
            'file.mimes' => 'The file upload format must in png, jpg, jpeg or pdf only.',
        ]);

        if ($this->payments) {
            if ($this->amount >= ($this->invoice->total_amount - $this->payments->sum('payment_amount'))) {
                $status = 'paid';
            } else {
                $status = 'partially';
            }
        } else {
            if ($this->amount >= $this->invoice->total_amount) {
                $status = 'paid';
            } else {
                $status = 'partially';
            }
        }

        $date = Carbon::parse($this->payment_date)
            ->setTime(Carbon::now()->hour, Carbon::now()->minute, Carbon::now()->second);

        $paymentData = [
            'payment_date' => $date,
            'payment_amount' => $this->amount,
            'payment_method' => $this->method,
            'payment_reference' => $this->notes,
            'status' => $status, // Set a default value for the status, adjust as needed
            'invoice_id' => $this->invoice->id,
            'account_id' => $this->account,
            'team_id' => $this->invoice->team_id,
        ];

        // Generate random number only when creating
        if (!$this->payment_id) {
            $paymentData['random_number'] = $this->generateRandomCode();
        }

        $payment = Payment::updateOrCreate(['id' => $this->payment_id], $paymentData);

        if ($this->file) {
            $payment->addMedia($this->file)->toMediaCollection('payment_file');
        }

        // Dispatch the job to generate account default
        GenerateJournalEntryForPayment::dispatch($payment->id, $this->account);

        // $this->invoice->status = $status;
        // $this->invoice->save();
        $this->checkingBalanceInvoice();

        $this->resetState();

        session()->flash('success', 'Payment recorded!');
        return redirect()->route('user.sales.invoices.show', $this->invoice);
    }

    public function generateRandomCode()
    {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $codeLength = 6; // Adjust the length as needed
        $codePrefix = 'P-'; // Prefix for the code

        do {
            // Generate a random code
            $randomCode = $codePrefix;
            for ($i = 0; $i < $codeLength; $i++) {
                $randomCode .= $characters[rand(0, strlen($characters) - 1)];
            }

            // Check if the generated code already exists in the database
            $exists = Payment::where('random_number', $randomCode)->exists();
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
        $payment = Payment::find($payment_id);

        $this->payment_id = $payment_id;
        $this->payment_date = Carbon::parse($payment->payment_date)->format('Y-m-d');
        // $this->payment_date = $payment->payment_date;
        $this->amount = $payment->payment_amount;
        $this->method = $payment->payment_method;
        $this->notes = $payment->payment_reference;
        $this->account = $payment->account_id;
        $this->hasFile = $payment->getMedia('payment_file')->count() > 0 ? true : false;
        $this->hasPayment = $payment;
        $this->showPaymentModal = true;
    }

    public function checkingBalanceInvoice()
    {
        if ($this->invoice->status !== 'draft') {
            $payment_balance = Payment::where('invoice_id', $this->invoice->id)->orderBy('payment_date')->count();
            $this->invoice->status = 'partially';

            if ($payment_balance == 0) {
                $now = Carbon::now();
                $dueDate = Carbon::parse($this->invoice->due_date);

                $this->invoice->status = 'new';
                if ($now->gt($dueDate)) {
                    $this->invoice->status = 'overdue';
                }

                $this->invoice->save();
            } else {
                $payment = Payment::where('invoice_id', $this->invoice->id)->whereIn('status', ['paid', 'partially'])->sum('payment_amount');
                $total = $this->invoice->total_amount - $payment;

                if (!$total > 0) {
                    $this->invoice->status = 'paid';
                }
            }

            $this->invoice->save();
        }
    }

    public function paymentModalDelete($payment_id)
    {
        $payment = Payment::find($payment_id)->delete();

        $journalEntry = JournalEntry::where('payment_id', $payment_id)->delete();

        session()->flash('success', 'Payment deleted!');
        return redirect()->route('user.sales.invoices.show', $this->invoice);
    }

    public function approveInvoice()
    {
        $this->invoice->status = 'new';
        $this->invoice->save();

        // Dispatch the job to generate account default
        GenerateJournalEntryForInvoice::dispatch($this->invoice->id);

        session()->flash('success', 'Invoice approved!');
        return redirect()->route('user.sales.invoices.show', $this->invoice);
    }

    public function paymentModal($value)
    {
        $this->showPaymentModal = $value;

        if ($this->invoice->total_amount - $this->payments->sum('payment_amount')) {
            $this->amount = $this->invoice->total_amount - $this->payments->sum('payment_amount');
        }
    }

    public function countBalance()
    {
        $payment = Payment::where('invoice_id', $this->invoice->id)->whereIn('status', ['paid', 'partially'])->sum('payment_amount');
        $total = $this->invoice->total_amount - $payment;

        return $total;
    }

    public function showPdf()
    {
        $invoice = $this->invoice;

        $data = compact('invoice');

        $pdf = PDF::loadView('userview.invoice.pdf', $data);

        $filename = 'Invoice ' .
            $this->invoice->invoice_number .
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
        return redirect()->route('user.sales.invoices.show', $this->invoice);
    }

    protected function initListsForFields(): void
    {
        $this->listsForFields['payment_account'] = Account::where('type_id', 1)->pluck('name', 'id')->toArray();
    }

    public function render()
    {
        $this->checkingBalanceInvoice();
        $this->countBalance();
        return view('livewire.userview.invoice.show');
    }
}
