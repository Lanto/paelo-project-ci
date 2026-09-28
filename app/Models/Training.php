<?php

namespace App\Models;

use App\Traits\HasHashidRouteKey;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Training extends Model
{
    use HasFactory, HasHashidRouteKey;

    protected $table = 'training';

    protected $fillable = [
        'name',
        'category_id',
        'prefix',
        'rev',
        'course_id',
        'department_id',
        'section_id',
        'work_id',
        'subdepartment_id',
        'location_id',
        'image',
        'details',
        'documents',
        'company_id',
        'requires_theory',
        'requires_practice',
        'duration_th',
        'duration_pr',
        'cost',
        'refresh',
        'training_type',
        'platform_id',
        'needs_exam_th',
        'needs_exam_pr',
        'training_category_id',
        'result',
        'threshold',
        'randomize',
        'disable',
        'interforce_training_id',
        'interforce_procedure_id',
        'max_attendancy',
        'paid',
        'self_assign',
        'contractor_assign',
        'stripe_prod_id',
        'stripe_price_id',
        'under_revision',
        'under_revision_by',
        'form_id',
        'training_level_id',
        'task_video_restrict_fstforward',
        'is_immutable',
        'equipement_id',
        'is_grantable',
        'cost_redistribution',
        'survey_id',
        'active',
        'signer_id',
        'creator_id',
        'major_update',
        'is_archived',
        'signature_required',
        'exam_locked'
    ];

    /**
     * Add default order
     */
    protected static function booted(): void
    {
        static::addGlobalScope('default_order', function (Builder $builder) 
        {
            $builder->orderBy('name', 'asc');
        });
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
     * Get the category
     * 
     * @return Category Object
     */
    public function category(): HasOne
    {
        return $this->hasOne(Category::class, 'id', 'category_id')->withDefault();
    }

    /**
     * Get the department
     * 
     * @return Department Object
     */
    public function department(): HasOne
    {
        return $this->hasOne(Department::class, 'id', 'department_id')->withDefault();
    }

    /**
     * Get the section
     * 
     * @return Section Object
     */
    public function section(): HasOne
    {
        return $this->hasOne(Section::class, 'id', 'section_id')->withDefault();
    }

    /**
     * Get the work (poste)
     * 
     * @return Work Object
     */
    public function work(): HasOne
    {
        return $this->hasOne(Work::class, 'id', 'work_id')->withDefault();
    }

    /**
     * Get the subdepartment
     * 
     * @return Subdepartment Object
     */
    public function subdepartment(): HasOne
    {
        return $this->hasOne(Subdepartment::class, 'id', 'subdepartment_id')->withDefault();
    }

    /**
     * Get the location
     * 
     * @return Location Object
     */
    public function location(): HasOne
    {
        return $this->hasOne(Location::class, 'id', 'location_id')->withDefault();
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
     * Get the training_category
     * 
     * @return TrainingCategory Object
     */
    public function training_category(): HasOne
    {
        return $this->hasOne(TrainingCategory::class, 'id', 'training_category_id')->withDefault();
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
     * Get the training_level
     * 
     * @return TrainingLevel Object
     */
    public function training_level(): HasOne
    {
        return $this->hasOne(TrainingLevel::class, 'id', 'training_level_id')->withDefault();
    }

    /**
     * Get the equipement
     * 
     * @return Equipement Object
     */
    public function equipement(): HasOne
    {
        return $this->hasOne(Equipement::class, 'id', 'equipement_id')->withDefault();
    }

    /**
     * Get the signer
     * 
     * @return Signer Object
     */
    public function signer(): HasOne
    {
        return $this->hasOne(Signer::class, 'id', 'signer_id')->withDefault();
    }

    /**
     * Get the creator
     * 
     * @return User Object
     */
    public function creator(): HasOne
    {
        return $this->hasOne(User::class, 'id', 'user_id')->withDefault();
    }

    /**
     * Get the modules
     * 
     * @return Module Object
     */
    public function modules()
    {
        return $this->belongsToMany(Module::class, 'training_modules', 'training_id', 'module_id')->withPivot('order')->orderBy('order');
    }

    /**
     * Get the forms
     * 
     * @return Form Object
     */
    public function forms()
    {
        return $this->hasMany(Form::class, 'training_id', 'id')->orderBy('id');
    }

    /**
     * Get the user_trainings
     * 
     * @return UserTraining Object
     */
    public function user_trainings()
    {
        return $this->hasMany(UserTraining::class, 'training_id', 'id')->orderBy('id');
    }

    /**
     * Get the assigned_trainings
     * 
     * @return AssignedTraining Object
     */
    public function assigned_trainings()
    {
        return $this->hasMany(AssignedTraining::class, 'training_id', 'id')->orderBy('id');
    }

    /**
     * Get the training_logs
     * 
     * @return TrainingLog Object
     */
    public function training_logs()
    {
        return $this->hasMany(TrainingLog::class, 'training_id', 'id')->orderBy('id');
    }

    public function setPlatformCategory($value){
        switch($value){
            case 1:
                $this->platform_id = 1;
                $this->category_id = 1;
                break;
            case 2:
                $this->platform_id = 1;
                $this->category_id = 2;
                break;
            case 100:
                $this->platform_id= 2;
                $this->category_id = 1;
                break;
        }
    }

    public function setResult($value){
        $v = trim(str_replace(array("\n","\r"), '', $value));
        if($v == 1 || strtolower($v) == 'attestation'){
            $this->result = 1;
        }
        if($v == 2 || strtolower($v) == 'certification'){
            $this->result = 2;
        }
    }

    public function setTheory($value){
        if(trim($value) == ''){
            $this->requires_theory = NULL;
        } elseif (
            trim(strtolower($value)) == 'yes' ||
            trim(strtolower($value)) == 'oui' ||
            trim($value) == 1
            ) {
            $this->requires_theory = 1;
        } else {
            $this->requires_theory = 0;
        }
    }

    public function setTheoryExam($value, $save = false){
        if(trim((string) $value) === ''){
            $this->needs_exam_th = 0;
        } elseif (
            trim(strtolower($value)) == 'yes' ||
            trim(strtolower($value)) == 'oui' ||
            trim($value) == 1
            ) {
            $this->needs_exam_th = 1;
        } else {
            $this->needs_exam_th = 0;
        }
        if($save) $this->save();
    }

    public function setTheoryDuration($value, $format = 1){
        $format = (int) $format;
        $cleaned = trim(str_replace(array("\n","\r"), '', (string)$value));
        if ($cleaned === '') {
            return;
        }
        if ($format === 2) {
            $this->duration_th = (int) round(floatval($cleaned) * 60);
        } else {
            $this->duration_th = (int) $cleaned;
        }
    }

    public function setPractice($value){
        if(trim($value) == ''){
            $this->requires_practice = NULL;
        } elseif (
            trim(strtolower($value)) == 'yes' ||
            trim(strtolower($value)) == 'oui' ||
            trim($value) == 1
            ) {
            $this->requires_practice = 1;
        } else {
            $this->requires_practice = 0;
        }
    }

    public function setPracticeExam($value){
        if(trim((string) $value) === ''){
            $this->needs_exam_pr = 0;
        } elseif (
            trim(strtolower($value)) == 'yes' ||
            trim(strtolower($value)) == 'oui' ||
            trim($value) == 1
            ) {
            $this->needs_exam_pr = 1;
        } else {
            $this->needs_exam_pr = 0;
        }
    }

    public function setPracticeDuration($value, $format = 1){
        $format = (int) $format;
        $cleaned = trim(str_replace(array("\n","\r"), '', (string)$value));
        if ($cleaned === '') {
            return;
        }
        if ($format === 2) {
            $this->duration_pr = (int) round(floatval($cleaned) * 60);
        } else {
            $this->duration_pr = (int) $cleaned;
        }
    }

    public function setRestrictFF($value){
        if(trim((string) $value) === ''){
            $this->task_video_restrict_fstforward = 0;
        } elseif (
            trim(strtolower($value)) == 'yes' ||
            trim(strtolower($value)) == 'oui' ||
            trim($value) == 1
            ) {
            $this->task_video_restrict_fstforward = 1;
        } else {
            $this->task_video_restrict_fstforward = 0;
        }
    }

    public function setRandomize($value){
        if(trim((string) $value) === ''){
            $this->randomize = 0;
        } elseif (
            trim(strtolower($value)) == 'yes' ||
            trim(strtolower($value)) == 'oui' ||
            trim($value) == 1
            ) {
            $this->randomize = 1;
        } else {
            $this->randomize = 0;
        }
    }

    public function setDisable($value){
        if(trim((string) $value) === ''){
            $this->disable = 0;
        } elseif (
            trim(strtolower($value)) == 'yes' ||
            trim(strtolower($value)) == 'oui' ||
            trim($value) == 1
            ) {
            $this->disable = 1;
        } else {
            $this->disable = 0;
        }
    }
    
    public function setSelfAssign($value){
        if(trim($value) == ''){
            $this->self_assign = NULL;
        } elseif (
            trim(strtolower($value)) == 'yes' ||
            trim(strtolower($value)) == 'oui' ||
            trim($value) == 1
            ) {
            $this->self_assign = 1;
        } else {
            $this->self_assign = 0;
        }
    }

    public function setContractorAssign($value){
        if(trim((string) $value) === ''){
            $this->contractor_assign = 0;
        } elseif (
            trim(strtolower($value)) == 'yes' ||
            trim(strtolower($value)) == 'oui' ||
            trim($value) == 1
            ) {
            $this->contractor_assign = 1;
        } else {
            $this->contractor_assign = 0;
        }
    }

    public function setField($class, $field_name, $value){
        
        if(trim((string) $value) === '' || $value === null){
            $this->{$field_name} = 0;
            return;
        }
        $entry = null;
        $entry = $class::where(['company_id' => $this->company_id, 'name' => $value])->first();
        
        if($entry){
            $this->{$field_name} = $entry->id;
        } else {
            $entry = new $class();
            $entry->name = $value;
            $entry->company_id = $this->company_id;
            $entry->save();
            $this->{$field_name} = $entry->id;
        }
    }

    // public function setLanguage($value, $save = FALSE){
    //     switch($value){
    //         case $this::LANG_FR:
    //         case "fr":
    //         case "Fr":
    //         case "FR":
    //             $this->lang = $this::LANG_FR;
    //             break;
    //         case $this::LANG_EN:
    //         case "en":
    //         case "En":
    //         case "EN":
    //             $this->lang = $this::LANG_EN;
    //             break;
    //         case $this::LANG_ES:
    //         case "es":
    //         case "Es":
    //         case "ES":
    //             $this->lang = $this::LANG_ES;
    //             break;
    //         case $this::LANG_PT:
    //         case "pt":
    //         case "Pt":
    //         case "PT":
    //             $this->lang = $this::LANG_PT;
    //             break;
    //         case $this::LANG_DE:
    //         case "de":
    //         case "De":
    //         case "DE":
    //             $this->lang = $this::LANG_DE;
    //             break;
    //         default:
    //             $this->lang = $this::LANG_FR;
    //             break;
    //     }
    //     if($save) $this->save();
    // }


   

    public function setForm($value){
        $this->form_id  = 0;
        if ($value != '') {
            $form = null;
            $form = Form::where(['name' => trim($value), 'company_id' => $this->company_id, 'categoryID' => 7])->first();
            if ($form) {
                $this->form_id  = $form->id;
            }
        }
    }

    public function setSurvey($value){
        $this->survey_id  = 0;
        if ($value != '') {
            $survey = null;
            $survey = Training::where(['company_id' => $this->company_id, 'category_id' => 5])
                    ->where(function ($query) use ($value) {
                        return $query->where('name', '=', $value)
                            ->orWhere('prefix', '=', $value);})->first();
            if ($survey) {
                $this->survey_id  = $survey->id;
            }
        }
    }

    public function setFollowingTraining($value, $save = false){
        $this->following_training_id  = 0;
        if ($value === '') {
            $tr = null;
            $tr = Training::where(['company_id' => $this->company_id, 'category_id' => 1, 'platform_id' => 1])
                    ->where(function ($query) use ($value) {
                        return $query->where('name', '=', $value)
                            ->orWhere('prefix', '=', $value);})->first();
            if ($tr) {
                $this->following_training_id  = $tr->id;
            }
        }
    }
}