<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class UserTraining extends Model
{
    use HasFactory;

    protected $table = 'user_training';

    protected $fillable = [
        'cat_name',
        'cat_num',
        'category_id',
        'training_id',
        'name',
        'user_id',
        'attestation',
        'attest_assigner',
        'attest_date',
        'certification',
        'cert_assigner',
        'cert_date',
        'assigned_date',
        'progress',
        'fname',
        'lname',
        'active',
        'counter',
        'notification',
        'notification30',
        'notification0',
        'prev_attestations',
        'documents',
        'trainer_documents',
        'booklet_attestor_trainer_id',
        'refresh_date',
        'platform_id',
        'training_group_id',
        'job_training_group_id',
        'last_update',
        'activate_on',
        'due_date',
        'th_duration_taken',
        'pr_duration_taken',
        'company_id',
        'survey_id',
        'form_id',
        'reassigned',
        'expired',
        'signature'
    ];

    /**
     * Get the category
     * 
     * @return Category Object
     */
    public function category(): HasOne
    {
        return $this->hasOne(Category::class, 'id', 'category_id')->withDefault();
    }

    /**
     * Get the training
     * 
     * @return Training Object
     */
    public function training(): HasOne
    {
        return $this->hasOne(Training::class, 'id', 'training_id')->withDefault();
    }

    /**
     * Get the user
     * 
     * @return User Object
     */
    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'id', 'user_id')->withDefault();
    }

    /**
     * Get the platform
     * 
     * @return Platform Object
     */
    public function platform(): HasOne
    {
        return $this->hasOne(Platform::class, 'id', 'platform_id')->withDefault();
    }

    /**
     * Get the training_group
     * 
     * @return TrainingGroup Object
     */
    public function training_group(): HasOne
    {
        return $this->hasOne(TrainingGroup::class, 'id', 'training_group_id')->withDefault();
    }

    /**
     * Get the job_training_group
     * 
     * @return JobTrainingGroup Object
     */
    public function job_training_group(): HasOne
    {
        return $this->hasOne(JobTrainingGroup::class, 'id', 'job_training_group_id')->withDefault();
    }

    /**
     * Get the company
     * 
     * @return Company Object
     */
    public function company(): HasOne
    {
        return $this->hasOne(Company::class, 'id', 'company_id')->withDefault();
    }

    /**
     * Get the form
     * 
     * @return Form Object
     */
    public function form(): HasOne
    {
        return $this->hasOne(Form::class, 'id', 'form_id')->withDefault();
    }

    /**
     * Get the user_training_modules
     * 
     * @return UserTrainingModule Object
     */
    public function user_training_modules()
    {
        return $this->hasMany(UserTrainingModule::class, 'user_training_id', 'id')
            ->join('modules', 'modules.id', '=', 'user_training_modules.module_id')
            ->join('training_modules', 'training_modules.module_id', '=', 'modules.id')
            ->orderBy('training_modules.order')
            ->select('user_training_modules.*'); 
    }

    /**
     * Get the track_records
     * 
     * @return TrackRecord Object
     */
    public function track_records()
    {
        return $this->hasMany(TrackRecord::class, 'user_training_id', 'id')->orderBy('module_order')->orderBy('task_order');
    }

    public static function calculateProgress($user_training_id, $category_id = null, $is_supervisor = false, $is_instructor = false, $is_trainer = false){
       
        $pA = 0;
        $pS = 0;
        $pI = 0;
        $count = 0;

        // Get the user training record
        $user_training = self::find($user_training_id);
               if (!$user_training || ($category_id && $user_training->category_id != $category_id)) {
            return null;
        }

        if (self::isTrainingCompleted($user_training)) {
            return self::completedProgressResult($user_training, $user_training_id);
        }

        // Calculate progress based on role and category
        if ($is_supervisor || $is_instructor) {
            
            if ($user_training->category_id == 3) {
                $pA = intval(100 * self::percentageTasksCheckedBy($user_training_id, 'trainee'));
                $pI = intval(100 * self::percentageTasksCheckedBy($user_training_id, 'instructor'));
                $pS = intval(100 * self::percentageTasksCheckedBy($user_training_id, 'supervisor'));
                $count = 1;

                $title = self::getTrainingTitle($user_training);
                return [$user_training->category_id, $title, $pA, $pI, $pS, $user_training_id, $count];
            }
            else if ($user_training->category_id == 2 || $user_training->category_id == 6) {
                $pA = intval(100 * self::percentageTasksCheckedBy($user_training_id, 'trainee'));
                $pI = intval(100 * self::percentageTasksCheckedBy($user_training_id, 'supervisor'));
                $pS = intval(100 * self::percentageTasksCheckedBy($user_training_id, 'supervisor'));
                $count = 1;

                return [$user_training->category_id, "", $pA / $count, $pI / $count, $pS / $count, $count];
            }
            else if ($user_training->category_id == 1) {
                $count = 1;
                return [$user_training->category_id, "", $pA / $count, $pI / $count, $pS / $count, $count];
            }
            else if ($user_training->category_id == 4) {
                $pA = intval(100 * self::percentageTasksCheckedBy($user_training_id, 'trainee'));
                $pI = intval(100 * self::percentageTasksCheckedBy($user_training_id, 'instructor'));
                $pS = intval(100 * self::percentageTasksCheckedBy($user_training_id, 'supervisor'));
                $count = 1;

                $title = self::getTrainingTitle($user_training);
                return [$user_training->category_id, $title, $pA, $pI, $pS, $user_training_id, $count];
            }
        }
        else {
            if ($user_training->category_id == 3) {
                $total_tasksA = TrackRecord::where('user_training_id', $user_training_id)->count();
                $completed_tasksA = TrackRecord::where('user_training_id', $user_training_id)
                    ->where('trainee', 3)
                    ->count();
                $pA = $total_tasksA > 0 ? intval(($completed_tasksA / $total_tasksA) * 100) : 0;

                $total_tasksI = TrackRecord::where('user_training_id', $user_training_id)->count();
                $completed_tasksI = TrackRecord::where('user_training_id', $user_training_id)
                    ->where('instructor', 1)
                    ->count();
                $pI = $total_tasksI > 0 ? intval(($completed_tasksI / $total_tasksI) * 100) : 0;

                $total_tasksS = TrackRecord::where('user_training_id', $user_training_id)->count();
                $completed_tasksS = TrackRecord::where('user_training_id', $user_training_id)
                    ->where('supervisor', 1)
                    ->count();
                $pS = $total_tasksS > 0 ? intval(($completed_tasksS / $total_tasksS) * 100) : 0;
                
                $count = 1;

                $title = self::getTrainingTitle($user_training);
                return [$user_training->category_id, $title, $pA, $pI, $pS, $user_training_id, $count];
            }
            else if ($user_training->category_id == 2) {
                $pA = intval(100 * self::percentageTasksCheckedBy($user_training_id, 'trainee'));
                $pI = intval(100 * self::percentageTasksCheckedBy($user_training_id, 'instructor'));
                $pS = intval(100 * self::percentageTasksCheckedBy($user_training_id, 'supervisor'));
                $count = 1;

                return [$user_training->category_id, "", $pA / $count, $pI / $count, $pS / $count, $count];
            }
            else if ($user_training->category_id == 1) {
                $track_records = TrackRecord::where('user_training_id', $user_training_id)->get();
               
                $count = count($track_records);
                foreach ($track_records as $task) {
                    if ($task->answer_points != -1) {
                        $pA++;
                    }
                }

                return [$user_training->category_id, "", $count > 0 ? ($pA / $count * 100) : 0, $count > 0 ? ($pI / $count) : 0, $count > 0 ? ($pS / $count) : 0, $count];
            }
        }

        return null;
    }

    private static function isTrainingCompleted($user_training): bool
    {
        return ($user_training->attestation && $user_training->attest_date)
            || ($user_training->certification && $user_training->cert_date);
    }

    private static function completedProgressResult($user_training, $user_training_id): array
    {
        $count = 1;

        if (in_array($user_training->category_id, [3, 4])) {
            $title = self::getTrainingTitle($user_training);

            return [$user_training->category_id, $title, 100, 100, 100, $user_training_id, $count];
        }

        if (in_array($user_training->category_id, [2, 6])) {
            return [$user_training->category_id, '', 100, 100, 100, $count];
        }

        if ($user_training->category_id == 1) {
            $trackRecordsCount = TrackRecord::where('user_training_id', $user_training_id)->count();

            return [$user_training->category_id, '', 100, 0, 0, max($trackRecordsCount, 1)];
        }

        return [$user_training->category_id, '', 100, 100, 100, $count];
    }

    private static function getTrainingTitle($user_training){
        $training = Training::find($user_training->training_id);
        if ($training) {
            $title = '';
            if (isset($training->prefix)) {
                $title .= $training->prefix . ' ';
            }
            if (isset($training->rev)) {
                $title .= 'Rev.' . $training->rev . ' ';
            }
            $title .= $training->name;
            return $title;
        }
        return $user_training->name;
    }

    public static function percentageTasksCheckedBy($user_training_id, $role){
        if (!in_array($role, ['trainee', 'instructor', 'supervisor'])) {
            return -1;
        }
        
        $total = self::countTasksCheckedBy($user_training_id, -1, 'total');
        return $total > 0 ? self::countTasksCheckedBy($user_training_id, -1, $role) / $total : 0;
    }

    public static function countTasksCheckedBy($user_training_id, $module_id, $mode){
        if ($module_id < -1) {
            return 'incorrect module_id';
        }

        $query = TrackRecord::where('user_training_id', $user_training_id);
        if ($module_id >= 0) {
            $query->where('module_id', $module_id);
        }
        
        $track_records = $query->get();
        $total = count($track_records);
        
        if ($mode == 'total') {
            return $total;
        }

        $count = 0;
        foreach($track_records as $record) {
            if ($record->$mode) {
                $count++;
            }
        }
        
        return $count;
    }

    /**
     * Get the supervisors
     * 
     * @return Supervisor Object
     */
    public function supervisors()
    {
        return $this->hasMany(Supervisor::class, 'user_training_id', 'id')->orderBy('fname')->orderBy('lname');
    }

    /**
     * Get the instructors
     * 
     * @return Instructor Object
     */
    public function instructors()
    {
        return $this->hasMany(Instructor::class, 'user_training_id', 'id')->orderBy('fname')->orderBy('lname');
    }

    /**
     * Get the assigned_trainings
     * 
     * @return AssignedTraining Object
     */
    public function assigned_trainings()
    {
        return $this->hasMany(AssignedTraining::class, 'user_training_id', 'id')->orderBy('id');
    }

    /**
     * score
     */
    public function score()
    {
        $score = 0;
        $number = 0;
        
        $user_training = false;
        foreach ($this->user_training_modules as $user_training_module)
        {
            if ($user_training_module->module->type == 'Exam')
            {
                $score += $user_training_module->score < 0 ? 0 : $user_training_module->score;
                $number++;
            }
            $user_training = $user_training_module->user_training;
        }

        if ($number > 0)
        {
            $score = round($score / $number);
        }
        else 
        {
            if ($user_training && ($user_training->attestation == 1 || $user_training->certification == 1))
            {
                $score = 100;
            }
            else 
            {
                $score = 0;
            }
        }

        return $score;
    }

    /**
     * duration
     */
    public function duration()
    {
        $duration = 0;
        foreach ($this->track_records as $track_record)
        {
            $duration += $track_record->duration;
        }

        return $duration;
    }
}
