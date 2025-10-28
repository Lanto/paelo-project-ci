<?php

namespace App\Console\Commands;

use App\Http\Controllers\Training\UserTrainingController;
use App\Models\Trainer;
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

            $training_credit_usages = TrainingCreditUsage::select('*')->where('queue', '>', 0)->get();
            foreach ($training_credit_usages as $training_credit_usage)
            {
                $request = new Request(['locale' => env('APP_LOCALE', 'en')]);
                $userTrainingController = new UserTrainingController($request);
                $training = $training_credit_usage->training;
                $start_date = $training_credit_usage->date;
                $end_date = null;
                $trainer = Trainer::where('company_id', $training_credit_usage->company_id)->where('lname', $training->platform->type ?? '')->first();
                $traineeIDs = $userTrainingController->unserialize($training_credit_usage->trainees);
                $trainees = User::whereIn('id', $traineeIDs)->get();
                $queue = $training_credit_usage->queue;
                foreach ($trainees as $user)
                {
                    list($user_training, $assigned_training) = $userTrainingController->store_template($training, $user, $start_date, $end_date, $trainer);
                    if($user_training && $assigned_training)
                    {
                        $queue = $queue - 1;
                        $user_training->company_id = $training_credit_usage->company_id;
                        $user_training->save();
                        $assigned_training->company_id = $training_credit_usage->company_id;
                        $assigned_training->save();
                        
                        dispatch(new \App\Jobs\TrainingEmailJob('new_training', $user, $training, null));
                    }
                    else 
                    {
                        file_put_contents(storage_path('logs/training-purchase-queue.log'), "KO : " . $user->id . PHP_EOL, FILE_APPEND);
                    }
                }
                $training_credit_usage->queue = $queue;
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
