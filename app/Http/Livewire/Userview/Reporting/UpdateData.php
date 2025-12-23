<?php

namespace App\Http\Livewire\Userview\Reporting;

use App\Jobs\CarryFowardCalculation;
use App\Jobs\RecalculateDataOlder;
use App\Jobs\RecalculateDataOlderMonthly;
use App\Jobs\RecalculateDataOlderRetainedEarning;
use App\Models\RecalculateData;
use Livewire\Component;
use Illuminate\Support\Facades\Queue;
use App\Jobs\UpdateDataStatusJob;

class UpdateData extends Component
{
    public $show1 = false;
    public $show2 = false;
    public $show3 = false;
    public $recalculate_data;

    public function mount()
    {
        $this->recalculate_data = RecalculateData::where('company_id', auth()->user()->company_id)->latest()->first();

        if ($this->recalculate_data && $this->recalculate_data->status == 'pending') {
            $this->show1 = true;
        } else if ($this->recalculate_data && $this->recalculate_data->status == 'process') {
            $this->show2 = true;
        } else if ($this->recalculate_data && $this->recalculate_data->status == 'done') {
            $this->show3 = true;
        }
    }

    public function updateData()
    {
        RecalculateDataOlder::dispatch(auth()->user()->company_id, $this->recalculate_data->year)->onQueue('processing');
        RecalculateDataOlderRetainedEarning::dispatch(auth()->user()->company_id, $this->recalculate_data->year)->onQueue('processing');
        RecalculateDataOlderMonthly::dispatch(auth()->user()->company_id, $this->recalculate_data->year)->onQueue('processing');

        $this->recalculate_data->status = 'process';
        $this->recalculate_data->save();

        // Dispatch the job to update the status to 'done' after all jobs are completed
        UpdateDataStatusJob::dispatch($this->recalculate_data)->onQueue('processing');

        return redirect()->route("user.report.index");
    }

    public function hideModal()
    {
        $this->recalculate_data->status = 'hide';
        $this->recalculate_data->save();

        return redirect()->route("user.report.index");
    }

    public function render()
    {
        return view('livewire.userview.reporting.update-data');
    }
}
