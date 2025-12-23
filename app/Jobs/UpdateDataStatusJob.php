<?php

namespace App\Jobs;

use App\Models\RecalculateData;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class UpdateDataStatusJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $recalculate_data;

    /**
     * Create a new job instance.
     */
    public function __construct(RecalculateData $recalculate_data)
    {
        $this->recalculate_data = $recalculate_data;
    }

    /**
     * Execute the job.
     */
    public function handle()
    {
        if ($this->allJobsCompleted()) {
            $this->recalculate_data->status = 'done';
            $this->recalculate_data->save();
        }
    }

    public function allJobsCompleted()
    {
        return true;
    }
}
