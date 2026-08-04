<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class WorkCards extends Model
{
    use SoftDeletes;

    public const STATUS_DRAFT = 'draft';
    public const STATUS_IN_PROGRESS = 'in_progress';
    public const STATUS_LOCKED = 'locked';

    protected $fillable = [
        'created_by',
        'quart',
        'affected_to',
        'status' => self::STATUS_DRAFT,
        'company_id',
        'department_id',
        'subdepartment_id',
    ];

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function affectedTo()
    {
        return $this->belongsTo(User::class, 'affected_to');
    }

    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id');
    }
    
    public function subdepartment()
    {
        return $this->belongsTo(Subdepartment::class, 'subdepartment_id');
    }
}
