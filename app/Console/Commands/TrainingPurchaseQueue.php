<?php

namespace App\Console\Commands;

use App\Http\Controllers\Training\UserTrainingController;
use App\Models\TrainingCreditUsage;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TrainingPurchaseQueue extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:training-purchase-queue';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Training Purchase Queue';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        try 
        {
            DB::beginTransaction();

            $training_credit_usages = TrainingCreditUsage::select('id')->where('queue', '>', 0)->get();
            foreach ($training_credit_usages as $training_credit_usage)
            {
                $request = new Request(['locale' => env('APP_LOCALE', 'en')]);
                $userTrainingController = new UserTrainingController($request);
                $training = $training_credit_usage->training;
                $start_date = $training_credit_usage->date;
                $end_date = null;
                $trainer = null;
                $traineeIDs = $userTrainingController->unserialize($training_credit_usage->trainees);
                $trainees = User::whereIn('id', $traineeIDs)->get();
                foreach ($trainees as $user)
                {
                    $userTrainingController->store_template($training, $user, $start_date, $end_date, $trainer);
                }
                $training_credit_usage->queue = 0;
                $training_credit_usage->save();
            }

            DB::commit();
        } 
        catch (\Exception $e) 
        {
            DB::rollBack();
            file_put_contents(storage_path('logs/training-purchase-queue.log'), $e->getMessage() . PHP_EOL, FILE_APPEND);
        }
    }
}
