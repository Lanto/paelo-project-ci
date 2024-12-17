<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LiveReading extends Model
{
    protected $table = 'live_readings';

    protected $fillable = [
        'user_id',
        'training_id', 
        'module_id',
        'task_id',
        'start_time',
        'end_time',
        'duration',
        'status',
        'score',
        'comments'
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function training() 
    {
        return $this->belongsTo(Training::class);
    }

    public function module()
    {
        return $this->belongsTo(Module::class);
    }

    public function task()
    {
        return $this->belongsTo(Task::class);
    }
}
   
