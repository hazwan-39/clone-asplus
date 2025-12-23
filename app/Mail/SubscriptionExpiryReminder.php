<?php

namespace App\Mail;

use App\Models\Company;
use App\Models\Subscription;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SubscriptionExpiryReminder extends Mailable
{
    use Queueable, SerializesModels;

    protected $subscription;

    /**
     * Create a new message instance.
     */
    public function __construct(Subscription $subscription)
    {
        $this->subscription = $subscription;
    }

    public function build()
    {
        return $this->subject('Akaunsimple Reminder Subscription')
                    ->view('emails.expiry-reminder')
                    ->with([
                        'subscription' => $this->subscription, // Assuming $subscriptions contains multiple subscription data
                        // You can add more data here as needed
                    ]);
    }
}
