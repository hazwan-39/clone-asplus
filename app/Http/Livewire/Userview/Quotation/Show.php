<?php

namespace App\Http\Livewire\Userview\Quotation;

use Livewire\Component;
use App\Models\Quotation;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response;

class Show extends Component
{
    public Quotation $quotation;

    public function mount(Quotation $quotation)
    {
        $this->quotation = $quotation;
    }

    public function showPdf()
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

    public function sendEmail()
    {
        session()->flash('success', 'Quotation have been send email!');
        return redirect()->route('user.sales.quotations.show', $this->quotation);
    }

    public function render()
    {
        return view('livewire.userview.quotation.show');
    }
}
