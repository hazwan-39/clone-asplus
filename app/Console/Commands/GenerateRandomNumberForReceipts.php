<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\Receipt;
use Exception;


class GenerateRandomNumberForReceipts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'generate:receipt-random-number';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate random number in receipts table';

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
        $receipts = Receipt::all();

        // Loop through each team ID
        foreach ($receipts as $receipt) {
            $receipt->update([
                'random_number'=> $this->generateRandomCode(),
            ]);
        }

        $this->info('Receipt numbers updated successfully.');

    }

    public function generateRandomCode()
    {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $codeLength = 6; // Adjust the length as needed
        $codePrefix = 'R-'; // Prefix for the code

        do {
            // Generate a random code
            $randomCode = $codePrefix;
            for ($i = 0; $i < $codeLength; $i++) {
                $randomCode .= $characters[rand(0, strlen($characters) - 1)];
            }

            // Check if the generated code already exists in the database
            $exists = Receipt::where('random_number', $randomCode)->exists();
        } while ($exists);

        return $randomCode;
    }

}
