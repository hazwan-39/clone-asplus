<?php

namespace App\Http\Livewire\Subscription;

use App\Http\Livewire\WithConfirmation;
use App\Http\Livewire\WithSorting;
use App\Models\Subscription;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination, WithSorting, WithConfirmation;

    public int $perPage;

    public array $orderable;

    public string $search = '';

    public array $selected = [];

    public array $paginationOptions;

    public function getSelectedCountProperty()
    {
        return count($this->selected);
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingPerPage()
    {
        $this->resetPage();
    }

    public function resetSelected()
    {
        $this->selected = [];
    }

    public function render()
    {
        $query = Subscription::with(['user', 'package','company']);

        if($this->search) {
            $query = $query->where('order_ref', 'LIKE', '%' . $this->search . '%')->orWhere('payment_type', 'LIKE', '%' . $this->search . '%')
            ->orWhere('status_payment', 'LIKE', '%' . $this->search . '%')
            ->orWhere('package_type', 'LIKE', '%' . $this->search . '%')
            ->orWhere('status', 'LIKE', '%' . $this->search . '%')
            ->orWhere('price', 'LIKE', '%' . $this->search . '%')
            ->orWhereHas('company', function ($query) {
                        $query->where('name', 'LIKE', '%' . $this->search . '%');
                    });
        }

        $subscriptions = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('livewire.subscription.index', compact('query', 'subscriptions'));
    }

    public function deleteSelected()
    {
        abort_if(Gate::denies('subscription_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        Subscription::whereIn('id', $this->selected)->delete();

        $this->resetSelected();
    }

    public function delete(Subscription $subscription)
    {
        abort_if(Gate::denies('subscription_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $subscription->delete();
    }
}
