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

    /**
     * Envoie à tous les utilisateurs programmés pour cette formation.
     * Employeur et département à 0 signifient « tous ».
     */
    public static function dispatchScheduled(UserTraining $userTraining, int $notifyOn, bool $sync = false): void
    {
        if ($notifyOn === self::NOTIFY_ON_COMPLETED && !self::isPassedAndCompleted($userTraining)) {
            return;
        }

        $trainee = $userTraining->user;
        $companyId = $userTraining->company_id ?: ($trainee->company_id ?? null);
        $employerId = (int) ($trainee->employer_id ?? 0);
        $departmentId = (int) ($trainee->department_id ?? 0);

        $notifications = static::query()
            ->where('training_id', $userTraining->training_id)
            ->where('notify_on', $notifyOn)
            ->where(function ($query) use ($employerId) {
                $query->where('employer_id', '<=', 0)
                    ->orWhere('employer_id', $employerId);
            })
            ->where(function ($query) use ($departmentId) {
                $query->where('department_id', '<=', 0)
                    ->orWhere('department_id', $departmentId);
            })
            ->when($companyId, function ($query) use ($companyId) {
                $query->whereHas('user', function ($userQuery) use ($companyId) {
                    $userQuery->where('company_id', $companyId);
                });
            })
            ->get();

        foreach ($notifications as $notification) {
            if ($sync) {
                TrainingNotificationEmailJob::dispatchSync($notification, $userTraining, $notifyOn);
            } else {
                TrainingNotificationEmailJob::dispatch($notification, $userTraining, $notifyOn);
            }
        }
    }

    /**
     * La formation doit être terminée et le score doit atteindre le seuil de réussite.
     * Sans examen, le score est considéré comme réussi.
     */
    private static function isPassedAndCompleted(UserTraining $userTraining): bool
    {
        $info = \App\Http\Controllers\AppController::completed_info($userTraining);
        if (empty($info['completed'])) {
            return false;
        }

        $threshold = ($userTraining->training && (int) $userTraining->training->threshold > 0)
            ? (int) $userTraining->training->threshold
            : 80;

        return (int) ($info['score'] ?? 0) >= $threshold;
    }
}
