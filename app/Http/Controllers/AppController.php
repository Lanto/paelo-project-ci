<?php

namespace App\Http\Controllers;

use App\Services\LogService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use stdClass;

class AppController extends Controller
{
    /**
     * get_object
     */
    public function get_object(Request $request)
    {
        $model = $request->model;
        $id = $request->id ? : 0;
        $duration = isset($request->duration) ? $request->duration : 'second';
        $object = new stdClass();

        eval("\$object = App\Models\\$model::find($id);");
        $this->check_company($object);

        if (isset($object->company))
        {
            $object->company = $object->company;
        }

        if (isset($object->duration) && $duration)
        {
            if ($duration == 'second')
            {
                $object->duration = $this->second_to_time($object->duration);
            }
            else if ($duration == 'minute')
            {
                $object->duration = $this->minute_to_time($object->duration);
            }
        }

        return $object;
    }

    /**
     * completed_info
     */
    public static function completed_info($user_training)
    {
        $completed = count($user_training->track_records) ? true : false;
        $timestamp = false;

        $duration = 0;
        foreach ($user_training->track_records as $track_record)
        {
            $duration += $track_record->duration;
        }

        foreach ($user_training->track_records as $i => $track_record)
        {
            if ($user_training->training->category_id == 2)
            {
                if ($track_record->trainee == 0)
                {
                    $completed = false;
                    break;
                }
            }
            else
            {
                if (!$track_record->answer_points)
                {
                    $track_record->answer_points = -1;
                }
                if ($track_record->answer_points == -1)
                {
                    $completed = false;
                    break;
                }
            }
            if ($i == 0)
            {
                $timestamp = $track_record->last_stop;
            }
            if ($timestamp < $track_record->last_stop)
            {
                $timestamp = $track_record->last_stop;
            }
        }

        $score = 0;
        $nombre = 0;
        foreach ($user_training->user_training_modules as $user_training_module)
        {
            if ($user_training_module->type == 'Exam')
            {
                $score = $score + $user_training_module->score;
                $nombre = $nombre + 1;
            }
        }
        if ($nombre == 0)
        {
            $score = 100;
            $nombre = 1;
        }
        $score = round($score / $nombre);

        $date = false;
        if ($timestamp) 
        {
            $date = date("Y-m-d", $timestamp);
        }
        if ($user_training->training->result == 1 && $user_training->attestation && $user_training->attest_date)
        {
            $date = $user_training->attest_date;
        }
        else if ($user_training->training->result == 2 && $user_training->certification && $user_training->cert_date)
        {
            $date = $user_training->cert_date;
        }
        return ['completed' => $completed, 'date' => $date, 'duration' => $duration, 'score' => $score];
    }

    /**
     * save_training
     */
    public static function save_training($user_training, $assigned_trainings, $user_id, $date)
    {
        if (!$assigned_trainings instanceof Collection)
        {
            $assigned_trainings = [$assigned_trainings];
        }

        if (!isset($user_training->user_id))
        {
            $user_training = false;
        }

        if ($user_training)
        {            
            $completed_info = AppController::completed_info($user_training);
            $score = $completed_info['score'];

            if ($score >= 80)
            {
                if ($user_training->training->result == 1)
                {
                    $user_training->attestation = $user_training->attestation + 1;
                    $user_training->attest_assigner = $user_id;
                    $user_training->attest_date = $date;
                }
                if ($user_training->training->result == 2)
                {
                    $user_training->certification = $user_training->attestation + 1;
                    $user_training->cert_assigner = $user_id;
                    $user_training->cert_date = $date;
                }
            }
            else 
            {
                $user_training->attest_assigner = null;
                $user_training->attest_date = null;

                $user_training->cert_assigner = null;
                $user_training->cert_date = null;
            }

            if ($user_training->training->disable)
            {
                // $user_training->active = 0;
            }
            $user_training->progress = 100;
            $user_training->save();

            if ($user_training->training->result == 1)
            {
                LogService::logUserTrainingAttestation($user_training, $user_id);
            }
            if ($user_training->training->result == 2)
            {
                LogService::logUserTrainingCertification($user_training, $user_id);
            }
        }

        foreach ($assigned_trainings as $assigned_training)
        {
            if ($assigned_training)
            {
                if ($user_training)
                {
                    if ($user_training->training->result == 1)
                    {
                        $assigned_training->attest_date = $date;
                    }
                    if ($user_training->training->result == 2)
                    {
                        $assigned_training->cert_date = $date;
                    }
                }

                $assigned_training->result = 100;
                $assigned_training->status = 'Completed';
                $assigned_training->training_passed = 1;
                $assigned_training->completed = 1;

                $assigned_training->save();
            }
        }

        return ['user_training' => $user_training, 'assigned_training' => $assigned_training];
    }
}
