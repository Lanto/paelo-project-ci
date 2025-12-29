<?php

namespace App\Console\Commands;

use App\Models\Training;
use App\Models\User;
use App\Models\UserTraining;
use App\Services\LogService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class TrainingMajorUpdateQueue extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:training-major-update-queue';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Training Major Update Queue';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        try 
        {
            DB::beginTransaction();

            $user = User::where('ref', 'technical-user-api')->first();
            $user_id = $user ? $user->id : 0;
            $start_date = date('Y-m-d');
            $end_date = null;
            
            $trainings = Training::select('id')->where('major_update', 1)->get();
            foreach ($trainings as $training)
            {
                $user_trainings = UserTraining::select('*')->where('training_id', $training->id)->get();
                foreach ($user_trainings as $user_training)
                {
                    $user_training->activate_on = $start_date;
                    $user_training->due_date = $end_date;
                    $user_training->attestation = 0;
                    $user_training->attest_date = null;
                    $user_training->certification = 0;
                    $user_training->cert_date = null;
                    $user_training->save();

                    if ($user_training->training->result == 1)
                    {
                        LogService::logUserTrainingAttestationDeletion($user_training, $user_id);
                    }
                    if ($user_training->training->result == 2)
                    {
                        LogService::logUserTrainingCertificationDeletion($user_training, $user_id);
                    }

                    /*
                    foreach ($user_training->assigned_trainings as $assigned_training)
                    {
                        $assigned_training->attest_date = null;
                        $assigned_training->cert_date = null;
                        $assigned_training->status = 'In Progress';
                        $assigned_training->completed = 0;
                        $assigned_training->start_date = $start_date;
                        $assigned_training->due_date = $end_date;
                        $assigned_training->status = 'In Progress';
                        $assigned_training->training_passed = 0;
                        $assigned_training->save();
                    }
                    */

                    foreach ($user_training->track_records as $i => $track_record)
                    {
                        $track_record->answer_points = -1;
                        $track_record->last_stop = 0;
                        // $track_record->duration = 0;
                        $track_record->trainee = 0;
                        $track_record->trainee_date = null;
                        $track_record->save();
                    }
                }
                $training->major_update = 0;
                $training->save();
            }

            DB::commit();
        } 
        catch (\Exception $e) 
        {
            DB::rollBack();
            file_put_contents(storage_path('logs/training-major-update-queue.log'), $e->getMessage() . PHP_EOL, FILE_APPEND);
        }
    }
}
