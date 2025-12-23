<?php

namespace App\Http\Livewire\Tax;

use App\Models\Tax;
use Livewire\Component;

class Create extends Component
{
    public Tax $tax;

    public array $listsForFields = [];

    public function mount(Tax $tax)
    {
        $this->tax              = $tax;
        $this->tax->is_compound = false;
        $this->initListsForFields();
    }

    public function render()
    {
        return view('livewire.tax.create');
    }

    public function submit()
    {
        $this->validate();

        $this->tax->save();

        return redirect()->route('admin.taxes.index');
    }

    protected function rules(): array
    {
        return [
            'tax.code' => [
                'nullable',
            ],
            'tax.tax_name' => [
                'string',
                'nullable',
            ],
            'tax.tax_rate' => [
                'integer',
                'min:-2147483648',
                'max:2147483647',
                'nullable',
            ],
            'tax.tax_type' => [
                'nullable',
                'in:' . implode(',', array_keys($this->listsForFields['tax_type'])),
            ],
            'tax.is_compound' => [
                'boolean',
            ],
            'tax.description' => [
                'string',
                'nullable',
            ],
            'tax.status' => [
                'nullable',
                'in:' . implode(',', array_keys($this->listsForFields['status'])),
            ],
        ];
    }

    protected function initListsForFields(): void
    {
        $this->listsForFields['tax_type'] = $this->tax::TAX_TYPE_SELECT;
        $this->listsForFields['status']   = $this->tax::STATUS_SELECT;
    }
}
