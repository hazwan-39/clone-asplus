<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\Quotation;
use Exception;


class GenerateIQuotationByUser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'generate:quotation-number';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate quotation number in quotations table';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $this->info('Updating quotation numbers...');

        // Get all unique team IDs
        $teamIds = Quotation::distinct('team_id')->pluck('team_id');

        // Loop through each team ID
        foreach ($teamIds as $teamId) {
            // Get all quotations for the team
            $quotations = Quotation::where('team_id', $teamId)->get();

            // Generate quotation numbers for each quotation
            foreach ($quotations as $key => $quotation) {
                $number = $key + 1;
                $quotation->quotation_number = Quotation::generateQuotationNumber($teamId, $number);
                $quotation->save();
            }
        }

        $this->info('Quotation numbers updated successfully.');

    }
}
