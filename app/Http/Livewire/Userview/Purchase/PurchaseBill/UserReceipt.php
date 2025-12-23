<?php

namespace App\Http\Livewire\Userview\Purchase\PurchaseBill;

use Livewire\Component;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Company;
use App\Models\PurchasePayment;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response;
use Carbon\Carbon;

class UserReceipt extends Component
{
    public $company, $payments;

    public $showPaymentModal = false;

    public array $listsForFields = [];

    public function mount($random_number)
    {
        $this->payment = PurchasePayment::where('random_number', $random_number)->first();
        $this->company = Company::find($this->payment->team->owner->company->id);
    }

    public function countBalance()
    {
        $fromDate = Carbon::parse($this->payment->purchaseBill->order_date)->format('Y-m-d');
        $toDate = Carbon::parse($this->payment->payment_date)->format('Y-m-d');

        $payment = PurchasePayment::where('purchase_order_id', $this->payment->purchase_order_id)->whereBetween('payment_date', [$fromDate.' 00:00:00', $toDate.' 23:59:59'])->whereIn('status', ['paid','partially'])->sum('payment_amount');
        $total = $this->payment->purchaseBill->total_amount - $payment;

        return $total;
    }

    public function downloadPdf()
    {
        $payment = $this->payment;
        $company = $this->company;
        $balance = $this->countBalance();

        $data = compact('payment','company','balance');

        $pdf = PDF::loadView('userview.purchase.purchase-bill.receipt-payment', $data);

        $filename = 'Receipt Bill Payment ' .
                $this->payment->purchaseBill->order_number .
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

    public function render()
    {
        return view('livewire.userview.purchase.purchase-bill.user-receipt');
    }
}