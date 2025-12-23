<?php

namespace App\Http\Livewire\Userview\Invoice;

use Livewire\Component;
use App\Models\Invoice;
use App\Models\Company;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Response;
use Carbon\Carbon;

class UserInvoice extends Component
{
    public $company, $invoice;

    public $showPaymentModal = false;

    public array $listsForFields = [];

    public function mount($random_number)
    {
        $this->invoice = Invoice::where('random_number', $random_number)->first();
        $this->company = Company::find($this->invoice->team->owner->company->id);
    }

    public function downloadPdf()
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

    public function render()
    {
        return view('livewire.userview.invoice.user-invoice');
    }
}
