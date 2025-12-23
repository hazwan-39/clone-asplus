<?php

namespace App\Http\Livewire\Userview\Purchase\PurchaseBill;

use App\Models\Company;
use App\Models\PurchaseBill;
use Livewire\Component;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Response;

class UserBill extends Component
{
    public $company, $purchaseBill;

    public $showPaymentModal = false;

    public array $listsForFields = [];

    public function mount($random_number)
    {
        $this->purchaseBill = PurchaseBill::where('code', $random_number)->first();
        $this->company = Company::find($this->purchaseBill->team->owner->company->id);
    }

    public function downloadPdf()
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

    public function render()
    {
        return view('livewire.userview.purchase.purchase-bill.user-bill');
    }
}
