<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\Quotation;
use Exception;


class GenerateRandomNumberForQuotation extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'generate:quotation-random-number';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate random number in quotations table';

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
        $this->info('Updating random numbers...');

        // Get all unique team IDs
        $quotations = Quotation::all();

        // Loop through each team ID
        foreach ($quotations as $quotation) {
            $quotation->update([
                'random_number'=> $this->generateRandomCode(),
            ]);
        }

        $this->info('Quotation numbers updated successfully.');

    }

    public function generateRandomCode()
    {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $codeLength = 6; // Adjust the length as needed
        $codePrefix = 'Q-'; // Prefix for the code

        do {
            // Generate a random code
            $randomCode = $codePrefix;
            for ($i = 0; $i < $codeLength; $i++) {
                $randomCode .= $characters[rand(0, strlen($characters) - 1)];
            }

            // Check if the generated code already exists in the database
            $exists = Quotation::where('random_number', $randomCode)->exists();
        } while ($exists);

        return $randomCode;
    }

}
