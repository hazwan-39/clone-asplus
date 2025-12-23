<?php

namespace App\Http\Livewire\Userview\Purchase\PurchaseOrder;

use Livewire\Component;
use App\Models\Company;
use App\Models\PurchaseOrder;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Response;

class UserPurchase extends Component
{
    public $company, $purchase_order;

    public $showPaymentModal = false;

    public array $listsForFields = [];

    public function mount($random_number)
    {
        $this->purchase_order = PurchaseOrder::where('code', $random_number)->first();
        $this->company = Company::find($this->purchase_order->team->owner->company->id);
    }

    public function downloadPdf()
    {
        $purchaseOrder = $this->purchase_order;

        $data = compact('purchaseOrder');

        $pdf = PDF::loadView('userview.purchase.purchase-orders.pdf', $data);

        $filename = 'Purchase Order ' .
                $this->purchase_order->order_number .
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
        return view('livewire.userview.purchase.purchase-order.user-purchase');
    }
}
