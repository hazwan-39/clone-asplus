<?php

namespace App\Http\Livewire\Userview\SubscriptionPlan;

use App\Models\Subscription;
use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        $query = Subscription::where('company_id', auth()->user()->company_id)->with(['company', 'user']);

        $subscriptions = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('livewire.userview.subscription-plan.index', compact('subscriptions', 'query'));
    }
}
