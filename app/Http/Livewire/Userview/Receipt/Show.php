<?php

namespace App\Http\Livewire\Userview\Receipt;

use Livewire\Component;
use App\Models\Receipt;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Response;

class Show extends Component
{
    public Receipt $receipt;

    public $payments;

    public $payment_date, $amount, $method, $account, $notes, $payment_id;

    public $showPaymentModal = false;

    public array $listsForFields = [];

    public function mount(Receipt $receipt)
    {
        $this->receipt = $receipt;
    }

    public function showPdf()
    {
        $receipt = $this->receipt;

        $data = compact('receipt');

        $pdf = PDF::loadView('userview.receipt.pdf', $data);

        $filename = 'Receipt ' .
            $this->receipt->receipt_number .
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
        return view('livewire.userview.receipt.show');
    }
}
