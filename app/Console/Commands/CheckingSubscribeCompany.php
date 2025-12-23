<?php

namespace App\Console\Commands;

use App\Mail\SubscriptionExpiryReminder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\Subscription;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class CheckingSubscribeCompany extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'subscribe:checking';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Checking subscribe';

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
        DB::table('subscriptions')->where('status', 'active')->chunkById(1000, function ($subscriptions) {

            $bar = $this->output->createProgressBar(count($subscriptions));
            $bar->start();

            foreach ($subscriptions as $subscription) {
                DB::beginTransaction();

                try {
                    Log::info("SB ID: ".$subscription->id);
                    $subscription = Subscription::find($subscription->id);

                    $now = Carbon::now();
                    $dueDate = Carbon::parse($subscription->end_date);

                    // Create a new Carbon instance for one week before the original due date
                    $oneWeekBeforeDueDate = $dueDate->copy()->subWeek();

                    if ($now->gt($dueDate)) {
                        Log::info("Expired: ".$subscription->id);
                        $subscription->status = 'inactive';
                    } elseif ($now->gte($oneWeekBeforeDueDate)) {
                        Log::info("1 week: ".$subscription->id);
                        // Send email reminder here
                        Mail::to($subscription->user->email)->send(new SubscriptionExpiryReminder($subscription));
                    }

                    $subscription->save();

                    DB::commit();
                } catch (Exception $e) {
                    DB::rollBack();
                    echo $e->getMessage();
                }
                $bar->advance();
            }

            $bar->finish();
        });
    }
}