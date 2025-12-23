<?php

namespace App\Http\Livewire\Userview\Purchase\PurchaseOrder;

use App\Models\PurchaseOrder;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response;
use Livewire\Component;

class Show extends Component
{
    public PurchaseOrder $purchaseOrder;

    public function mount(PurchaseOrder $purchaseOrder)
    {
        $this->purchaseOrder = $purchaseOrder;
    }

    public function showPdf()
    {
        $purchaseOrder = $this->purchaseOrder;

        $data = compact('purchaseOrder');

        $pdf = PDF::loadView('userview.purchase.purchase-orders.pdf', $data);

        $filename = 'Purchase Order ' .
                $this->purchaseOrder->order_number .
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
        return redirect()->route('user.purchases.purchase-orders.show', $this->purchaseOrder);
    }


    public function render()
    {
        return view('livewire.userview.purchase.purchase-order.show');
    }
}
