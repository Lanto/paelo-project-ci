<?php

namespace App\Models;

use App\Jobs\TrainingNotificationEmailJob;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Notification extends Model
{
    use HasFactory;

    protected $table = 'notifications';

    protected $fillable = [
        'user_id',
        'category_id',
        'employer_id',
        'department_id',
        'training_id',
        'notify_on',
        'attachments',
    ];

    /**
     * Constantes pour notify_on
     */
    const NOTIFY_ON_COMPLETED = 1;
    const NOTIFY_ON_DOCUMENT_ATTACHED = 2;

    /**
     * Constantes pour attachments
     */
    const ATTACHMENTS_NONE = 0;
    const ATTACHMENTS_ATTESTATION = 1;
    const ATTACHMENTS_ATTESTATION_AND_ANSWERS = 2;
    const ATTACHMENTS_DOCUMENTS = 4;

    /**
     * Get the user
     * 
     * @return HasOne
     */
    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'id', 'user_id')->withDefault();
    }

    /**
     * Get the category
     * 
     * @return HasOne
     */
    public function category(): HasOne
    {
        return $this->hasOne(Category::class, 'id', 'category_id')->withDefault();
    }

    /**
     * Get the employer
     * 
     * @return HasOne
     */
    public function employer(): HasOne
    {
        return $this->hasOne(Employer::class, 'id', 'employer_id')->withDefault();
    }

    /**
     * Get the department
     * 
     * @return HasOne
     */
    public function department(): HasOne
    {
        return $this->hasOne(Department::class, 'id', 'department_id')->withDefault();
    }

    /**
     * Get the training
     * 
     * @return HasOne
     */
    public function training(): HasOne
    {
        return $this->hasOne(Training::class, 'id', 'training_id')->withDefault();
    }

    /**
     * Send the notification
     */
    public function send()
    {
        // send the notification
        TrainingNotificationEmailJob::dispatch($this->user, $this->training, $this->data);
    }
}
