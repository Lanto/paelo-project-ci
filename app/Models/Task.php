<?php

namespace App\Models;

use App\Traits\HasHashidRouteKey;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Task extends Model
{
    use HasFactory, HasHashidRouteKey;

    protected $table = 'tasks';

    protected $fillable = [
        'order',
        'title',
        'data_path',
        'data_type',
        'module_id',
        'question',
        'answer_type',
        'prefix',
        'rev',
        'duration',
        'extra_link',
        'timer',
        'documents',
        'serial',
        'scorm_version',
        'scorm_data'
    ];

    /**
     * Get the module
     * 
     * @return Module Object
     */
    public function module(): HasOne
    {
        return $this->hasOne(Module::class, 'id', 'module_id')->withDefault();
    }

    /**
     * Get the answers
     * 
     * @return Answer Object
     */
    public function answers()
    {
        return $this->hasMany(Answer::class, 'task_id', 'id');
    }

    /**
     * Get the answers_random
     * Mélange les réponses aléatoirement UNIQUEMENT pour le type "Réorganiser" (answer_type = 3).
     * Pour tous les autres types, retourne les réponses dans l'ordre de création.
     * 
     * @return Answer Object
     */
    public function answers_random()
    {
        $query = $this->hasMany(Answer::class, 'task_id', 'id');

        if ((int) $this->answer_type === 3) {
            return $query->inRandomOrder();
        }

        return $query->orderBy('id');
    }
    
    /**
     * Get the track_records
     * 
     * @return TrackRecord Object
     */
    public function track_records()
    {
        return $this->hasMany(TrackRecord::class, 'task_id', 'id');
    }
}
