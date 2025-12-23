<?php

namespace App\Http\Livewire\Userview\SubscriptionPlan;

use App\Models\Subscription;
use Livewire\Component;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response;
use Carbon\Carbon;

class Receipt extends Component
{
    public $order_ref, $subscription;

    public function mount($order_ref)
    {
        $this->order_ref = $order_ref;
        $this->subscription = Subscription::where('order_ref', $this->order_ref)->first();
    }

    public function downloadPdf()
    {
        $subscription = $this->subscription;

        $data = compact('subscription');

        $pdf = PDF::loadView('userview.subscription.receipt', $data);

        $filename = 'Receipt Subscription ' .
                $this->order_ref .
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
        return view('livewire.userview.subscription-plan.receipt');
    }
}
