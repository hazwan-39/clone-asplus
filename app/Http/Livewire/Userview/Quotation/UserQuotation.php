<?php

namespace App\Http\Livewire\Userview\Quotation;

use Livewire\Component;
use App\Models\Quotation;
use App\Models\Company;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Response;

class UserQuotation extends Component
{
    public $company, $quotation;

    public $showPaymentModal = false;

    public array $listsForFields = [];

    public function mount($random_number)
    {
        $this->quotation = Quotation::where('random_number', $random_number)->first();
        $this->company = Company::find($this->quotation->team->owner->company->id);
    }

    public function downloadPdf()
    {
        $quotation = $this->quotation;

        $data = compact('quotation');

        $pdf = PDF::loadView('userview.quotation.pdf', $data);

        $filename = 'Quotation ' .
                $this->quotation->quotation_number .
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
        return view('livewire.userview.quotation.user-quotation');
    }
}
