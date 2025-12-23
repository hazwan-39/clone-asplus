<?php

namespace App\Http\Livewire\Userview\Receipt;

use Livewire\Component;
use App\Models\Invoice;
use App\Models\Company;
use App\Models\Receipt;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Response;

class UserReceipt extends Component
{
    public $company, $receipt;

    public $showPaymentModal = false;

    public array $listsForFields = [];

    public function mount($random_number)
    {
        $this->receipt = Receipt::where('random_number', $random_number)->first();
        $this->company = Company::find($this->receipt->team->owner->company->id);
    }

    public function downloadPdf()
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
        return view('livewire.userview.receipt.user-receipt');
    }
}
