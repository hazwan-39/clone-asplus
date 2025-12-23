<?php

namespace App\Http\Livewire\Subscription;

use App\Models\Company;
use App\Models\Package;
use App\Models\Subscription;
use App\Models\User;
use Carbon\Carbon;
use Livewire\Component;

class Edit extends Component
{
    public array $listsForFields = [];

    public Subscription $subscription;

    public function mount(Subscription $subscription)
    {
        $this->subscription = $subscription;
        $this->initListsForFields();
    }

    public function render()
    {
        return view('livewire.subscription.edit');
    }

    public function updatedSubscriptionPackageType()
    {
        $package = Package::find($this->subscription->package_id);

        if ($this->subscription->package_type == 'monthly') {
            $this->subscription->start_date = Carbon::now()->startOfDay()->format('Y-m-d');
            $this->subscription->end_date = Carbon::now()->addMonth()->endOfDay()->format('Y-m-d');
        } else {
            $this->subscription->start_date = Carbon::now()->startOfDay()->format('Y-m-d');
            $this->subscription->end_date =  Carbon::now()->addYear()->endOfDay()->format('Y-m-d');
        }
    }

    public function submit()
    {
        $this->validate();

        $this->subscription->save();

        return redirect()->route('admin.subscriptions.index');
    }

    protected function rules(): array
    {
        return [
            'subscription.user_id' => [
                'required',
                'exists:users,id',
                // 'nullable',
            ],
            'subscription.company_id' => [
                'required',
                'exists:companies,id',
                // 'nullable',
            ],
            'subscription.package_id' => [
                'required',
                'exists:packages,id',
                // 'nullable',
            ],
            'subscription.package_type' => [
                'required',
            ],
            'subscription.start_date' => [
                'required',
                // 'date_format:' . config('project.date_format'),
            ],
            'subscription.end_date' => [
                'required',
                // 'date_format:' . config('project.date_format'),
            ],
        ];
    }

    protected function messages(): array
    {
        return [
            'subscription.user_id.required' => 'The person in charge is required.',
            'subscription.user_id.exists' => 'The selected user does not exist.',
            // 'subscription.user_id.nullable' => 'The user ID must be null or a valid user ID.',

            'subscription.company_id.required' => 'The company is required.',
            'subscription.company_id.exists' => 'The selected company does not exist.',

            'subscription.package_id.required' => 'The package type is required.',
            'subscription.package_id.exists' => 'The selected package does not exist.',

            'subscription.package_type.required' => 'The subscription type is required.',
            
            'subscription.start_date.required' => 'The start date is required.',
            'subscription.start_date.date' => 'The start date must be a valid date.',

            'subscription.end_date.required' => 'The end date is required.',
            'subscription.end_date.date' => 'The end date must be a valid date.',
        ];
    }

    protected function initListsForFields(): void
    {
        $this->listsForFields['company']    = Company::pluck('name', 'id')->toArray();
        $this->listsForFields['user']    = User::pluck('name', 'id')->toArray();
        $this->listsForFields['package'] = Package::pluck('name', 'id')->toArray();
    }
}
