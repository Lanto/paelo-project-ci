<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserReportTask extends Model
{
    use HasFactory;

    protected $table = 'user_report_tasks';

    protected $fillable = [
        'report_id',
        'task_id',
        'name',
        'reference',
        'order',
        'module',
        'module_note',
        'user_report_id',
        'conform',
        'non_conform',
        'na',
        'priority',
        'reason',
        'photo',
        'comments',
        'riskcomments',
        'risk',
        'risktype',
        'observation_date',
        'deadline_date',
        'preventionist',
        'foreman',
        'resolved',
        'foreman_resolved',
        'foreman_date',
        'resolved_comments',
        'resolved_images'
    ];
}
